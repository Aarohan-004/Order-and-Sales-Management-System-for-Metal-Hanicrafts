# Nepalese Handicraft Store (PHP Version)

A premium e-commerce application for selling traditional Nepalese metal handicrafts, built with core PHP, Bootstrap 5, and a flat-file JSON database.

## Prerequisites
- **PHP** (7.4 or higher)
- A local web server (XAMPP, WAMP, MAMP, or PHP CLI)

## Installation

1.  **Clone/Copy** this folder to your web server's root directory (e.g., `C:\xampp\htdocs\handicraft-store-php`).
2.  **No Database Setup Required:** The application uses `data/db.json` as the database.
3.  **Permissions:** Ensure the `data/` directory and `data/db.json` file are writable by the web server.

## How to Run

### Option 1: Using PHP Built-in Server (Easiest)
Open a terminal in this directory and run:

```bash
php -S localhost:8000
```

Then open [http://localhost:8000](http://localhost:8000) in your browser.

### Option 2: Using XAMPP/WAMP
1.  Move the project folder to `htdocs` (XAMPP) or `www` (WAMP).
2.  Start Apache via the Control Panel.
3.  Access via `http://localhost/handicraft-store-php`.

## Features
- **Public Shop:** Browse products, filter by category, view details.
- **Cart & Checkout:** Session-based cart, guest checkout with order status tracking.
- **Admin Panel:** Manage products (Add/Delete) and Orders (Update Status).
    - **Admin URL:** `/login.php`
    - **Credentials:** `admin@example.com` / `password123`
- **Customer Account:**
    - **Customer Credentials:** `customer@example.com` / `password123`

## Project Structure
- `data/db.json`: Stores all data.
- `includes/`: Core logic and templates.
- `assets/`: CSS and JS files.
- `admin/`: Protected admin pages.
