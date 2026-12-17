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
- **Public landing page** at `/` – a marketing page for guests with a product showcase, feature overview and links to staff login and the customer menu. Signed-in staff go straight to the dashboard.
- **Staff login page** at `/auth/login` – a split-screen login design with password visibility toggle, demo-credential helper and `admin` / `admin123` placeholders.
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
├── controllers/                 # Home (landing), Auth, Dashboard, Menu, Media, Order, Inventory, Sales, User, Customer
├── models/                      # User, Menu, Order, OrderItem, Inventory, Sale
└── views/                       # landing, layouts, auth, dashboard, menu, orders, inventory, sales, users, customer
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

- Landing page (guests; redirects signed-in staff to the dashboard): <http://localhost/POS-Final/>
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
3. Open **Settings → Environment Variables** and add the values listed in the
   [Environment Variables](#environment-variables) section below.
   Add them to **Production**, **Preview**, and **Development** (or at least
   Production and Preview) so every deployment can reach the database.
4. Click **Deploy**.

Environment variable changes are **not applied to existing deployments**. After
editing a value, go to **Deployments → (latest) → ⋯ → Redeploy**.

The first request may take a second or two (cold start). The login page should
load at `https://<project>.vercel.app/auth/login`.

#### Adding variables in the dashboard

1. Project → **Settings** → **Environment Variables**.
2. Click **Add New** (some Vercel versions show **Paste .env** — you can paste
   the block from the next section there).
3. Enter the **Key** exactly as shown (names are case-sensitive).
4. Enter the **Value** without quotes. Do not add `http://`, `https://`, or a
   port to `DB_HOST`; those go in separate variables.
5. Tick **Production**, **Preview**, and **Development**.
6. Mark `DB_PASS` as **Sensitive** so it cannot be viewed again.
7. Click **Save**, then redeploy.

#### Adding variables with the Vercel CLI (optional)

```bash
npm i -g vercel
vercel login
cd POS-Final
vercel link

# Add each value for each environment you deploy.
printf '%s' '<your-tidb-host>' | vercel env add DB_HOST production
printf '%s' '4000'              | vercel env add DB_PORT production
printf '%s' 'db_pos'            | vercel env add DB_NAME production
printf '%s' '<prefix>.root'     | vercel env add DB_USER production
printf '%s' '<your-password>'   | vercel env add DB_PASS production
printf '%s' 'true'              | vercel env add DB_SSL production
printf '%s' '0'                 | vercel env add APP_DEBUG production

# Repeat with "preview" and "development" instead of "production".
vercel --prod
```

> If you set variables only for **Production**, preview deployments will show
> `Database connection failed`. Either add the same values for Preview or use a
> separate preview database.

### 5. Verify the deployment

- `/auth/login` returns the login page.
- Log in with `admin` / `admin123` and **change the password immediately**.
- Create a menu item with an image, then confirm the image appears (it is served from `/media/menu/{id}`).
- Place and cancel a test order; confirm stock and sales values update.
- Check **Vercel → Deployments → Functions → Logs** if a page returns 500.

#### Health check: how to know it is working

Open **`https://<project>.vercel.app/health`**. It returns JSON with `200` when
everything is ready and `503` when something is missing.

A healthy response looks like this:

```json
{
  "ok": true,
  "checks": {
    "db_connection": true,
    "table_users": true,
    "table_menu_items": true,
    "table_orders": true,
    "table_order_items": true,
    "table_inventory": true,
    "table_sales_summary": true,
    "table_sessions": true,
    "menu_image_columns": true,
    "sessions_columns": true,
    "admin_user_exists": true,
    "admin_user_active": true
  },
  "details": { "database": "db_pos" },
  "hint": "The app is ready. Open /auth/login and sign in with admin / admin123."
}
```

| Health result | Meaning |
|---------------|---------|
| `ok: true` | PHP, database, tables, and the admin user are ready. |
| `db_connection: false` | Wrong `DB_*` values or TLS/network problem. Check `details.db_error`. |
| `table_*: false` | `database.sql` was not imported into the database shown in `details.database`. |
| `admin_user_exists: false` | Tables exist but the seed data/admin user was not imported. |
| `menu_image_columns: false` | The `menu_items` table was created by an older schema; re-import `database.sql`. |
| `sessions_columns: false` | The `sessions` table is missing or malformed; re-import `database.sql`. |

If tables are missing, run `database.sql` against the **same database name**
shown in `details.database` (default `db_pos`), then reload `/health`. Do not
import into a different database than `DB_NAME`.

> **Vercel Hobby limits:** function memory is capped (this project requests 1024 MB, the maximum allowed on Hobby at the time of writing) and execution time is limited. The app is sized for demo/small usage. For heavier production use, deploy the same code to a normal PHP host with persistent disk and a standard MySQL/MariaDB server.

---

## Environment Variables

The application reads these through `getenv()` in `config/database.php`. On
Vercel they are configured in **Project → Settings → Environment Variables**;
locally you can set real OS environment variables or rely on the XAMPP defaults.

### Required for Vercel + TiDB

| Variable | Required | Example value | Where to get it / notes |
|----------|----------|---------------|-------------------------|
| `DB_HOST` | **Yes** | `gateway01.ap-southeast-1.prod.aws.tidbcloud.com` | TiDB console → cluster → **Connect** → Host. Hostname only — no `https://` and no port. |
| `DB_PORT` | **Yes** | `4000` | TiDB public endpoint port (MySQL uses `3306`). |
| `DB_NAME` | **Yes** | `db_pos` | The database you created/imported into. Must match on both sides. |
| `DB_USER` | **Yes** | `3pTAoNNegb47Uc8.root` | TiDB **Connect** → User. Keep the full `<prefix>.root` value. |
| `DB_PASS` | **Yes** | *(your password)* | Shown when the cluster is created; reset it in the TiDB console if lost. Mark this value **Sensitive** in Vercel. |
| `DB_SSL` | **Recommended** | `true` | TiDB requires TLS. It is auto-enabled for `*.tidbcloud.com`, but set it explicitly. |
| `APP_DEBUG` | **Recommended** | `0` | `1` shows the real database error; use it only while debugging, then set back to `0`. |

That is **seven variables** for the first deploy:

```env
DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com
DB_PORT=4000
DB_NAME=db_pos
DB_USER=3pTAoNNegb47Uc8.root
DB_PASS=replace-with-your-password
DB_SSL=true
APP_DEBUG=0
```

> Replace the host/user/password with the exact values from the TiDB
> **Connect** dialog. Do not paste the `mysql -u ...` command itself.

A ready-to-import template is committed as **`vercel.env.example`**. Copy it to
`vercel.env`, fill in your four TiDB values, and paste/upload that file in
Vercel's **Add Environment Variable** form. `vercel.env` is ignored by Git.

### Optional

| Variable | Default | When to set it |
|----------|---------|----------------|
| `DB_SSL_CA` | `certs/isrgrootx1.pem` | Only if you use a different CA file (e.g. a CA downloaded from the TiDB Connect dialog). Leave unset to use the bundled Let's Encrypt root CA. |
| `DB_SSL_VERIFY` | `true` | Set to `false` only as a temporary last resort if certificate verification fails. Traffic stays encrypted, but the server is not verified. |
| `DB_CONNECT_TIMEOUT` | `10` | Increase if the TiDB cluster is slow to accept connections. |
| `APP_URL` | auto-detected | Set to `https://your-domain.com` when using a custom domain or a stable alias, so links/redirects use that URL. |
| `APP_BASE_PATH` | auto-detected | Leave unset on Vercel. `api/index.php` explicitly sets it to `""`. Locally, XAMPP detects `/POS-Final/public`. |

`TIDB_HOST`, `TIDB_PORT`, `TIDB_DB_NAME`, `TIDB_USER`, and `TIDB_PASSWORD` are
accepted as aliases. If both names are set, the `DB_*` value wins — so do not
set both to avoid confusion.

### Environment scope and redeploys

- Add the variables to **Production**, **Preview**, and **Development**. If you
  only add them to Production, preview deployments fail with
  `Database connection failed`.
- For a demo, all three scopes can point at the same TiDB database. For real
  use, point Preview at a separate database so test orders don't touch
  production data.
- Environment variable edits apply only to **new deployments**. Redeploy from
  **Deployments → ⋯ → Redeploy** (or run `vercel --prod`).
- Vercel injects `VERCEL` and `VERCEL_ENV` automatically. The app uses `VERCEL`
  to keep detailed error output off unless `APP_DEBUG=1` is set.
- The `.env` and `.env.example` files in the repository are **not** read by
  Vercel. `.env.example` is only a reference; `.env` is ignored by Git.

### Verify the database connection

1. Open `https://<project>.vercel.app/auth/login`.
2. If you see `Database connection failed. Please try again later.`:
   - Set `APP_DEBUG=1` in Vercel and redeploy to see the real error.
   - Check **Project → Logs** (or **Deployments → Functions → Logs**).
   - Common causes: wrong host/user, missing `.root` suffix, wrong database
     name, TLS/CA mismatch, or a paused TiDB cluster.
   - Set `APP_DEBUG=0` again after fixing it.
3. Test the same credentials from your machine:

   ```bash
   mysql --connect-timeout 15 \
     -u '<prefix>.root' -h '<host>' -P 4000 \
     --ssl-mode=VERIFY_IDENTITY \
     --ssl-ca=certs/isrgrootx1.pem \
     -p -D db_pos -e "SELECT COUNT(*) FROM users;"
   ```

   If this fails, the Vercel deployment will fail too — fix the database side
   first.

### TiDB network access

- **Starter / Essential:** the public endpoint is reachable without an IP
  allowlist; TLS is still required.
- **Dedicated:** configure the cluster IP allowlist. Vercel functions use
  dynamic egress IPs by default (static egress IPs require an Enterprise
  feature), so a demo usually allows `0.0.0.0/0`. Without this, connections
  time out even though the credentials are correct.

### Security

- Never commit the real `DB_PASS`; `.env` is already in `.gitignore`.
- Mark `DB_PASS` sensitive in Vercel. Values marked sensitive cannot be viewed
  later, only replaced.
- If the password is exposed, reset it in TiDB Cloud, update the Vercel
  variable, and redeploy.
- Use a dedicated database user with only the privileges the app needs when
  possible, instead of the cluster root account.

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
| GET | `/` | Public | Landing page for guests; signed-in staff are redirected to `/dashboard` |
| GET | `/home` | Public | Same as `/` |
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
