# Golden Supply Inventory & Purchase Management — Project Guide

## 1. Project purpose

This is a one-warehouse inventory and purchase management application for Golden Supply Trading. It uses Laravel 12, Blade, Tailwind CSS, JavaScript, and a database (SQLite locally; MySQL for deployment).

The application manages:

- owner-controlled master records;
- purchase drafts, receipt, and cancellation;
- stock issues;
- owner-only opening stock and count adjustments;
- stock and purchase reports;
- owner-created staff accounts.

Public registration is not enabled. Accounts are created by the owner/staff management page or through the seed data.

## 2. Setup and running locally

Requirements:

- PHP 8.3 or newer;
- Composer;
- Node.js and npm;
- a supported database (SQLite or MySQL).

From the project directory:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. If the repository's SQLite database is already configured and populated, `migrate:fresh --seed` will reset it. Use that command only in a development database.

For development assets, use `npm run dev` in another terminal instead of or before `npm run build`.

Run the test suite:

```bash
php artisan test
```

## 3. Demo accounts

The demo seeder creates:

| Role | Name | Email | Password |
|---|---|---|---|
| Owner | Owner | `owner@example.com` | `password` |
| Staff | Staff One | `staff1@example.com` | `password` |
| Staff | Staff Two | `staff2@example.com` | `password` |

Sign in with the email address and password. Change seeded/default passwords before production use.

## 4. Owner guidelines

### 4.1 Daily responsibilities

1. Sign in with the owner account.
2. Review the dashboard, low-stock products, and recent movements.
3. Maintain categories, products, and suppliers.
4. Create staff accounts.
5. Record opening stock and count adjustments.
6. Review purchases and reports.

### 4.2 Master data

- Create and edit categories, products, and suppliers from their navigation/menu pages.
- Give each product a unique SKU, fixed unit, category, and nonnegative low-stock threshold.
- Use archive instead of deletion for records that have history.
- Do not archive a product with positive stock or an open draft.
- Do not reuse or repurpose archived records for unrelated items.

### 4.3 Opening stock

Opening stock is recorded at **Stock**:

1. Choose a product.
2. Enter quantity.
3. Post opening stock.

The application records an opening movement. Opening stock is owner-only and is only permitted according to the application’s stock guard rules.

### 4.4 Count adjustments

Count adjustments are owner-only:

1. Choose a product.
2. Enter the quantity counted physically.
3. Enter a reason.
4. Post the count.

If the physical count equals current stock, no adjustment should be posted. Corrections must not use direct balance editing.

### 4.5 Staff accounts

Open **Staff** or `/staff/create`, enter a name, email, password, and password confirmation. Staff accounts are owner-created; this project does not provide public registration.

### 4.6 Purchases

The owner can create and manage draft purchases, receive drafts, and cancel drafts according to the purchase policy. Receipts are atomic: all draft lines are posted together or the operation fails. A purchase must not be received twice.

## 5. Staff guidelines

### 5.1 Permitted work

Staff may:

- sign in;
- view allowed product, supplier, stock, purchase, and report pages;
- create purchase drafts;
- edit/cancel drafts they created;
- receive drafts they created, where permitted by the purchase policy;
- record stock issues.

Staff cannot:

- manage users;
- create/edit/archive categories, products, or suppliers;
- post opening stock or count adjustments;
- edit or delete posted stock movements;
- edit received or cancelled purchases;
- change another user's draft.

### 5.2 Create a purchase draft

1. Open **Purchases**.
2. Select **New draft**.
3. Enter a unique reference, active supplier, and order date.
4. Add different active products to the line items.
5. Enter a positive whole quantity and positive unit cost in MMK.
6. Create the draft.

Do not enter the same product more than once in a purchase.

### 5.3 Receive a purchase

Only receive a draft after all goods on the complete order have arrived. Receiving posts stock for every line and changes the purchase to Received. Repeated receipt should not increase stock twice.

Draft and cancelled purchases do not affect stock.

### 5.4 Issue stock

At **Stock**:

1. Select **Issue**.
2. Choose an active product.
3. Enter a positive quantity and reason/reference.
4. Post issue.

An issue that exceeds available stock must be rejected. The issue is recorded as movement history and updates cached stock.

## 6. Reports

- **Stock:** current balances.
- **Low-stock:** products whose current quantity is less than or equal to their threshold.
- **Movements:** immutable stock movement history, including product, type, direction, quantity, date, and poster.
- **Received purchases:** received orders only, excluding drafts/cancelled orders and filtered by supplier and receipt date.

Reports should be used to review operations, not as a substitute for correcting posted history.

## 7. Stock and purchase rules

- Stock is derived from movements; `current_quantity` is a cached balance.
- Posted stock movements must not be edited or deleted.
- Stock postings use today’s date.
- Purchase order dates may be today or earlier.
- Receipt reports use receipt date, not order date.
- Purchase receipts are complete-order receipts; partial receipt and reopening are out of scope.
- Quantities and thresholds are whole numbers.
- Unit conversions are not supported.
- Current stock cannot be negative through issue or adjustment workflows.
- Received/cancelled purchases cannot be edited or deleted.

## 8. Project structure

Important locations:

- `routes/web.php` — application routes;
- `routes/auth.php` — login/password routes;
- `app/Http/Controllers/` — web actions;
- `app/Http/Requests/` — validation;
- `app/Models/` — Eloquent models;
- `app/Policies/` — purchase/master authorization;
- `app/Services/` — purchase and stock domain operations;
- `database/migrations/` — database schema;
- `database/seeders/DatabaseSeeder.php` — demo users and records;
- `resources/views/` — Blade screens;
- `tests/Feature/` — feature tests.

## 9. Project maintenance guidelines

- Follow existing Laravel and Blade conventions.
- Keep authorization and validation server-side; do not rely only on hidden buttons or navigation.
- Keep stock balance changes in transaction-safe services and movement records.
- Do not directly edit posted stock movements or completed purchase history.
- Add or update feature tests for behavior changes.
- Run targeted tests, then the complete suite, and format PHP changes with Pint:

```bash
vendor/bin/pint --dirty --format agent
php artisan test
```

- Never use `migrate:fresh --seed` against production data.
- Change demo credentials and application secrets before deployment.
- Set MySQL credentials and production environment values in `.env` or the deployment environment; do not commit secrets.

## 10. Optional/out-of-scope items

CSV export, printable purchase orders, dashboard charts, and supplier contact notes require separate approval.

Phase I does not include POS, customer sales/invoices, payments/payables, purchase returns, partial receipts, approval workflows, multi-warehouse transfers, variants, serial/barcode tracking, expiry tracking, unit conversions, or Vue/Inertia.
