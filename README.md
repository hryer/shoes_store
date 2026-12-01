# shoes_store
my final project when I was study PHP Native at Babastudio @2016. 
Feel free to edit or use it for commercial or non profit project. You have my permission.
For fast explanation kuy shoes store is ecommerce using PHP Native also implementation of OOP, AJAX, Session and manymore.

## Features
- CRUD Role : -- User : Can buy products and access to buy and see all products
        -- Admin : Can CRUD Products and CRUD User
        -- Super Admin : same like admin but can CRUD Admin
- CRUD Catagories Products
- CRUD Users
- CRUD Admin
- CRUD Products

## For access pages cms amdin you can type
`yourbaseurl.com/admin`

and login with the demo admin account `demo` / `demo1234` (see below)

## TechStack
- Bootstraps 3
- PHP Native (originally PHP 5, now runs on PHP 8.3)
- Jquery
- CSS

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
