# Pharmacy E-commerce Platform

A full-stack pharmacy e-commerce application built with PHP, MySQL, HTML, CSS and JavaScript.

## Features
- Product catalogue with categories, search and product detail pages
- Customer registration, login, cart and checkout (cash on delivery)
- Order history and account management
- Admin panel: products, categories, orders, users and sales export
- Pharmacist login and dashboard
- JSON API endpoints for cart, checkout, login and profile
- Seeded database schema (`lifecare_pharmacy/schema.sql`)

## Tech Stack
PHP (PDO, prepared statements), MySQL, vanilla JavaScript, CSS

## Run Locally
1. Import `lifecare_pharmacy/schema.sql` into MySQL.
2. Configure database credentials in `lifecare_pharmacy/config/db.php`.
3. Serve `lifecare_pharmacy/` with Apache/XAMPP or `php -S localhost:8000 -t lifecare_pharmacy`.
4. Seed an admin via `admin/seed_admin.php`, then remove that file in production.

## Author
Suraj Poudel — https://surajpoudel.com.np
