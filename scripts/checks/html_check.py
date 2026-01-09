import urllib.request
import urllib.parse
import http.cookiejar
import json
import sys
import subprocess
import os

# Configuration
BASE_URL = "http://localhost:8000"
W3C_API_URL = "https://validator.w3.org/nu/?out=json"

# Colors
GREEN = "\033[92m"
RED = "\033[91m"
YELLOW = "\033[93m"
CYAN = "\033[96m"
RESET = "\033[0m"

# Setup Cookie Jar for Session Management
cookie_jar = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cookie_jar))

def login(email, password):
    """Logs in to the local server to establish a session."""
    login_url = f"{BASE_URL}/index.php"
    data = urllib.parse.urlencode({
        'action': 'login',
        'email': email,
        'password': password
    }).encode('utf-8')
    
    try:
        opener.open(login_url, data=data)
        if not cookie_jar:
            print(f"{RED}Login failed (No cookies received).{RESET}")
            return False
        return True
    except Exception as e:
        print(f"{RED}Login error: {e}{RESET}")
        return False

def get_html(path):
    """Fetches HTML content from the local server."""
    try:
        url = f"{BASE_URL}/{path}"
        response = opener.open(url)
        return response.read()
    except Exception as e:
        print(f"{RED}Failed to fetch {path}: {e}{RESET}")
        return None

def validate_w3c(html_content, page_name):
    """Sends HTML to W3C Validator."""
    print(f"  {CYAN}[W3C]{RESET} Validating...", end=" ")
    
    headers = {'Content-Type': 'text/html; charset=utf-8'}
    req = urllib.request.Request(W3C_API_URL, data=html_content, headers=headers, method='POST')
    
    try:
        with urllib.request.urlopen(req) as response:
            result = json.loads(response.read().decode('utf-8'))
            messages = result.get('messages', [])
            errors = [m for m in messages if m['type'] == 'error']
            
            if not errors:
                print(f"{GREEN}OK{RESET}")
                return True
            else:
                print(f"{RED}FAIL ({len(errors)} errors){RESET}")
                for msg in messages:
                    if msg['type'] == 'error':
                        print(f"    Line {msg.get('lastLine', '?')}: {msg['message']}")
                return False
    except Exception as e:
        print(f"{RED}API Error: {e}{RESET}")
        return False

def validate_local(html_content, page_name):
    """Runs html-validate locally."""
    print(f"  {CYAN}[Local]{RESET} Linting...", end=" ")
    
    # Save to temp file
    temp_file = f"temp_{page_name.replace('/', '_')}.html"
    with open(temp_file, "wb") as f:
        f.write(html_content)
        
    try:
        # Run html-validate
        result = subprocess.run(
            ["npx", "html-validate", "-c", ".htmlvalidate.json", temp_file, "--formatter", "json"], 
            capture_output=True, 
            text=True
        )
        
        # Parse Output
        try:
            output = json.loads(result.stdout)
            # html-validate returns a list of files, we just have one
            files = output if isinstance(output, list) else [] 
            
            errors = []
            for file_res in files:
                for msg in file_res.get('messages', []):
                    if msg['severity'] == 2: # 2 is Error
                        errors.append(msg)
            
            if not errors:
                 print(f"{GREEN}OK{RESET}")
                 os.remove(temp_file)
                 return True
            else:
                 print(f"{RED}FAIL ({len(errors)} errors){RESET}")
                 for err in errors:
                     print(f"    Line {err['line']}: {err['message']} ({err['ruleId']})")
                 os.remove(temp_file)
                 return False

        except json.JSONDecodeError:
            # If stdout isn't JSON, maybe it passed or crashed?
            if result.returncode == 0:
                print(f"{GREEN}OK{RESET}")
                os.remove(temp_file)
                return True
            else:
                print(f"{RED}Error parsing output{RESET}")
                print(result.stdout)
                print(result.stderr)
                os.remove(temp_file)
                return False
                
    except Exception as e:
        print(f"{RED}Tool Error: {e}{RESET}")
        if os.path.exists(temp_file): os.remove(temp_file)
        return False

def check_page(page_name):
    html = get_html(page_name)
    if html:
        print(f"\nChecking {page_name}:")
        v1 = validate_w3c(html, page_name)
        v2 = validate_local(html, page_name)
        return v1 and v2
    return False

def get_valid_lost_id():
    """Fetches a valid lost item ID for testing details page."""
    try:
        # Simple scraping from admin_reclami.php finding first link
        # Or better: just assume ID 1 exists if we ran seed data, but let's try to be robust
        # Since we can't easily run PHP here without subprocess, let's use a quick PHP one-liner
        cmd = ["php", "-r", "require 'includes/db.php'; $s=$pdo->query('SELECT id FROM lost_items LIMIT 1'); $r=$s->fetch(); echo $r ? $r['id'] : '';"]
        result = subprocess.run(cmd, capture_output=True, text=True)
        return result.stdout.strip()
    except Exception as e:
        print(f"{YELLOW}Warning: Could not fetch valid ID: {e}{RESET}")
        return None

def main():
    print(f"{GREEN}Starting Dual HTML Validation (W3C + html-validate)...{RESET}")

    # Create temporary config file
    config_content = {
        "extends": ["html-validate:recommended"],
        "rules": {
            "no-trailing-whitespace": "off",
            "void-style": "off",
            "no-inline-style": "off",
            "long-title": "off"
        }
    }
    with open(".htmlvalidate.json", "w") as f:
        json.dump(config_content, f)

    try:
        # 1. Public Pages
        print("\n--- Public Pages ---")
        cookie_jar.clear()
        check_page("index.php")
        check_page("register.php")

        # 2. Admin Pages
        print("\n--- Admin Pages ---")
        cookie_jar.clear()
        if login("admin@unibo.it", "password"):
            check_page("admin/index.php")
            check_page("admin/reclami.php")
            check_page("admin/segnalazioni.php")
            check_page("admin/requests.php")
            
            # Dynamic Detail Page Check
            valid_id = get_valid_lost_id()
            if valid_id:
                check_page(f"admin/reclamo_detail.php?id={valid_id}")
            else:
                print(f"{YELLOW}Skipping admin/reclamo_detail.php (No ID found){RESET}")
        
        # 3. User Pages
        print("\n--- User Pages ---")
        cookie_jar.clear()
        if login("user@unibo.it", "password"):
            check_page("dashboard.php")
            check_page("report_lost.php")
            check_page("report_found.php")
            check_page("unclaimed.php")
            check_page("profile.php")

    finally:
        # Cleanup config file
        if os.path.exists(".htmlvalidate.json"):
            os.remove(".htmlvalidate.json")

    print(f"\n{GREEN}Validation Complete.{RESET}")

if __name__ == "__main__":
    main()
