# Restaurant POS System

A lightweight restaurant Point-of-Sale and back-office system built with **plain PHP (MVC-style, no framework)** and **MySQL/MariaDB**. It handles menu management, order taking, stock deduction, inventory, users/roles, and sales reporting, plus a public customer-facing menu page.

Tested on **XAMPP (PHP 8.2.12, MariaDB 10.4.32, Apache on Windows)**.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Default Login](#default-login)
- [Usage](#usage)
- [Routes](#routes)
- [Database](#database)
- [Configuration](#configuration)
- [How Orders Affect Stock and Sales](#how-orders-affect-stock-and-sales)
- [Security Notes](#security-notes)
- [Known Limitations](#known-limitations)
- [Troubleshooting](#troubleshooting)
- [Repository Contents](#repository-contents)

---

## Features

### Staff / Admin
- **Authentication** – session-based login, logout, and password change.
- **Role-based access** – `Admin` and `Cashier`.
- **Dashboard** – today's orders/revenue, total menu items, low-stock alerts, recent orders, best sellers, and a 7-day sales chart.
- **Menu management** – create, edit, delete items; categories; price/stock/status; image upload with type and size validation.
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

| Layer     | Technology |
|-----------|------------|
| Backend   | PHP 8.x (procedural + OOP, custom MVC router) |
| Database  | MySQL 5.7+ / MariaDB 10.2+ (InnoDB, `utf8mb4`) |
| Frontend  | HTML5, Bootstrap 4, AdminLTE 3, jQuery, Chart.js, DataTables (CDN) |
| Server    | Apache with `mod_rewrite` (XAMPP) |
| Database access | `mysqli` (prepared statements in several models, escaped queries elsewhere) |

---

## Requirements

- PHP **7.4+** (developed/tested on **8.2**)
- MySQL **5.7+** or MariaDB **10.2+**
- Apache with `mod_rewrite` and `AllowOverride All`
- PHP extensions: `mysqli`
- Internet access for CDN assets (Bootstrap/AdminLTE/jQuery/Chart.js) and placeholder images

---

## Project Structure

```
POS-Final/
├── index.php                 # Root entry point → redirects to public/index.php
├── database.sql              # Schema + seed data (idempotent)
├── public/                   # Web root (BASE_URL points here)
│   ├── index.php             # Front controller: bootstraps app, defines BASE_URL
│   ├── .htaccess             # Pretty-URL rewrite rules
│   ├── css/, js/             # App custom styles/scripts
│   ├── images/
│   ├── uploads/menu/         # Uploaded menu item images
│   └── assets/feane/         # Customer menu assets (images/css/fonts/js)
├── core/
│   ├── App.php               # Router + session/auth gate
│   ├── Controller.php        # Base controller (views, redirects, auth helpers)
│   └── Model.php             # Base model (DB connection + query helpers)
├── config/
│   └── database.php          # Database credentials
├── controllers/              # Auth, Dashboard, Menu, Order, Inventory, Sales, User, Customer
├── models/                   # User, Menu, Order, OrderItem, Inventory, Sale
├── views/
│   ├── layouts/              # header (navbar/sidebar), footer
│   ├── includes/alerts.php   # Flash messages
│   ├── auth/                 # login, register
│   ├── dashboard/
│   ├── menu/                 # index, create, edit
│   ├── orders/               # index, create, receipt
│   ├── inventory/
│   ├── sales/
│   ├── users/                # index, change_password
│   └── customer/menu.php     # Public menu
└── assets/                   # Source assets (AdminLTE + Feane template)
```

> The ZIP, MP4, PPTX, and `Ayco_Navarro-Final_project/` folder are submission/documentation artifacts. They are **not** used by the application at runtime.

---

## Installation

### 1. Place the project in the web root

Copy/clone the folder so it is reachable as:

```
F:\xampp\htdocs\POS-Final
```

Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 2. Import the database

Use phpMyAdmin (http://localhost/phpmyadmin) → **Import** → select `database.sql`, or run:

```bash
mysql -u root < database.sql
```

The script creates the `db_pos` database, all tables, a default admin user, 9 sample menu items, and 5 sample inventory items. It is safe to re-run: tables use `IF NOT EXISTS` and seed data is only inserted when missing.

### 3. Configure the base URL

Open `public/index.php` and adjust `BASE_URL` if your folder name or host is different:

```php
define('BASE_URL', 'http://localhost/POS-Final/public');
```

This value is used for every link, redirect, asset, and image. If the app is not at `/POS-Final/public`, links will break until this is updated.

### 4. Configure the database (if needed)

`config/database.php` defaults to the standard XAMPP setup:

```php
private $host = 'localhost';
private $db_name = 'db_pos';
private $username = 'root';
private $password = '';
```

Change these if your MySQL credentials differ.

### 5. Open the app

- Root (redirects to the login/dashboard): <http://localhost/POS-Final/>
- Staff login: <http://localhost/POS-Final/public/auth/login>
- Customer menu: <http://localhost/POS-Final/public/customer/menu>

Make sure Apache has `mod_rewrite` enabled and `AllowOverride All` set for `htdocs` (XAMPP's default `httpd.conf` already does this).

---

## Default Login

| Username | Password  | Role  |
|----------|-----------|-------|
| `admin`  | `admin123`| Admin |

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
| `menu_items` | Products: name, category, price, stock, image, availability |
| `orders` | Order header: number, cashier, customer, total, payment, status |
| `order_items` | Line items linked to orders and menu items |
| `inventory` | Supplies with quantity, unit, and reorder level |
| `sales_summary` | One row per day: total orders and revenue for fast reporting |

Relationships:
- `orders.user_id` → `users.user_id` (`ON DELETE RESTRICT`)
- `order_items.order_id` → `orders.order_id` (`ON DELETE CASCADE`)
- `order_items.menu_id` → `menu_items.menu_id` (`ON DELETE RESTRICT`)

---

## Configuration

| Setting | File | Notes |
|---------|------|-------|
| `BASE_URL` | `public/index.php` | Must match the public URL of the app |
| DB host/name/user/password | `config/database.php` | Defaults to XAMPP (`root`, empty password, `db_pos`) |
| Upload folder | `controllers/MenuController.php` → `BASE_PATH . '/public/uploads/menu/'` | Created automatically |
| Allowed image types / max size | `MenuController.php` | JPG, JPEG, PNG, GIF; 5 MB |
| Currency symbol | views | Hard-coded `₱` in views |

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
- Output escaped with `htmlspecialchars()` in most views.
- SQL values escaped via `mysqli_real_escape_string`, with prepared statements in several models.
- Upload extension/size validation; server-side price recalculation on orders.
- Database transactions for order creation/cancellation.

Not implemented (acceptable for a school/demo project, not for production):
- CSRF tokens on forms.
- Full prepared statements everywhere (some queries are built by string interpolation after escaping).
- Rate limiting / login throttling.
- HTTPS enforcement.
- Audit logging.

---

## Known Limitations

- **Customer menu is display-only** – the cart button shows an alert; there is no online ordering/payment flow.
- **No server-side pagination** – tables use client-side DataTables; fine for small datasets.
- **Reports depend on `sales_summary`** – orders inserted directly into the database (bypassing the app) won't appear in reports.
- **`vercel.json` is legacy** – the app targets Apache/PHP + MySQL and is not supported on Vercel as configured (it references a removed `api/index.php`). Deploy to a standard PHP/MySQL host instead.
- **Single currency** – `₱` is hard-coded in the views.
- Menu/inventory edits and deletes are available to **all authenticated staff**, not only admins.
- The `views/customer/menu(old).php` file and the `assets/` folder are legacy/reference copies; the active page is `views/customer/menu.php` using `public/assets/feane/`.

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `Database connection failed` | Start MySQL; confirm `db_pos` exists and credentials in `config/database.php` are correct. |
| `404` on `/dashboard`, `/menu`, etc. | Enable `mod_rewrite` and `AllowOverride All`; confirm `public/.htaccess` is present. |
| Links point to the wrong host/folder | Update `BASE_URL` in `public/index.php`. |
| `Table 'db_pos.users' doesn't exist` | Import `database.sql`. |
| Images not showing | Ensure `public/uploads/menu` is writable and `public/assets/feane/images` exists. Re-run the install steps if the folder was removed. |
| Login fails with default credentials | Re-import `database.sql` or reset the admin password in the DB with `password_hash('newpass', PASSWORD_DEFAULT)`. |
| Blank page / 500 | Check Apache error log (`F:\xampp\apache\logs\error.log`) and `public/index.php` error reporting. |

---

## Repository Contents

| Item | Description |
|------|-------------|
| `index.php`, `core/`, `controllers/`, `models/`, `views/`, `public/`, `config/`, `database.sql` | Application source |
| `assets/` | Source template assets (AdminLTE + Feane) |
| `Ayco_Navarro-Final_project/` | Submission copy of the project and demo video |
| `Ayco_Navarro-Final_project.zip`, `1221.mp4`, `POS-PRO.pptx` | Submission/documentation artifacts (large; not used at runtime) |
| `vercel.json` | Legacy deployment config (not used for local XAMPP setup) |

---

## License

Academic/educational project. Bundled third-party assets (AdminLTE, Bootstrap, Feane template, Font Awesome, Chart.js, DataTables) keep their respective licenses.
