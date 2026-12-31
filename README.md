# SmartPOS – Point of Sale System

A PHP and MySQL point-of-sale starter application with product inventory, barcode/SKU search, checkout, printable receipts, user roles and date-filtered sales reports.

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 5.7+ or MariaDB
- Apache (XAMPP/WAMP/LAMP)

## Installation
1. Copy the `POS System` folder into your web server document root (for XAMPP: `htdocs`).
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Edit `config/database.php` with your MySQL username and password.
5. Visit `http://localhost/POS%20System/setup.php` once to create the first administrator.
6. Sign in at `http://localhost/POS%20System/login.php`.
7. **Delete `setup.php` after the first successful setup.**

Initial administrator credentials: `admin` / `Admin@123`. Change this password immediately by creating a replacement admin account and disabling/removing the default account in a production-ready deployment. The current starter does not yet include a password-change screen.

## Roles
- **Administrator:** dashboard, inventory, checkout, reports, user creation; can delete products.
- **Manager:** dashboard, inventory, checkout, reports; can delete products.
- **Cashier:** dashboard, inventory view/edit, checkout and receipt printing; cannot access reports or delete products.

## Features
- Product create/edit/search and stock levels
- SKU/barcode search (USB barcode scanners that type into the search field are supported)
- Checkout with stock validation and transactional inventory deduction
- Cash, M-Pesa and card payment-method recording (no live payment gateway is connected)
- Printable sales receipt with receipt number, itemized totals, amount paid and change
- Sales reports filtered by date and CSV export (admin/manager only)
- Role-based access control and hashed passwords

## Important production notes
This is a local-development starter. Before public deployment, add a password-change/reset workflow, audit logging, rate limiting, stronger deployment configuration, HTTPS, backups, and a full security review. Configure a secure session cookie and restrict database permissions. The system records M-Pesa/card as payment methods but does not process payments through those providers.
