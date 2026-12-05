# Poke-Inv — Pokémon TCG Inventory Management

A PHP + MySQL inventory dashboard built on the existing `pokemon` database schema. Includes product listing, live summary cards, search, category/stock filters, create/edit/delete product operations, and CSV export.

## Features

- Dashboard summary: product count, units in stock, stock value, low-stock count.
- Product table connected to MySQL through PDO.
- Add, edit, and delete products using JSON API endpoints.
- Search by product, era/category, supplier, type, or ID.
- Filter by era and stock status.
- Export the current filtered inventory to CSV.
- Responsive desktop and mobile layout.
- Prepared SQL statements, server-side validation, and HTML escaping.

## Requirements

- PHP 8.1+ with PDO MySQL enabled.
- MySQL or MariaDB.
- Apache (XAMPP is an easy local setup).
- Import `database/pokeinv.sql`.

## Run with XAMPP on Windows

1. Extract this folder into `C:\\xampp\\htdocs\\Pokemon-Inventory-Project`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open HeidiSQL or phpMyAdmin and import `database/pokeinv.sql`. It creates the `pokemon` database and tables.
4. Check `config/database.php`. Defaults match the original project: host `localhost`, port `3307`, database `pokemon`, username `root`, password `root`. Change these to match your own MySQL setup. Many XAMPP installs use port `3306` and an empty root password.
5. Open `http://localhost/Pokemon-Inventory-Project/`.

If your XAMPP Apache uses a different port, use that port in the URL. If your MySQL server uses port `3306`, update `DB_PORT` in the config or change `$port`.

## API routes

All routes use `api/products.php`:

| Method | Purpose | Request body |
|---|---|---|
| `GET` | Read products and summary | none |
| `POST` | Create a product | JSON product fields |
| `PUT` | Update a product | JSON product fields plus `product_id` |
| `DELETE` | Delete a product | JSON `{ "product_id": 1 }` |

`api/options.php` returns categories and suppliers for form dropdowns.

Product fields: `product_name` (required), `category_id`, `supplier_id`, `product_type`, `quantity` (required non-negative integer), `price` (required non-negative number), `description`.

## Database settings

For local development, edit `config/database.php`. It also supports environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

Never commit production credentials or API keys to GitHub. The bundled credentials are development defaults from the original project and should be changed to match your machine.

## Important notes

- Prices are displayed as USD because the original dashboard labels them `Price (USD)`. If you want another currency, update the labels and formatting.
- Product delete is permanent.
- This is a local project starter, not a production-hardened multi-user system. Before public deployment, add authentication/authorization, CSRF protection for browser sessions, rate limiting, and deployment-specific secrets.
- `database/testquery.sql` is a small test schema and should not be imported after the main `database/pokeinv.sql` unless you intentionally want to test separately.
