# ProcMIS Portfolio Demo

ProcMIS is a procedural PHP and MySQL procurement dashboard project. It shows purchase request tracking, purchase order counts, delivery priority timelines, and dashboard charts using Bootstrap, Chart.js, jQuery, CKEditor, and PHP `mysqli`.

This repository is prepared as a portfolio project.

## Features

- Dashboard summary for purchase orders and purchase requests
- Delivery priority timeline
- Purchase request table and purchase request form
- Rich text item description editing with CKEditor
- MySQL/MariaDB schema with sample seed data
- Local Windows start script for the PHP built-in server and portable MariaDB
- Shared-hosting friendly database config file pattern

## Tech Stack

- PHP 8
- MySQL or MariaDB
- Bootstrap 4
- Chart.js
- jQuery
- CKEditor

## Local Setup

If you used the prepared local Windows runtime, run:

```bat
start-procmis.bat
```

Then open:

```text
http://localhost:8000
```

The script creates a local `procmis` database, imports `database/schema.sql`, and starts the PHP server.

## Free Hosting Deployment

This app can be deployed on free PHP + MySQL hosting such as InfinityFree.

1. Create a free hosting account and site.
2. Create a MySQL database in the hosting control panel.
3. Open phpMyAdmin for that database.
4. Import `database/schema.sql` into the selected database.
5. Upload the project files to the hosting `htdocs` or public web folder.
6. Copy `database/config.example.php` to `database/config.php`.
7. Edit `database/config.php` with the database host, username, password, and database name from the hosting control panel.

If the host shows `403 Forbidden`, confirm that `index.html` and `index.php` are directly inside `htdocs`, not inside an extra project folder. Also remove any root `.htaccess` file from `htdocs`; the project does not need one for free shared hosting.

You can also upload `health.html` and `health.php` and test them directly:

```text
https://your-domain/health.html
https://your-domain/health.php
```

If `health.html` is also 403, the issue is the hosting account, domain, or `htdocs` mapping rather than this PHP app. If `health.html` works but `health.php` fails, PHP is blocked or not enabled. If both health checks work but the app fails, check `database/config.php` and the imported database schema.

## Deployment Notes

- Do not upload local runtime folders such as PHP or MariaDB binaries.
- Do not commit `database/config.php`.
- The portfolio entry URL can point to the site root or to `/pages/index.php`.
- Keep a backup of your database before showcasing form submissions publicly.

## Disclaimer

This is an independent portfolio demo project. It is not affiliated with any government agency, institution, or procurement office.
