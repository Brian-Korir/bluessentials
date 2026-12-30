# BluEssentials Hardware — Ecommerce MVP

A complete, self-contained ecommerce starter for a Kenya-based hardware importer:
door hardware, plumbing fittings, fasteners, tiling supplies and site essentials.
Prices are in **KES (KSh)** and the checkout supports **Cash on Delivery** and
**Bank Transfer** (no live payment gateway, no transactional email).

> **Placeholder brand.** "BluEssentials Hardware", its copy, contact details, bank
> details and 17 demo products are placeholders. See
> [Placeholders to replace](#placeholders-to-replace) before going live.

Built with plain **PHP 7.4+** and **MySQL/MariaDB** — no Composer, no npm, no build
step. It runs on XAMPP out of the box.

---

## Quick start

1. **Start MySQL** (XAMPP Control Panel → MySQL → Start).
2. **Install the database** (drops and recreates the store tables, then loads the
   demo catalogue, settings and admin user):

   ```powershell
   C:\xampp74\php\php.exe database\install.php
   ```

   The installer is CLI-only, honours the `DB_*` settings from `app/config.php`
   (and environment overrides), and creates the database if it does not exist.

3. **Start the site** with PHP's built-in server:

   ```powershell
   C:\xampp74\php\php.exe -S 127.0.0.1:8000 -t public public\router.php
   ```

   Then open <http://127.0.0.1:8000/>.

   Alternatively, with Apache running, open <http://localhost/bluessentials/> — the
   root `index.php` redirects to `/public/`. The cleanest Apache setup is to point
   the virtual host's document root at the `public/` folder (`.htaccess` there
   routes everything through `public/index.php`).

4. **Admin panel:** <http://127.0.0.1:8000/admin/login>

   | Field    | Value                      |
   | -------- | -------------------------- |
   | Email    | `admin@bluessentials.test` |
   | Password | `Admin@1234`               |

   Change the password after the first sign-in (**My account → Change password**).

> `database/install.php` deletes existing store tables. Never run it on a live store.

---

## Configuration

Settings live in `app/config.php`. Every value can be overridden with environment
variables so you do not need to edit files on live hosting:

| Variable        | Default                  | Notes                                             |
| --------------- | ------------------------ | ------------------------------------------------- |
| `DB_HOST`       | `127.0.0.1`              | MySQL / MariaDB host                              |
| `DB_PORT`       | `3306`                   | Database port                                     |
| `DB_NAME`       | `bluessentials`          | Letters, digits and underscores only              |
| `DB_USER`       | `root`                   | Database user                                     |
| `DB_PASS`       | *(empty)*                | Database password                                 |
| `APP_DEBUG`     | on (`1`)                 | **Set `APP_DEBUG=0` in production**               |
| `APP_TIMEZONE`  | `Africa/Nairobi`         | Used for order dates and times                    |

Product image uploads accept JPG, PNG, WebP or GIF up to **3 MB** and are stored in
`public/uploads/products/` (overridable through the `uploads` block in
`app/config.php`). Make sure that folder is writable by the web server.

Most store content is **not** in files: store name, tagline, contact details,
announcement bar, home hero copy, currency, delivery fees, free-delivery
threshold, low-stock threshold and bank-transfer details are all edited in
**Admin → Settings**.

---

## What is included

### Storefront

- **Home** — hero with floating highlights, trust strip, category tiles, featured
  products, a trade/bulk-supply banner, a "how it works" steps section and a
  trade-desk call to action.
- **Shop** (`/shop`) — search by name/SKU, category filter, in-stock filter, and
  sorting; filters live in a slide-in drawer on mobile.
- **Product pages** (`/product/{slug}`) — gallery image, price and compare-at
  price, savings badge, stock status, quantity stepper, Overview / Specifications /
  Delivery & payment tabs, related products, add to cart and buy now.
- **Cart** — session-backed; quantities capped at available stock, live prices,
  free-delivery progress bar, update / remove / clear.
- **Checkout** — contact + delivery details with server-side validation,
  Cash on Delivery or Bank Transfer, order summary. Stock is re-checked and
  decremented inside a database transaction with row locks.
- **Order confirmation** (`/order/{order-number}`) — delivery details and, for bank
  transfers, the bank details plus the order number as the payment reference. The
  page is only visible to the session that placed the order.
- **About** and **Contact** pages, fully responsive down to 360 px.

### Admin

- **Dashboard** — paid revenue, order counts, low-stock alerts, recent orders, top
  sellers and a store-readiness checklist.
- **Products** — search, filter by category/status, paginate, create, edit, delete.
  Image upload (with client-side preview) or image path/URL; replacing an uploaded
  image removes the old file.
- **Categories** — create, edit, delete. A category that still has products cannot
  be deleted.
- **Orders** — search and filter by status; update order status
  (`pending, confirmed, processing, shipped, delivered, cancelled`), payment status
  (`unpaid, paid, refunded`) and a private internal note.
- **Settings** — store details, hero copy, announcement, currency, delivery fees,
  free-delivery threshold, low-stock threshold and bank-transfer details.
- **My account** — change the admin password.

### Security & robustness

- PDO prepared statements everywhere (no string-concatenated user input).
- CSRF token required on every `POST` form.
- Passwords stored with `password_hash()` (bcrypt); admin login is throttled after
  5 failed attempts for 5 minutes.
- Session cookie hardening (`HttpOnly`, `SameSite=Lax`), session ID regenerated on
  sign-in.
- All output escaped; product/category slugs are unique and generated safely.
- Uploads validated by real MIME type (`finfo`), size-limited and renamed; the
  uploads folder has an `.htaccess` that blocks script execution under Apache.
- Checkout re-validates stock and totals server-side under `FOR UPDATE` locks.
- Stock is **not** automatically restored if an order is cancelled — adjust the
  product's stock in **Admin → Products** if needed.
- No transactional email is sent from the site. Order confirmation is shown
  on-screen; the store's phone/WhatsApp/email are displayed for follow-up.
- No live payment gateway is integrated. Bank transfers and cash on delivery are
  tracked with the payment status field.

---

## Routes

| Area       | Route                                | Purpose                          |
| ---------- | ------------------------------------ | -------------------------------- |
| Storefront | `GET /`                              | Home                             |
|            | `GET /shop`                          | Catalogue + filters (`category`, `q`, `in_stock`, `sort`) |
|            | `GET /product/{slug}`                | Product details                  |
|            | `GET /about`, `GET /contact`         | Content pages                    |
| Cart       | `GET /cart`                          | Cart                             |
|            | `POST /cart/add`, `/cart/update`, `/cart/remove`, `/cart/clear` | Cart actions |
| Checkout   | `GET /checkout`, `POST /checkout`    | Checkout                         |
|            | `GET /order/{order}`                 | Order confirmation (session-only) |
| Admin      | `GET /admin/login`, `POST /admin/login`, `POST /admin/logout` | Admin auth |
|            | `GET /admin`                         | Dashboard                        |
|            | `GET /admin/products` (+ `/new`, `/{id}/edit`) and POST actions | Products |
|            | `GET /admin/categories` (+ `/{id}/edit`) and POST actions | Categories |
|            | `GET /admin/orders`, `/admin/orders/{id}` | Orders                     |
|            | `GET /admin/settings`                | Store settings                   |
|            | `GET /admin/account`                 | Profile & password               |

`GET` routes under `/admin` (except the login page) require a signed-in admin.

---

## Project structure

```text
bluessentials/
├── app/
│   ├── config.php            # DB, debug, timezone and upload configuration
│   ├── bootstrap.php         # Error handling, session, timezone, autoloading
│   ├── Router.php            # Tiny regex router
│   ├── routes.php            # Route table
│   ├── helpers.php           # Escaping, URLs, money, icons, flash, CSRF, settings
│   ├── Database.php          # PDO connection + settings loader
│   ├── Auth.php              # Admin authentication
│   ├── Cart.php              # Session cart + totals + delivery rules
│   └── Controllers/
│       ├── StorefrontController.php, CartController.php, CheckoutController.php
│       └── Admin/            # Auth, Dashboard, Product, Category, Order, Setting, Account
├── views/
│   ├── layouts/              # main (storefront), admin, auth
│   ├── partials/             # header, footer, product card
│   ├── storefront/           # home, shop, product, cart, checkout, order-success, about, contact
│   ├── admin/                # dashboard, products, categories, orders, settings, account, login
│   └── errors/error.php
├── database/
│   ├── schema.sql            # Tables: categories, products, orders, order_items, admin_users, settings
│   ├── seed.sql              # Demo catalogue, settings and admin user
│   └── install.php           # CLI installer (drops + recreates + seeds)
├── public/                   # Web root
│   ├── index.php             # Front controller
│   ├── router.php            # Router for PHP's built-in server
│   ├── .htaccess             # Apache rewrite rules
│   ├── assets/css/app.css    # Single stylesheet (design system + responsive rules)
│   ├── assets/js/app.js      # Vanilla JS interactions
│   ├── assets/img/           # Logo, favicon, SVG product illustrations
│   └── uploads/              # Admin-uploaded product images (+ .htaccess hardening)
├── index.php                 # Redirects /bluessentials/ → /bluessentials/public/
└── README.md
```

---

## Placeholders to replace

| What | Where | Current placeholder |
| ---- | ----- | ------------------- |
| Brand name, tagline, announcement, hero copy | Admin → Settings | "BluEssentials Hardware", demo copy |
| Phone / WhatsApp / email / address / hours | Admin → Settings | `+254 700 000 000`, `254700000000`, `sales@bluessentials.co.ke`, Enterprise Road, Industrial Area, Nairobi |
| Bank transfer details | Admin → Settings | Equity Bank, account name "BluEssentials Hardware Ltd", account number `0000 0000 0000 00` |
| Delivery fee / free-delivery threshold | Admin → Settings | KSh 500 flat; free from KSh 15,000 |
| Catalogue | Admin → Products | 17 demo products with SVG illustrations |
| Categories | Admin → Categories | 5 demo categories |
| Admin login | Admin → My account | `admin@bluessentials.test` / `Admin@1234` |
| About / Contact page copy | `views/storefront/about.php`, `views/storefront/contact.php` | Demo copy |

Storefront copy in the views is intentionally easy to find and edit; the values
above are the ones that differ per business and should be replaced first.

---

## Production checklist

- [ ] Set `APP_DEBUG=0` and confirm errors are logged, not displayed.
- [ ] Create a dedicated MySQL user with rights only on the store database; set
      `DB_*` environment variables accordingly.
- [ ] Serve the site over HTTPS and point the web root at `public/` only.
- [ ] Change the admin password and use a real admin email address; delete or
      protect `database/install.php` on the server.
- [ ] Replace all placeholder content listed above.
- [ ] Make sure `public/uploads/products/` is writable and that uploads are
      included in backups.
- [ ] Configure regular database backups.
- [ ] Review PHP limits for uploads (`upload_max_filesize`, `post_max_size`) to
      allow 3 MB images.
- [ ] Keep `display_errors` off and `log_errors` on in `php.ini`.
- [ ] Add real shipping / delivery terms, returns policy and privacy pages as
      needed for your business.

---

## Browser & accessibility notes

- Layouts are verified at desktop (1440 px) and mobile (360–390 px) widths.
- Interactions such as drawers, tabs, quantity steppers, password toggles and
  image previews are progressive enhancements in `public/assets/js/app.js`; core
  browsing, cart and checkout work as normal forms.
- Drawers close with `Escape`, restore focus to their trigger, and lock page
  scroll while open. `prefers-reduced-motion` is respected.
- Product tabs support arrow keys, `Home` and `End`.
