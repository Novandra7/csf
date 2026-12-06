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

Deploy is Docker: `docker compose up -d --build` runs FrankenPHP on port 8080 with MySQL 8.4. It reads `.env` next to `compose.yaml`. `docker/entrypoint.sh` runs `migrate --force` and `optimize` on every start, so config changes need a container restart. The `backup` service copies `storage/app/public` to a private Backblaze B2 bucket once a week (`B2_*` in `.env`).

## Architecture

The two parts of the app use different data paths. Keep them separate.

**Catalog (read-only):**

- The path is invokable controller → FormRequest → filter DTO → repository contract → `App\Data\*Data` DTOs → view.
- FormRequests (`app/Http/Requests/Catalog*Request.php`) validate the query string and build filter DTOs, for example `toFilter()`.
- `AppServiceProvider::$bindings` binds the contracts in `app/Contracts/`:
  - products and manufacturers to `app/Repositories/Eloquent/*`, which read the database and map models through `ProductData::fromModel()`;
  - categories to `PlaceholderCategoryRepository`, a static list of category tiles tied to the design (icons, colors).
- Category filters only match products whose `category_id` is set. Imported products have no category yet.

**Admin (database):**

- `AdminDashboardController` and `AdminProductController` use Eloquent models directly: `Product`, `Category`, `Manufacturer`. There is no repository layer.
- Validation lives in `AdminProductIndexRequest` (filters) and `AdminProductRequest` (create and update).
- Product images go under `products/` on the disk named by `config("filesystems.product_disk")` (`FILESYSTEM_PRODUCT_DISK`). Locally that is `public` (needs `php artisan storage:link`); in production it is `s3` pointed at Cloudflare R2. Always go through `Product::imageDisk()`.

**Shared rules:**

- `App\Enums\StockLevel` is the only place stock status and its label are defined: Safe, Low (≤ `LOW_THRESHOLD` = 10) and Empty. Both `ProductData` and `Product::scopeWhereStockLevel` use it.
- Slugs come from `HasUniqueSlug::uniqueSlug()` (on `Product` and `Manufacturer`), which adds `-2`, `-3`, … when a slug is taken. Real data has names that share a slug.
- The schema is still in development and not deployed. Edit the existing migrations in place rather than adding new ones.

**Frontend:**

- Views are Blade with anonymous components. Use `x-layouts.app` for the catalog and `x-layouts.admin` for the admin. Feature components live in `resources/views/components/{catalog,admin,site}/`.
- Interactivity is Alpine.js. Each `Alpine.data` component lives in its own file in `resources/js/alpine/` and is registered in `resources/js/app.js`.
- Flowbite is also loaded. The Alpine focus plugin is not installed, so `x-trap` is unavailable.
- Tailwind v4 design tokens (colors) are defined in `@theme` in `resources/css/app.css`. Add new colors there and don't use arbitrary hex values.
- Static assets exported from Figma are in `public/images/{catalog,admin}/`.
