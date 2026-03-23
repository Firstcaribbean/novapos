# Deploying To InfinityFree

## 1. Prepare config

Edit [config/app.php](/C:/Users/AB%20TECH/Desktop/POS/config/app.php) or set these values before upload:

```php
'base_url' => 'https://abtechpos.free.nf',
'db' => [
    'host' => 'sqlXXX.infinityfree.com',
    'port' => '3306',
    'database' => 'if0_XXXXXXXX_novapos',
    'username' => 'if0_XXXXXXXX',
    'password' => 'YOUR_PASSWORD',
    'charset' => 'utf8mb4',
],
```

## 2. Upload files

Upload the full project into your domain `htdocs` folder so these are present:

- `htdocs/index.php`
- `htdocs/.htaccess`
- `htdocs/app`
- `htdocs/config`
- `htdocs/database`
- `htdocs/public`
- `htdocs/views`

Do not upload into `htdocs/public`; the project root should be the website root.

## 3. Create the database

1. Create a MySQL database from the InfinityFree control panel.
2. Open phpMyAdmin from InfinityFree.
3. Import [database/schema.sql](/C:/Users/AB%20TECH/Desktop/POS/database/schema.sql).

## 4. Upload folders

Make sure these folders exist:

- `public/uploads`
- `public/uploads/logos`
- `public/uploads/products`

If they are missing, create them in File Manager.

## 5. Test the app

Open:

- `https://abtechpos.free.nf/`

Then:

1. Register a business.
2. Log in as admin.
3. Create a cashier.
4. Test product image upload and POS checkout.

## Important notes

- InfinityFree is fine for demos and testing, but not ideal for a real SaaS production system.
- Composer commands usually run locally, not on InfinityFree. If you later install dependencies, upload the generated `vendor` folder too.
- PDF/Excel export is still scaffolded and lightweight in this version.
