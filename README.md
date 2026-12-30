# Pharmacy

A bilingual (English / Arabic) pharmacy inventory management system built with **Laravel 10**. It keeps track of medicines, their batches and expiry dates, incoming/outgoing stock movements, and lets you scan a medicine's barcode with your phone or webcam to sell or restock it instantly.

## Features

- **Dashboard** – at-a-glance totals for medicines, total stock in hand, low-stock items, batches expiring soon, and expired batches.
- **Medicine catalog** – full CRUD with name, generic name, brand, category, barcode, unit, selling price, reorder level and description, plus search and pagination.
- **Batch tracking** – every stock entry is its own batch with a batch number, quantity, expiry date and optional purchase price. Filter by expired or expiring-soon batches.
- **Stock movements** – receive (incoming) and sell (outgoing) flows, backed by a complete movement history with type filters and search.
- **FEFO stock deduction** – when selling without a specific batch, stock is deducted from the earliest-expiring batch first, inside a database transaction with row locking.
- **Camera scanner** – scan QR / EAN-13 / EAN-8 / CODE-128 / CODE-39 / UPC / ITF barcodes, resolve them to a medicine (or a specific batch) and sell or receive stock without leaving the page.
- **Low-stock warnings** – medicines at or below their reorder level are flagged across the UI.
- **Bilingual UI** – switch between English and Arabic at any time; the Arabic layout renders fully right-to-left (RTL).

## Tech stack

| Layer      | Technology                            |
| ---------- | ------------------------------------- |
| Backend    | PHP 8.1+, Laravel 10                  |
| Database   | MySQL                                 |
| Frontend   | Blade templates, vanilla JS           |
| Barcode    | [html5-qrcode](https://github.com/mebjas/html5-qrcode) 2.3.8 |
| Build      | Vite (optional, for asset bundling)   |

## Requirements

- PHP >= 8.1 with the usual Laravel extensions (BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML)
- Composer
- MySQL 5.7+ / 8.0 (or MariaDB equivalent)
- Node.js & npm (optional, only if you want to build assets)

## Installation

```bash
# 1. Clone the repository
git clone <repository-url> pharmacy
cd pharmacy

# 2. Install PHP dependencies
composer install

# 3. Create the environment file and generate an application key
cp .env.example .env
php artisan key:generate
```

Configure your database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pharmacy_db
DB_USERNAME=root
DB_PASSWORD=
```

Then create the schema and load the sample data:

```bash
# 4. Create the database (adjust to your setup)
mysql -u root -p -e "CREATE DATABASE pharmacy_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Run migrations and seed sample medicines
php artisan migrate --seed

# 6. Serve the application
php artisan serve
```

The app will be available at `http://127.0.0.1:8000`.

> **Note on the scanner:** browsers only allow camera access over HTTPS or on `localhost`. Use `http://127.0.0.1:8000` (or `http://localhost:8000`) while developing.

### Optional: build assets

```bash
npm install
npm run dev      # development
npm run build    # production
```

## Database structure

| Table             | Purpose                                                        |
| ----------------- | -------------------------------------------------------------- |
| `users`           | Authentication (Laravel default).                              |
| `medicines`       | Master catalog of medicines and their pricing / reorder level. |
| `batches`         | Physical stock entries per medicine with expiry dates.         |
| `stock_movements` | Ledger of every `in` (received) and `out` (sold) event.        |

Relationships: a **Medicine** has many **Batches** and many **StockMovements**; a **Batch** belongs to a **Medicine** and has many **StockMovements**.

## Routes

| Method     | URI                       | Description                              |
| ---------- | ------------------------- | ---------------------------------------- |
| GET        | `/`                       | Dashboard                                |
| GET        | `/lang/{locale}`          | Switch interface language (`en` / `ar`)  |
| —          | `/medicines`              | Medicine resource (index, create, store, show, edit, update, destroy) |
| —          | `/batches`                | Batch resource (all except `show`)       |
| GET        | `/movements`              | Stock movement history                   |
| GET/POST   | `/movements/receive`      | Receive stock (form / submit)            |
| GET/POST   | `/movements/sell`         | Sell stock (form / submit)               |
| GET        | `/scan`                   | Camera scanner page                      |
| POST       | `/scan/lookup`            | Resolve a scanned code to a medicine/batch |
| POST       | `/scan/sell`              | Sell scanned stock (AJAX)                |
| POST       | `/scan/receive`           | Receive scanned stock (AJAX)             |

## Project structure

```
app/
├── Http/Controllers/       # Dashboard, Medicine, Batch, StockMovement, Scanner
└── Models/                 # Medicine, Batch, StockMovement
database/
├── migrations/             # medicines, batches, stock_movements
└── seeders/                # DatabaseSeeder, MedicineSeeder
resources/views/            # Blade views (medicines, batches, movements, scanner, dashboard)
lang/                       # en / ar translation files
routes/web.php              # Application routes
```

## Localization

The interface ships with English (`lang/en`) and Arabic (`lang/ar`) translations. Use the language switcher in the top bar; the choice is stored in the session and drives both the copy and the text direction (`ltr` / `rtl`).

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
