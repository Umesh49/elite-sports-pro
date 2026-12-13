# Elite Sports Pro

Full-stack sports equipment store with a dark-themed admin analytics, order, and inventory dashboard.

## Tech Stack

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL

## Key Features

- Admin dashboard for product and order management
- Shopping cart workflow
- Checkout and order processing
- User authentication (login & registration)
- Contact and customer inquiry pages

## Local Setup (PHP & MySQL)

1. Clone the repository into your local PHP server root (e.g., `htdocs/` for XAMPP) or run PHP's built-in server.
2. Start Apache/PHP and MySQL.
3. Create `sportsgear_pro` and import `database/sportsgear_pro.sql`.
4. Verify database host, username, password, and database name in `config/database.php`.
5. Open `index.php` in your browser (or run `php -S localhost:8000`).

## Project Structure

```text
elite-sports-pro/
├── admin/ (5 files)
├── config/ (1 files)
├── css/ (8 files)
├── database/ (1 files)
├── images/ (9 files)
├── includes/ (2 files)
├── js/ (1 files)
├── admin-add-product.php
├── admin-analytics.php
├── admin-customers.php
├── admin-edit-product.php
├── admin-order-detail.php
├── admin-orders.php
├── admin.php
├── cart.php
├── cart_functions.php
├── checkout.php
├── checkout_process.php
├── contact.php
├── index.php
├── login.php
├── login_process.php
├── logout.php
├── newsletter_subscribe.php
├── product.php
├── README.md
├── register.php
├── register_process.php
├── search.php
└── shop.php
```
