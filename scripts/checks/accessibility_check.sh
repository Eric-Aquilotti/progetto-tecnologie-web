#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${GREEN}Starting Accessibility Check (pa11y)...${NC}"

# Base URL
BASE_URL="http://localhost:8000"

# Check if server is running
if ! curl -s --head "$BASE_URL/index.php" | grep "200 OK" > /dev/null; then
    echo -e "${RED}Error: Server is not running at $BASE_URL. Please start it first (e.g., php -S 0.0.0.0:8000).${NC}"
    exit 1
fi

# Ensure test user exists using a temporary PHP file
echo "Ensuring test user exists..."
cat << 'EOF' > setup_test_user.php
<?php
require "includes/db.php";
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(["user@unibo.it"]);
    if (!$stmt->fetch()) {
        $hash = password_hash("password", PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(["Test User", "user@unibo.it", $hash, "user"]);
        echo "Test user created.\n";
    } else {
        echo "Test user already exists.\n";
    }
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
EOF
php setup_test_user.php
rm setup_test_user.php

# Create Base Configs
# 1. Login Error State
echo '{
    "actions": [
        "set field #login_email to wrong@unibo.it",
        "set field #login_password to wrongpass",
        "click element button[type=\"submit\"]",
        "wait for element .alert-danger to be visible"
    ]
}' > pa11y-login-error.json

# 2. Admin Base (We will append navigation in the loop or use specific files)
# Function to create admin config
create_admin_config() {
    target_url=$1
    filename=$2
    echo "{
        \"actions\": [
            \"set field #login_email to admin@unibo.it\",
            \"set field #login_password to password\",
            \"click element button[type='submit']\",
            \"wait for url to be http://localhost:8000/admin/index.php\",
            \"navigate to $target_url\"
        ]
    }" > "$filename"
}

# Function to create user config
create_user_config() {
    target_url=$1
    filename=$2
    echo "{
        \"actions\": [
            \"set field #login_email to user@unibo.it\",
            \"set field #login_password to password\",
            \"click element button[type='submit']\",
            \"wait for url to be http://localhost:8000/dashboard.php\",
            \"navigate to $target_url\"
        ]
    }" > "$filename"
}

echo -e "\n${GREEN}--- 1. Public Pages & States ---${NC}"
echo "Scanning Login (index.php)..."
npx pa11y "$BASE_URL/index.php"

echo "Scanning Login Error State..."
npx pa11y "$BASE_URL/index.php" --config pa11y-login-error.json

echo "Scanning Register (register.php)..."
npx pa11y "$BASE_URL/register.php"

echo -e "\n${GREEN}--- 2. Admin Pages ---${NC}"
# Admin Dashboard (Direct Login)
echo '{
    "actions": [
        "set field #login_email to admin@unibo.it",
        "set field #login_password to password",
        "click element button[type=\"submit\"]",
        "wait for url to be http://localhost:8000/admin/index.php"
    ]
}' > pa11y-admin-dash.json
echo "Scanning Admin Dashboard (admin/index.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-admin-dash.json

# Admin Reclami
create_admin_config "$BASE_URL/admin/reclami.php" "pa11y-admin-reclami.json"
echo "Scanning Admin Reclami (admin/reclami.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-admin-reclami.json

# Admin Segnalazioni
create_admin_config "$BASE_URL/admin/segnalazioni.php" "pa11y-admin-segnalazioni.json"
echo "Scanning Admin Segnalazioni (admin/segnalazioni.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-admin-segnalazioni.json

# Admin Reclamo Detail
echo "Fetching a valid Lost Item ID for Detail Page test..."
cat << 'EOF' > get_valid_id.php
<?php
require 'includes/db.php';
$stmt = $pdo->query("SELECT id FROM lost_items LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo $row ? $row['id'] : '';
?>
EOF
VALID_ID=$(php get_valid_id.php)
rm get_valid_id.php

if [ -n "$VALID_ID" ]; then
    create_admin_config "$BASE_URL/admin/reclamo_detail.php?id=$VALID_ID" "pa11y-admin-detail.json"
    echo "Scanning Admin Reclamo Detail (admin/reclamo_detail.php?id=$VALID_ID)..."
    npx pa11y "$BASE_URL/index.php" --config pa11y-admin-detail.json
else
    echo -e "${RED}Skipping Admin Reclamo Detail scan (No lost items found in DB).${NC}"
fi

# Admin Requests
create_admin_config "$BASE_URL/admin/requests.php" "pa11y-admin-requests.json"
echo "Scanning Admin Requests (admin/requests.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-admin-requests.json


echo -e "\n${GREEN}--- 3. User Pages ---${NC}"
# User Dashboard (Direct Login)
echo '{
    "actions": [
        "set field #login_email to user@unibo.it",
        "set field #login_password to password",
        "click element button[type=\"submit\"]",
        "wait for url to be http://localhost:8000/dashboard.php"
    ]
}' > pa11y-user-dash.json
echo "Scanning User Dashboard (dashboard.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-user-dash.json

# Report Lost
create_user_config "$BASE_URL/report_lost.php" "pa11y-user-lost.json"
echo "Scanning Report Lost (report_lost.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-user-lost.json

# Report Found
create_user_config "$BASE_URL/report_found.php" "pa11y-user-found.json"
echo "Scanning Report Found (report_found.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-user-found.json

# Unclaimed
create_user_config "$BASE_URL/unclaimed.php" "pa11y-user-unclaimed.json"
echo "Scanning Unclaimed Items (unclaimed.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-user-unclaimed.json

# Profile
create_user_config "$BASE_URL/profile.php" "pa11y-user-profile.json"
echo "Scanning Profile (profile.php)..."
npx pa11y "$BASE_URL/index.php" --config pa11y-user-profile.json

# Cleanup
rm pa11y-*.json

echo -e "\n${GREEN}Accessibility Check Complete.${NC}"
