# ABC Company Firewall Rule Checker

A simple PHP + MySQL web app that simulates a firewall rule checker.
Built to meet the activity's learning objectives: explaining firewall
purpose, using PHP forms/conditionals, and querying MySQL.

## Project Structure

```
firewall-checker/
├── config.php        Database connection settings
├── database.sql       Database schema + seed data (firewall_rules)
├── header.php         Shared header + navigation bar
├── footer.php         Shared footer
├── index.php          Home page
├── checker.php         Firewall rule checker form
├── result.php          Processes the form, checks rules, logs, shows result
├── rules.php            Displays the full predefined rule table
├── logs.php              Displays recent check history (firewall_logs)
└── assets/
    └── style.css         Responsive, color-coded styling
```

## Setup Instructions (XAMPP / WAMP / MAMP)

1. Copy the `firewall-checker` folder into your server's web root
   (e.g. `htdocs` for XAMPP).
2. Start Apache and MySQL.
3. Open **phpMyAdmin**, go to the **Import** tab, and import `database.sql`.
   This creates the `firewall_checker` database with two tables:
   - `firewall_rules` (pre-loaded with the 9 allowed ports)
   - `firewall_logs` (starts empty, fills up as checks are performed)
4. Open `config.php` and update `$DB_USER` / `$DB_PASS` if your MySQL
   credentials differ from the XAMPP defaults (`root` / empty password).
5. Visit `http://localhost/firewall-checker/index.php` in your browser.

## How It Works

1. **index.php** — Home page with system title, description, and a
   button linking to the checker.
2. **checker.php** — Contains a form with a single "Port Number" field
   and a "Check Firewall Rule" button. Submits via POST to `result.php`.
3. **result.php** —
   - Validates the port number (must be 0–65535).
   - Runs a prepared `SELECT` query against `firewall_rules`.
   - If the port is found → shows its service name and `ALLOW`.
   - If not found → shows `Unknown` and `BLOCK` (default-deny rule).
   - Logs every check into `firewall_logs` with a timestamp.
   - Displays the result in a color-coded card (green = ALLOW, red = BLOCK).
4. **rules.php** — Read-only view of every predefined rule in the database.
5. **logs.php** — Read-only view of the last 50 checks performed, for
   demonstrating basic firewall logging/auditing.

## Customization

- Update the placeholder student name and section in `footer.php`.
- Add or edit rules directly in `firewall_rules` via phpMyAdmin, or
  extend `checker.php`/`result.php` with an admin form if your activity
  requires full CRUD.
