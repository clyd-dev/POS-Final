# Restaurant POS System

A lightweight restaurant Point-of-Sale and back-office system built with **plain PHP (MVC-style, no framework)** and **MySQL/MariaDB or TiDB Cloud**. It covers menu management, order taking, stock deduction, inventory, users/roles, and sales reporting, plus a public customer-facing menu page.

The application runs in two supported environments:

- **Local:** XAMPP / Apache + MySQL or MariaDB
- **Cloud:** **Vercel** (serverless PHP) + **TiDB Cloud** (MySQL-compatible)

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Project Structure](#project-structure)
- [Local Installation (XAMPP)](#local-installation-xampp)
- [Deploy to Vercel + TiDB Cloud](#deploy-to-vercel--tidb-cloud)
- [Environment Variables](#environment-variables)
- [Default Login](#default-login)
- [Usage](#usage)
- [Routes](#routes)
- [Database](#database)
- [How Images Are Stored](#how-images-are-stored)
- [How Orders Affect Stock and Sales](#how-orders-affect-stock-and-sales)
- [Security Notes](#security-notes)
- [Known Limitations](#known-limitations)
- [Troubleshooting](#troubleshooting)
- [Repository Contents](#repository-contents)

---

## Features

### Staff / Admin
- **Authentication** – session-based login, logout, and password change. Sessions are stored in the database, so they work across serverless instances.
- **Role-based access** – `Admin` and `Cashier`.
- **Dashboard** – today's orders/revenue, total menu items, low-stock alerts, recent orders, best sellers, and a 7-day sales chart.
- **Menu management** – create, edit, delete items; categories; price/stock/status; image upload stored in the database.
- **Order taking** – searchable menu grid, cart with quantity controls, receipt preview, payment method, and printable receipt.
- **Automatic stock deduction** – stock is reduced in a database transaction when an order is saved.
- **Order cancellation** – restores stock and reverses the daily sales total (admin only, only once).
- **Inventory management** – track supplies, units, and reorder levels; low-stock indicator.
- **Sales reports** – daily/weekly/monthly totals, best sellers, per-category breakdown, trend chart, and admin-only CSV export.
- **User management (admin)** – create, edit, deactivate, delete users, and reset passwords.

### Customer
- **Public menu page** at `/customer/menu` – category filters, item cards, prices, and stock status (display only; no online checkout).

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.x (procedural + OOP, custom MVC router) |
| Database | MySQL 5.7+ / MariaDB 10.2+ / **TiDB Cloud** (MySQL compatible, TLS) |
| Frontend | HTML5, Bootstrap 4, AdminLTE 3, jQuery, Chart.js, DataTables (CDN) |
| Local server | Apache with `mod_rewrite` (XAMPP) |
| Cloud | Vercel serverless functions via [`vercel-php`](https://github.com/juicyfx/vercel-php) |
| DB access | `mysqli` (prepared statements in several models, escaped queries elsewhere) |
| Sessions | Custom `SessionHandlerInterface` backed by the `sessions` table |

---

## Requirements

**Local (XAMPP):**
- PHP **7.4+** (developed/tested on **8.2**)
- MySQL **5.7+** or MariaDB **10.2+**
- Apache with `mod_rewrite` and `AllowOverride All`
- PHP extensions: `mysqli`, `fileinfo`
- Internet access for CDN assets (Bootstrap/AdminLTE/jQuery/Chart.js)

**Vercel:**
- A GitHub (or GitLab/Bitbucket) repository connected to Vercel
- A TiDB Cloud Starter/Essential cluster (free tier is enough for a demo)
- No build step and no local PHP installation are required

---

## Project Structure

```
POS-Final/
├── index.php                    # Local entry point → redirects to public/
├── api/index.php                # Vercel/serverless entry point (rewritten here)
├── database.sql                 # Schema + seed data (idempotent)
├── vercel.json                  # Vercel runtime, rewrites, and function config
├── .vercelignore                # Keeps large local artifacts out of deployments
├── certs/
│   └── isrgrootx1.pem           # Let's Encrypt root CA used by TiDB Cloud TLS
├── public/                      # Web root (BASE_URL points here locally)
│   ├── app.php                  # Front controller: bootstrap, BASE_URL, helpers
│   ├── .htaccess                # Pretty-URL rewrite rules (Apache)
│   ├── css/, js/, images/
│   ├── uploads/menu/            # Legacy upload folder (new images go to the DB)
│   └── assets/feane/            # Customer menu assets
├── core/
│   ├── App.php                  # Router + session/auth gate
│   ├── Controller.php           # Base controller
│   ├── Model.php                # Base model (shared DB connection)
│   └── SessionHandler.php       # Database-backed sessions
├── config/
│   └── database.php             # DB credentials from environment variables
├── controllers/                 # Auth, Dashboard, Menu, Media, Order, Inventory, Sales, User, Customer
├── models/                      # User, Menu, Order, OrderItem, Inventory, Sale
└── views/                       # layouts, auth, dashboard, menu, orders, inventory, sales, users, customer
```

> The ZIP, MP4, PPTX, and `Ayco_Navarro-Final_project/` folder are submission/documentation artifacts. They are **not** used at runtime and are excluded from Vercel deployments via `.vercelignore`.

---

## Local Installation (XAMPP)

### 1. Place the project in the web root

```
F:\xampp\htdocs\POS-Final
```

Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Import the database

Use phpMyAdmin (http://localhost/phpmyadmin) → **Import** → select `database.sql`, or run:

```bash
mysql -u root < database.sql
```

The script creates the `db_pos` database, all tables (including `sessions`), a default admin user, 9 sample menu items, and 5 sample inventory items. It is safe to re-run: tables use `IF NOT EXISTS` and seed data is only inserted when missing.

### 3. Configure the base URL

The front controller auto-detects `/POS-Final/public`. If your folder or host is different, set `APP_BASE_PATH` (or the `APP_BASE_PATH` environment variable) in `public/app.php`. `BASE_URL` itself is derived automatically from the request host.

### 4. Configure the database (if needed)

`config/database.php` reads environment variables first, then falls back to the standard XAMPP setup:

| Variable | Default |
|----------|---------|
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `db_pos` |
| `DB_USER` | `root` |
| `DB_PASS` | *(empty)* |

On XAMPP the defaults work out of the box.

### 5. Open the app

- Root (redirects to the login/dashboard): <http://localhost/POS-Final/>
- Staff login: <http://localhost/POS-Final/public/auth/login>
- Customer menu: <http://localhost/POS-Final/public/customer/menu>

Make sure Apache has `mod_rewrite` enabled and `AllowOverride All` set for `htdocs` (XAMPP's default `httpd.conf` already does this).

---

## Deploy to Vercel + TiDB Cloud

The app is already prepared for Vercel:

- `api/index.php` is the serverless entry point.
- `vercel.json` runs `api/index.php` on `vercel-php@0.7.4` (PHP 8.3) and rewrites all non-static requests to it. Files in `public/` (CSS, JS, images, Feane assets) are served by Vercel's CDN because `public/` is the static output directory.
- `core/SessionHandler.php` stores sessions in the database (Vercel instances do not share local files).
- Uploaded menu images are stored in the database and served by `MediaController` (`/media/menu/{id}`), because the Vercel filesystem is read-only.
- `config/database.php` supports TLS, which TiDB Cloud requires.

### 1. Create a TiDB Cloud cluster

1. Sign in at <https://tidbcloud.com> and create a **Starter** (or Essential) cluster.
2. Open the cluster → **Connect** and copy:
   - Host, e.g. `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`
   - Port `4000`
   - User, e.g. `3pTAoNNegb47Uc8.root`
   - Password
3. Create the application database. In the TiDB SQL editor run:

   ```sql
   CREATE DATABASE IF NOT EXISTS db_pos;
   ```

   (Or import the schema described below; `database.sql` also contains this statement.)

4. Download the **CA cert** from the Connect dialog if you want to pin the TiDB CA. Starter/Essential clusters use Let's Encrypt, and `certs/isrgrootx1.pem` is already included. If you use the downloaded file instead, commit it and point `DB_SSL_CA` at it.

### 2. Import the schema into TiDB

From a machine with the MySQL client installed:

```bash
mysql --connect-timeout 15 \
  -u '<prefix>.root' -h '<host>' -P 4000 \
  --ssl-mode=VERIFY_IDENTITY \
  --ssl-ca=certs/isrgrootx1.pem \
  -p -D db_pos < database.sql
```

Alternatively, open the TiDB SQL editor and paste the contents of `database.sql` (it creates the database and switches to it).

This creates the tables plus the default admin and sample data.

### 3. Push the repository to GitHub

```bash
git add -A
git commit -m "Prepare deployment"
git push
```

`.gitignore` keeps the large submission artifacts out of Git; `.vercelignore` keeps them out of the Vercel upload as well.

### 4. Import the project in Vercel

1. In Vercel choose **Add New → Project** and import the repository.
2. Framework preset: **Other**. Leave the build command and output directory empty — there is no build step.
3. Add the environment variables from the [Environment Variables](#environment-variables) section. At minimum:

   ```
   DB_HOST=<your TiDB host>
   DB_PORT=4000
   DB_NAME=db_pos
   DB_USER=<your TiDB user>
   DB_PASS=<your TiDB password>
   DB_SSL=true
   APP_DEBUG=0
   ```

4. Click **Deploy**.

The first request may take a second or two (cold start). The login page should load at `https://<project>.vercel.app/auth/login`.

### 5. Verify the deployment

- `/auth/login` returns the login page.
- Log in with `admin` / `admin123` and **change the password immediately**.
- Create a menu item with an image, then confirm the image appears (it is served from `/media/menu/{id}`).
- Place and cancel a test order; confirm stock and sales values update.
- Check **Vercel → Deployments → Functions → Logs** if a page returns 500.

> **Vercel Hobby limits:** function memory is capped (this project requests 1024 MB, the maximum allowed on Hobby at the time of writing) and execution time is limited. The app is sized for demo/small usage. For heavier production use, deploy the same code to a normal PHP host with persistent disk and a standard MySQL/MariaDB server.

---

## Environment Variables

| Variable | Default | Purpose |
|----------|---------|---------|
| `DB_HOST` | `localhost` | Database host (`TIDB_HOST` is accepted as an alias) |
| `DB_PORT` | `3306` (`4000` for TiDB) | Database port |
| `DB_NAME` | `db_pos` | Database name (`TIDB_DB_NAME` alias) |
| `DB_USER` | `root` | Database user (`TIDB_USER` alias) |
| `DB_PASS` | *(empty)* | Database password (`TIDB_PASSWORD` alias) |
| `DB_SSL` | auto (`true` for `*.tidbcloud.com`) | Enable TLS |
| `DB_SSL_CA` | `certs/isrgrootx1.pem` | CA certificate path |
| `DB_SSL_VERIFY` | `true` | Verify the server certificate |
| `DB_CONNECT_TIMEOUT` | `10` | Connection timeout in seconds |
| `APP_DEBUG` | `true` locally, `false` on Vercel | Show detailed errors |
| `APP_URL` | auto-detected | Override the public base URL (custom domains) |
| `APP_BASE_PATH` | auto-detected | URL path where the app is mounted |

Aliases (`TIDB_*`) are convenient when copying credentials from the TiDB console. `DB_*` wins when both are set.

---

## Default Login

| Username | Password | Role |
|----------|----------|------|
| `admin` | `admin123` | Admin |

**Change this password immediately** after the first login (user dropdown → *Change Password*, or **User Management → key icon**).

New users are created by an admin from **User Management** or **Register New User**. There is no public self-registration.

---

## Usage

### Cashier workflow
1. Sign in.
2. **New Order** → search/select items → adjust quantities.
3. Enter customer name and payment method → **Complete Order** → confirm.
4. The receipt opens; use **Print Receipt** if needed.
5. Stock is deducted automatically and the order appears under **Orders**.

### Admin workflow
- Manage menu items, prices, stock, and images under **Menu Management**.
- Track supplies under **Inventory**; low-stock items are highlighted.
- Review revenue and best sellers under **Sales Reports** (CSV export available).
- Cancel a completed order from **Orders** (stock is restored and the daily total is reversed).
- Manage staff accounts and roles under **User Management**.

### Changing a password
- Any user: user dropdown (top-right) → **Change Password**.
- Admins can also reset another user's password from **User Management** (key icon).

---

## Routes

| Method | Route | Access | Description |
|--------|-------|--------|-------------|
| GET | `/` | Auth | Redirects to dashboard (login if guest) |
| GET/POST | `/auth/login` | Public | Login |
| GET/POST | `/auth/register` | Admin | Create a user |
| GET | `/auth/logout` | Auth | Destroy session |
| GET | `/dashboard` | Auth | Dashboard |
| GET | `/order` | Auth | Order list/filter |
| GET/POST | `/order/create` | Auth | New order |
| GET | `/order/receipt/{id}` | Auth | Printable receipt |
| GET | `/order/cancel/{id}` | Admin | Cancel + restock |
| GET | `/menu` | Auth | Menu list |
| GET/POST | `/menu/create` | Auth | Add item (image upload) |
| GET/POST | `/menu/edit/{id}` | Auth | Edit item (optional new image) |
| GET | `/menu/delete/{id}` | Auth | Delete (blocked if used in orders) |
| GET | `/media/menu/{id}` | Public | Serves a menu image from the database |
| GET | `/inventory` | Auth | Inventory list |
| POST | `/inventory/create` | Auth | Add supply |
| POST | `/inventory/update` | Auth | Update supply (`id` in POST) |
| GET | `/inventory/delete/{id}` | Auth | Delete supply |
| GET | `/sales` | Auth | Sales reports |
| GET | `/sales/export` | Admin | CSV export |
| GET | `/user` | Admin | User list |
| POST | `/user/create` | Admin | Create user |
| POST | `/user/update/{id}` | Admin | Update user |
| GET | `/user/delete/{id}` | Admin | Delete user (blocked if referenced by orders) |
| GET/POST | `/user/changePassword/{id}` | Self or Admin | Change password |
| GET | `/customer/menu` | Public | Customer-facing menu |

Routing convention: `/{controller}/{method}/{params}` (e.g. `/menu/edit/3` → `MenuController::edit(3)`).

---

## Database

Database name: **`db_pos`**

| Table | Purpose |
|-------|---------|
| `users` | Staff accounts, role (`Admin`/`Cashier`), status, hashed passwords |
| `menu_items` | Products: name, category, price, stock, image metadata, availability, image blob |
| `orders` | Order header: number, cashier, customer, total, payment, status |
| `order_items` | Line items linked to orders and menu items |
| `inventory` | Supplies with quantity, unit, and reorder level |
| `sales_summary` | One row per day: total orders and revenue for fast reporting |
| `sessions` | Server-side PHP sessions (required on serverless hosts) |

Relationships:
- `orders.user_id` → `users.user_id` (`ON DELETE RESTRICT`)
- `order_items.order_id` → `orders.order_id` (`ON DELETE CASCADE`)
- `order_items.menu_id` → `menu_items.menu_id` (`ON DELETE RESTRICT`)

---

## How Images Are Stored

Menu images are stored **inside the database** (`menu_items.image_data` + `image_mime`) instead of on disk:

- This works on Vercel, where the filesystem is read-only and ephemeral.
- Uploads are validated by MIME type (`image/jpeg`, `image/png`, `image/gif`) and capped at **4 MB** to stay under TiDB's 6 MB per-row limit.
- Images are served by `GET /media/menu/{id}` with long-lived cache headers.
- The old `public/uploads/menu/` folder is retained for compatibility, but new uploads no longer use it.
- Seeded items use bundled images such as `f1.png`, resolved from `public/assets/feane/images/`.

---

## How Orders Affect Stock and Sales

1. The order form posts menu IDs and quantities.
2. The server **re-reads each menu item from the database** and uses the stored price (client-submitted prices/totals are ignored).
3. Availability and stock are validated.
4. Inside a transaction, the order + line items are inserted, stock is decremented, and `sales_summary` is incremented.
5. If any step fails (e.g. insufficient stock), the transaction is rolled back.
6. Cancelling a completed order restores stock, marks it `Cancelled`, and decrements `sales_summary`. Cancelling twice is rejected.

---

## Security Notes

Implemented:
- Passwords hashed with `password_hash()` / verified with `password_verify()`.
- Session-based auth gate in `core/App.php`, plus per-action `requireAuth()` / `requireAdmin()` checks.
- Secure session cookie flags (`HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS) and database-backed sessions.
- Output escaped with `htmlspecialchars()` in views.
- SQL values escaped via `mysqli_real_escape_string`, with prepared statements in several models.
- Upload MIME/size validation; server-side price recalculation on orders.
- Database transactions for order creation/cancellation.
- Database TLS supported for TiDB Cloud.

Not implemented (acceptable for a school/demo project, not for production):
- CSRF tokens on forms.
- Full prepared statements everywhere (some queries are built by string interpolation after escaping).
- Rate limiting / login throttling.
- HTTPS enforcement at the application level (Vercel provides HTTPS automatically).
- Audit logging.

---

## Known Limitations

- **Customer menu is display-only** – the cart button shows an alert; there is no online ordering/payment flow.
- **No server-side pagination** – tables use client-side DataTables; fine for small datasets.
- **Reports depend on `sales_summary`** – orders inserted directly into the database (bypassing the app) won't appear in reports.
- **Single currency** – `₱` is hard-coded in the views.
- **Menu/inventory edits and deletes are available to all authenticated staff**, not only admins.
- **Serverless cold starts** – the first request after idle can take noticeably longer on Vercel.
- **TiDB row limit** – keep images under 4 MB (enforced) to stay below the 6 MB single-row limit.
- **`views/customer/menu(old).php`** and the top-level `assets/` folder are legacy/reference copies; the active page is `views/customer/menu.php` using `public/assets/feane/`.

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `Database connection failed` locally | Start MySQL; confirm `db_pos` exists and credentials in `config/database.php` / environment are correct. Set `APP_DEBUG=1` for the real error. |
| TiDB: `certificate verify failed` | Point `DB_SSL_CA` at the CA downloaded from the TiDB Connect dialog, or set `DB_SSL_VERIFY=false` (encrypted but unverified) as a last resort. |
| TiDB: `Access denied` or `Unknown database` | Confirm the database name (`db_pos`), user prefix (e.g. `3pTAoNNegb47Uc8.root`), and that the schema was imported into that database. |
| `404` on `/dashboard`, `/menu`, etc. locally | Enable `mod_rewrite` and `AllowOverride All`; confirm `public/.htaccess` exists. |
| Links point to the wrong host/folder locally | Set `APP_BASE_PATH` (or the environment variable) to the URL path of `public`, e.g. `/POS-Final/public`. |
| `Table 'db_pos.users' doesn't exist` | Import `database.sql` into the correct database. |
| Images not showing after upload | Confirm the `menu_items` table has `image_mime` and `image_data` columns (re-import `database.sql` or run the `ALTER TABLE` statements). |
| Images 404 on Vercel | Confirm the `vercel.json` asset rewrites are present and that `public/assets/feane/images` was committed. |
| Login works but immediately logs out on Vercel | Confirm the `sessions` table exists and the DB user can write to it. |
| Login fails with default credentials | Re-import `database.sql` or reset the admin password in the DB with `password_hash('newpass', PASSWORD_DEFAULT)`. |
| Blank page / 500 | Check the Apache error log (`F:\xampp\apache\logs\error.log`) locally, or Vercel → Functions → Logs in the cloud. |
| Vercel deployment too large | Confirm `.vercelignore` excludes the ZIP/MP4/PPTX/`Ayco_Navarro-Final_project` artifacts. |

---

## Repository Contents

| Item | Description |
|------|-------------|
| `index.php`, `api/`, `core/`, `controllers/`, `models/`, `views/`, `public/`, `config/`, `database.sql`, `certs/` | Application source |
| `vercel.json`, `.vercelignore` | Vercel deployment configuration |
| `assets/` | Source template assets (AdminLTE + Feane) |
| `Ayco_Navarro-Final_project/` | Submission copy of the project and demo video |
| `Ayco_Navarro-Final_project.zip`, `1221.mp4`, `POS-PRO.pptx` | Submission/documentation artifacts (large; not used at runtime) |

---

## License

Academic/educational project. Bundled third-party assets (AdminLTE, Bootstrap, Feane template, Font Awesome, Chart.js, DataTables) keep their respective licenses.
