# Crafts by Onele — Laravel Website

Luxury handmade candles & gifting website for **Crafts by Onele** (Gauteng,
South Africa), built as a full Laravel application: server-rendered Blade
pages, named routes, a controller, and a PHP product catalogue. Enquiries
still go out via WhatsApp / email from the browser forms, exactly as before.

## Quick start

Requirements: PHP 8.5+ (with Composer), and a working PHP setup in PATH.

```bash
composer install
touch database/database.sqlite   # only needed the first time
php artisan migrate --no-interaction
PHP_CLI_SERVER_WORKERS=8 php artisan serve   # http://127.0.0.1:8000 (fast, parallel asset loading)
```

> Plain `php artisan serve` also works, but the built-in server then handles
> requests one-by-one, which feels slow with many images. The
> `PHP_CLI_SERVER_WORKERS` flag (Linux/macOS) parallelises it.

> The SQLite database is only used for Laravel's built-in session/cache
> tables — the shop catalogue itself lives in PHP (see below), so no
> database seeding is needed.
>
> If the site returns a 500 about a missing database file, run the
> `touch` + `migrate` steps above.

## Pages & routes

| URL             | Route name  | View                          | Controller action      |
| --------------- | ----------- | ----------------------------- | ---------------------- |
| `/`             | `home`      | `resources/views/home.blade.php` | `SiteController@home` |
| `/collection`   | `collection`| `resources/views/collection.blade.php` | `SiteController@collection` |
| `/about`        | `about`     | `resources/views/about.blade.php` | `SiteController@about` |
| `/custom-orders`| `custom`    | `resources/views/custom-orders.blade.php` | `SiteController@customOrders` |
| `/contact`      | `contact`   | `resources/views/contact.blade.php` | `SiteController@contact` |

Routes are defined in `routes/web.php`; the shared header, footer, product
modal and WhatsApp float live in `resources/views/layouts/app.blade.php`.
Product cards are rendered by `resources/views/partials/product-card.blade.php`.

## Editing the site

| What | Where |
| --- | --- |
| Products (name, price, images, sizes, fragrances, colours, availability) & categories | `app/Support/ProductCatalog.php` — single source of truth, used by the Blade views and passed to the frontend script for the modal/filters |
| Page content | `resources/views/*.blade.php` (layout-wide header/footer/modal in `layouts/app.blade.php`) |
| Business details (WhatsApp number, email, Instagram) | `CONFIG` object in `public/js/script.js` |
| Styling | `public/css/style.css` |
| Images | `public/images/` (optimized WebP; hero also has `custom_hero.webp` + cropped `custom_hero-mobile.webp` — regenerate both if `custom_hero.png` changes) |

> ⚠️ **Before going live:** replace the placeholder WhatsApp number
> (`27XXXXXXXXX` in `script.js` CONFIG) with the real business number
> (digits only, e.g. `27721234567`), and confirm the email address.
> Product prices are placeholders ("Price on enquiry").

CSS/JS are plain files under `public/` served directly by Laravel — there is
no build step (no Vite/npm needed to view or deploy the site). Fonts
(Cormorant Garamond & Jost, latin subsets) are self-hosted in `public/fonts/`
with `font-display: swap` — no external font requests.

## Tests

```bash
php artisan test            # page smoke tests (tests/Feature/SitePagesTest.php)
vendor/bin/pint --dirty     # formatting
```

## Deployment notes

- Point the web server document root at the **`public/`** directory
  (standard Laravel deployment). Never expose the project root.
- Run `composer install --no-dev --optimize-autoloader` on the server,
  copy `.env` with production values (run `php artisan key:generate`),
  create `database/database.sqlite` and run `php artisan migrate`.
- `storage/` and `bootstrap/cache/` must be writable by the web server.
