# shoes_store
my final project when I was study PHP Native at Babastudio @2016. 
Feel free to edit or use it for commercial or non profit project. You have my permission.
For fast explanation kuy shoes store is ecommerce using PHP Native also implementation of OOP, AJAX, Session and manymore.

## Features
- Storefront: home with new arrivals and best sellers, shop with brand filters and search,
  product pages with a photo gallery, AJAX cart, checkout by bank transfer
- Customers: register, sign in from the header (or the checkout sign-in card), edit profile
- Admin panel (`/admin/`): products (add, edit, delete, photo upload), brands (add, edit,
  delete), orders with line items, customers, admins and admin groups

## For access pages cms amdin you can type
`yourbaseurl.com/admin`

and login with the demo admin account `demo` / `demo1234` (see below)

## TechStack
- PHP Native (originally PHP 5, now runs on PHP 8.3) with MySQL 8
- Plain CSS with design tokens (`assets/css/app.css`, `assets/css/admin.css`), self-hosted
  Archivo variable font, inline SVG icons
- Small vanilla JavaScript files (`assets/js/app.js`, `assets/js/admin.js`), no build step

## MAKE IT SIMPLE MAKE IT FASTER :)

## Run with Docker / Demo

The app runs as a single container (PHP 8.3 + Apache) listening on port **8080**.
All configuration comes from environment variables:

| Variable | Meaning |
| --- | --- |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | MySQL 8 connection |
| `BASE_PATH` | public path prefix without trailing slash, e.g. `/demo/shoes_store` (empty when served at `/`) |
| `APP_URL` | full public URL (informational, all links are path-relative) |

```sh
docker build -t shoes-store .
docker run --rm -p 8080:8080 \
  -e DB_HOST=mysql -e DB_PORT=3306 -e DB_NAME=shoes_store \
  -e DB_USER=shoes_store -e DB_PASSWORD=secret -e BASE_PATH= \
  --read-only --tmpfs /tmp shoes-store
```

- On start the entrypoint imports `database/fr_shoesstoredb.sql` when the database has no tables.
- `demo-reset` (inside the container) drops all tables, re-imports the seed and restores the product images.
- Product images (including admin uploads) are served from `/tmp/product_display`, so `/tmp` must be writable (tmpfs).
- `GET /healthz` returns `ok` without touching the database.

Demo accounts (also shown on the login forms):

| Role | Login page | Username | Password |
| --- | --- | --- | --- |
| Customer | sidebar on every store page | `demo` | `demo1234` |
| Admin | `/admin/` | `demo` | `demo1234` |

The GitHub Actions workflow publishes `ghcr.io/hryer/shoes-store-web:<sha>` and `:main` on every push to `master`.

## End-to-end tests (Playwright)

`tests/e2e/` holds a Playwright suite and the screenshot walker. The tests create
accounts, orders and products, so run them against a throwaway container with fresh
seed data, never against the live demo.

```sh
# 1. a throwaway MySQL + the app image
docker network create shoes-e2e
docker run -d --name shoes-e2e-db --network shoes-e2e -e MYSQL_ROOT_PASSWORD=root \
  -e MYSQL_DATABASE=shoes_store -e MYSQL_USER=shoes_store -e MYSQL_PASSWORD=secret mysql:8.4
docker build -t shoes-store .
docker run -d --name shoes-e2e-web --network shoes-e2e -p 127.0.0.1:8080:8080 \
  -e DB_HOST=shoes-e2e-db -e DB_NAME=shoes_store -e DB_USER=shoes_store -e DB_PASSWORD=secret \
  --read-only --tmpfs /tmp shoes-store

# 2. the suite (Chromium headless, one worker)
cd tests/e2e
npm ci && npx playwright install chromium
BASE_URL=http://127.0.0.1:8080/ npx playwright test

# optional: full-page screenshots of every page (desktop + mobile)
BASE_URL=http://127.0.0.1:8080/ OUT_DIR=./screenshots node screenshots.mjs
```

To test the production setup, where the edge strips `/demo/shoes_store` before the request
reaches the container, start the container with `-e BASE_PATH=/demo/shoes_store` and run the
suite through the bundled proxy:

```sh
TARGET=http://127.0.0.1:8080 PREFIX=/demo/shoes_store PORT=8081 node prefix-proxy.mjs &
BASE_URL=http://127.0.0.1:8081/demo/shoes_store/ npx playwright test
```

The suite covers every page (status, console errors, failed requests, broken images), sign in
and out for customers and admins, admin page protection, browse/search/cart/register/profile/
checkout, admin product and brand CRUD including photo upload, and a no-horizontal-scroll pass
at 360 px and 390 px. CI runs it on every pull request (`.github/workflows/e2e.yml`).
