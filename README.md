# Lost and Found (Oggetti Smarriti)

This project is a web application for managing lost and found items at the university.

### Setup Instructions (Linux)

Ensure you have PHP and the MySQL driver installed (required for database connection).
```bash
sudo apt update
sudo apt install php-mysql
```
*Note: You might need specifying your version, e.g., `php8.1-mysql`.*

Create the dedicated `dev` user for the application.
```bash
sudo mysql -e "CREATE USER IF NOT EXISTS 'dev'@'localhost' IDENTIFIED BY 'DevPassword123!'; GRANT ALL PRIVILEGES ON lost_found_db.* TO 'dev'@'localhost'; FLUSH PRIVILEGES;"
```

Run the provided PHP script to create the database and tables.
The script will try to log as user `dev` with password `DevPassword123!` and run db/creation.sql file.
```bash
php scripts/setup_db.php
```

Start the built-in PHP development server.
```bash
php -S localhost:8000
```
### Adding default test data

If desired the script `scripts/fill_db.php` can be used to add test data to the db.
The script will:
- Reset current db data, leaving the admin credentials
- Create users `mario.rossi@studio.unibo.it` and `luigi.verdi@studio.unibo.it` with password `password`
- Add old, claimed, unclaimed, rejected items with related photos
- You can run it with `php scripts/fill_db.php`, it will execute `db/populate.sql`

### Validation
- HTML validation
    - `python3 scripts/checks/html_check.py`
    - Script that uses w3c API and [html-validate library](https://github.com/html-validate/html-validate)
- Accessibility validation
    - `./scripts/checks/accessibility_check.sh`
    - Bash script that executes [pa11y library](https://github.com/pa11y/pa11y) via npx

### Report and mockups
- [Link to doc](https://docs.google.com/document/d/1E1UOPu3RorRLJ-5N_W2mMZey_SSMLpBbKlLFCZ0RmEo/edit?usp=sharing)

Access the application at: **http://localhost:8000**

### Default Admin Credentials
- **Email**: `admin@unibo.it`
- **Password**: `password`