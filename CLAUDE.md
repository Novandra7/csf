# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Laravel Boost guidelines (conventions, tooling, Pest, Pint, Herd) live in @AGENTS.md. Follow them. Project skills are in `.agents/skills/`.

## What this is

A pharmacy product catalog (Apotek CSF), with the UI copy in Indonesian. The app has two parts:

- **Public catalog** (`/`, `/pabrik`, `/pencarian`, `/produk/{slug}`): browse and search products and manufacturers.
- **Admin** (`/admin`, `/admin/produk`): dashboard and product CRUD.

The admin has no authentication yet, so anyone can open it and change data. Protecting it at the edge (for example with Cloudflare Access on `/admin*`) is being considered, so keep every admin route under the `/admin` prefix.

The product data comes from `data katalog.xlsx`, which is not committed:

- The **Worksheet** sheet is the full stock list.
- The **non dot** sheet holds only non-prescription items. In the database this is `products.is_non_dot`.

## Commands

```bash
composer run dev                                  # dev servers (app served by Herd at https://csf.test)
npm run build                                     # build assets (needed if Vite manifest errors)
php artisan test --compact                        # full suite
php artisan test --compact --filter=name          # single test
php artisan test --compact tests/Feature/AdminProductTest.php
vendor/bin/pint --dirty --format agent            # format changed PHP
```

Tests run on in-memory SQLite (see `phpunit.xml`). Local `.env` uses MySQL.

## Architecture

The two parts of the app use different data paths. Keep them separate.

**Catalog (read-only):**

- The path is invokable controller → FormRequest → readonly DTO → repository contract → DTOs → view.
- FormRequests (`app/Http/Requests/Catalog*Request.php`) validate the query string and build filter DTOs, for example `toFilter()` returning `App\Data\CatalogSearchFilter`.
- Controllers depend on the contracts in `app/Contracts/`.
- `AppServiceProvider::$bindings` binds those contracts to `app/Repositories/Placeholder/*`. These hold hard-coded in-memory data and return `App\Data\*Data` DTOs, not Eloquent models.
- The catalog does not read the database yet. Moving it to the database means adding Eloquent-backed repositories and swapping the bindings.
- Catalog feature tests assert on the placeholder data.

**Admin (database):**

- `AdminDashboardController` and `AdminProductController` use Eloquent models directly: `Product`, `Category`, `Manufacturer`. There is no repository layer.
- Validation lives in `AdminProductIndexRequest` (filters) and `AdminProductRequest` (create and update).
- Product images go on the `public` disk under `products/`. Images only show after `php artisan storage:link`.

**Shared rules:**

- `App\Enums\StockLevel` is the only place stock status is defined: Safe, Low (≤ `LOW_THRESHOLD` = 10) and Empty. Both `ProductData` (catalog) and `Product` (admin, through `scopeWhereStockLevel`) use it. Change the threshold there.
- The schema is still in development and not deployed. Edit the existing migrations in place rather than adding new ones.

**Frontend:**

- Views are Blade with anonymous components. Use `x-layouts.app` for the catalog and `x-layouts.admin` for the admin. Feature components live in `resources/views/components/{catalog,admin,site}/`.
- Interactivity is Alpine.js. Each `Alpine.data` component lives in its own file in `resources/js/alpine/` and is registered in `resources/js/app.js`.
- Flowbite is also loaded. The Alpine focus plugin is not installed, so `x-trap` is unavailable.
- Tailwind v4 design tokens (colors) are defined in `@theme` in `resources/css/app.css`. Add new colors there and don't use arbitrary hex values.
- Static assets exported from Figma are in `public/images/{catalog,admin}/`.
