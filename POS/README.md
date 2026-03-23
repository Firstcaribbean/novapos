# NovaPOS

NovaPOS is a multi-tenant SaaS Point of Sale platform built with PHP and MySQL for businesses that need isolated products, inventory, sales, staff, reports, and settings inside one shared web application.

## Stack

- PHP 8.1+
- MySQL 8+
- Vanilla CSS and JavaScript
- Composer packages scaffolded for Dompdf and PhpSpreadsheet

## Included Modules

- Business registration with tenant-aware setup
- Admin login with email/password
- Cashier login with 4-digit PIN
- Dashboard analytics
- Product and category management
- Inventory adjustment and CSV import
- Touch-friendly POS checkout and receipt view
- Sales history
- Expense tracking
- Reports and basic export endpoints
- User and PIN management
- Business settings and activity logging

## Setup

1. Create a MySQL database such as `novapos`.
2. Import [schema.sql](/C:/Users/AB TECH/Desktop/POS/database/schema.sql).
3. Update environment values in [app.php](/C:/Users/AB TECH/Desktop/POS/config/app.php) or set matching server env vars from `.env.example`.
4. Run `composer install`.
5. In XAMPP, place the project in `C:\xampp\htdocs\POS` and open `http://localhost/POS/`.
6. Ensure `public/uploads` is writable by PHP.

## InfinityFree

1. Upload the full project into your domain `htdocs` folder.
2. Set the app URL to `https://abtechpos.free.nf`.
3. Update the database credentials in [app.php](/C:/Users/AB TECH/Desktop/POS/config/app.php).
4. Import [schema.sql](/C:/Users/AB TECH/Desktop/POS/database/schema.sql) from InfinityFree phpMyAdmin.
5. Open `https://abtechpos.free.nf/`.

Full guide: [DEPLOY_INFINITYFREE.md](/C:/Users/AB TECH/Desktop/POS/DEPLOY_INFINITYFREE.md)

## Notes

- Tenant isolation is enforced by storing and filtering operational data with `business_id`.
- CSV inventory import is enabled by default. Excel/PDF support is scaffolded but still uses lightweight placeholder export responses until the optional libraries are wired into richer exporters.
- The structure is modular enough to split into repositories, policies, APIs, or a more advanced router later without reworking the feature boundaries.
- Root-level Apache rewrite rules forward `/assets` and `/uploads` into `public/`, so the app works from `http://localhost/POS/` on XAMPP.
