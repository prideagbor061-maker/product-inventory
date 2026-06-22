# Product Inventory System

A responsive product inventory application built with HTML, CSS, JavaScript,
PHP, PDO, and MySQL.

## Features

- Add products with a name, price, and quantity.
- Validate input in both JavaScript and PHP.
- Store products securely using a PDO prepared statement.
- Display products dynamically from MySQL.
- Escape displayed values to reduce cross-site scripting risks.
- Adapt the layout for desktop and mobile screens.

## Requirements

- XAMPP or another environment containing Apache, PHP, and MySQL
- A web browser

## Installation

1. Copy this folder into the XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select the **Import** tab and import `store_db.sql`.
5. Open `http://localhost/product-inventory/`.

The default database configuration in `db.php` is:

```text
Host: localhost
Database: store_db
Username: root
Password: empty
```

Change these values if your MySQL configuration is different.

## Project Files

- `index.php` — product form and dynamically populated inventory table
- `db.php` — PDO database connection
- `insert.php` — server-side validation and database insertion
- `script.js` — client-side validation
- `style.css` — responsive interface styling
- `store_db.sql` — database and table schema

## Validation Rules

- Product names must contain between 3 and 100 characters.
- Prices must be greater than zero.
- Quantities must be whole numbers greater than or equal to one.

## Security

The application uses a PDO prepared statement to reduce SQL injection risks
and `htmlspecialchars()` when displaying stored values.
