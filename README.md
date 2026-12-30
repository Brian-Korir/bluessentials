# Blue Essentials Ltd — Ecommerce MVP

A complete, self-contained ecommerce starter for **Blue Essentials Ltd**, a
Kenya-based importer and supplier of fasteners, fixings, fittings and hardware
accessories. The catalogue covers six departments — Screws, MDF Fittings,
Door Accessories, Tapes, Bathroom Accessories and Chrome Pipes & Brackets.
Prices are in **KES (KSh)** and checkout supports **Cash on Delivery** and
**Bank Transfer** (no live payment gateway, no transactional email).

> **Brand content vs. placeholders.** Brand name, contact details, address,
> hours, category hierarchy, product names/SKUs and page copy are based on
> <https://blueessentials.co.ke/>. **Prices are demo placeholders** (the
> reference site says "Contact us for latest price"), **bank-transfer details
> are placeholders**, the **WhatsApp number is assumed** to be the Sales line,
> and product images are custom SVG illustrations rather than real photos. See
> [Placeholders to replace](#placeholders-to-replace) before going live.

Built with plain **PHP 7.4+** and **MySQL/MariaDB** — no Composer, no npm, no
build step. It runs on XAMPP out of the box.

---

## Quick start

1. **Start MySQL** (XAMPP Control Panel → MySQL → Start).
2. **Install the database** (drops and recreates the store tables, then loads
   the catalogue, settings and admin user):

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

   Alternatively, with Apache running, open <http://localhost/bluessentials/> —
   the root `index.php` redirects to `/public/`. The cleanest Apache setup is to
   point the virtual host's document root at the `public/` folder (`.htaccess`
   there routes everything through `public/index.php`).

4. **Admin panel:** <http://127.0.0.1:8000/admin/login>

   | Field    | Value                         |
   | -------- | ----------------------------- |
   | Email    | `admin@blueessentials.co.ke`  |
   | Password | `Admin@1234`                  |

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

Product image uploads accept JPG, PNG, WebP or GIF up to **3 MB** and are stored
in `public/uploads/products/` (overridable through the `uploads` block in
`app/config.php`). Make sure that folder is writable by the web server.

Most store content is **not** in files: store name, tagline, contact details
(Sales phone, Enquiries phone, WhatsApp, email, address, hours), announcement
bar, home hero copy, currency, delivery fees, free-delivery threshold, low-stock
threshold and bank-transfer details are all edited in **Admin → Settings**.

---

## What is included

### Storefront

- **Home** — hero with floating product cards and real catalogue SKUs, trust
  strip, six department tiles with sub-category chips, a tabbed product showcase
  (**New Arrivals / Featured / Best Sellers**), a trade/bulk-supply banner, a
  "how it works" steps section and a trade-desk call to action.
- **Shop** (`/shop`) — search by name/SKU, **hierarchical category filter**
  (departments and their child categories, with parent groups expanded when a
  child is active), in-stock filter, and sorting (newest, price, name,
  **best selling**); filters live in a slide-in drawer on mobile.
- **Product pages** (`/product/{slug}`) — gallery image, price and compare-at
  price, savings badge, stock status, **Available / Units sold** counts,
  quantity stepper, Overview / Specifications / Delivery & payment tabs, related
  products, add to cart and buy now.
- **Cart** — session-backed; quantities capped at available stock, live prices,
  free-delivery progress bar, update / remove / clear.
- **Checkout** — contact + delivery details with server-side validation,
  Cash on Delivery or Bank Transfer, order summary. Stock is re-checked and
  decremented inside a database transaction with row locks, and each product's
  **units sold** counter is incremented.
- **Order confirmation** (`/order/{order-number}`) — delivery details and, for
  bank transfers, the bank details plus the order number as the payment
  reference. The page is only visible to the session that placed the order.
- **About**, **Contact**, **FAQ**, **Delivery & Returns** and **Privacy** pages,
  fully responsive down to 360 px.
- **Contact form** (`POST /contact`) — name, email, phone, subject and message
  with server-side validation, a honeypot field and a success flash. Submissions
  are stored in `contact_messages` and appear in the admin inbox; no email is
  sent.
- **Footer** — parent department links, information links, both phone lines
  (Sales / Enquiries), email, address, hours and WhatsApp.

### Admin

- **Dashboard** — paid revenue, order counts, low-stock alerts, recent orders,
  top sellers, recent contact messages with unread count, and a store-readiness
  checklist.
- **Messages** (`/admin/messages`) — contact-form inbox with unread badge in the
  sidebar; unread first, open a message to auto-mark it read, toggle read/unread,
  and delete.
- **Products** — search, filter by category/status, paginate, create, edit,
  delete. Fields include category, SKU, price/compare-at price, stock, **units
  sold**, unit, featured flag and description/specs. Image upload (with
  client-side preview) or image path/URL; replacing an uploaded image removes
  the old file.
- **Categories** — two-level hierarchy: create/edit/delete departments and child
  categories. A parent must be a top-level department, a category with children
  cannot be moved under another category, and a category that still has products
  or children cannot be deleted. Product forms show a flat, indented department
  list.
- **Orders** — search and filter by status; update order status
  (`pending, confirmed, processing, shipped, delivered, cancelled`), payment
  status (`unpaid, paid, refunded`) and a private internal note.
- **Settings** — store details, Sales and Enquiries phones, WhatsApp, email,
  address, hours, hero copy, announcement, currency, delivery fees,
  free-delivery threshold, low-stock threshold and bank-transfer details.
- **My account** — change the admin password.

### Security & robustness

- PDO prepared statements everywhere (no string-concatenated user input).
- CSRF token required on every `POST` form.
- Passwords stored with `password_hash()` (bcrypt); admin login is throttled
  after 5 failed attempts for 5 minutes.
- Session cookie hardening (`HttpOnly`, `SameSite=Lax`), session ID regenerated on
  sign-in.
- All output escaped; product/category slugs are unique and generated safely.
- Contact form submissions are validated, length-limited, honeypot-protected and
  stored read-only in the admin inbox.
- Uploads validated by real MIME type (`finfo`), size-limited and renamed; the
  uploads folder has an `.htaccess` that blocks script execution under Apache.
- Checkout re-validates stock and totals server-side under `FOR UPDATE` locks.
- Stock is **not** automatically restored if an order is cancelled — adjust the
  product's stock in **Admin → Products** if needed.
- No transactional email is sent from the site. Order confirmation is shown
  on-screen; the store's phone/WhatsApp/email are displayed for follow-up.
- No live payment gateway is integrated. Bank transfers and cash on delivery are
  tracked with the payment status field.
- No Visa / card / PayPal promises are made anywhere in the UI.

### Intentionally not included (possible next steps)

Newsletter signup, wishlist, product compare, quick view, customer reviews and a
brands carousel are not part of this MVP. The reference site's catalogue,
hierarchy, contact routes and key merchandising blocks are covered; these
extras can be layered on later.

---

## Routes

| Area       | Route                                | Purpose                          |
| ---------- | ------------------------------------ | -------------------------------- |
| Storefront | `GET /`                              | Home (tabs: New Arrivals, Featured, Best Sellers) |
|            | `GET /shop`                          | Catalogue + filters (`category`, `q`, `in_stock`, `sort`) |
|            | `GET /product/{slug}`                | Product details                  |
|            | `GET /about`                         | Brand story, mission, vision, values |
|            | `GET /contact`, `POST /contact`      | Contact page + form submission   |
|            | `GET /faq`                           | Frequently asked questions       |
|            | `GET /delivery-returns`              | Delivery & returns information   |
|            | `GET /privacy`                       | Privacy overview                 |
| Cart       | `GET /cart`                          | Cart                             |
|            | `POST /cart/add`, `/cart/update`, `/cart/remove`, `/cart/clear` | Cart actions |
| Checkout   | `GET /checkout`, `POST /checkout`    | Checkout                         |
|            | `GET /order/{order}`                 | Order confirmation (session-only) |
| Admin      | `GET /admin/login`, `POST /admin/login`, `POST /admin/logout` | Admin auth |
|            | `GET /admin`                         | Dashboard                        |
|            | `GET /admin/products` (+ `/new`, `/{id}/edit`) and POST actions | Products |
|            | `GET /admin/categories` (+ `/{id}/edit`) and POST actions | Categories (two-level) |
|            | `GET /admin/orders`, `/admin/orders/{id}` | Orders                     |
|            | `GET /admin/messages`, `/admin/messages/{id}`; POST `/{id}/read`, `/{id}/delete` | Contact-form inbox |
|            | `GET /admin/settings`                | Store settings                   |
|            | `GET /admin/account`                 | Profile & password               |

`GET` routes under `/admin` (except the login page) require a signed-in admin.

---

## Catalogue seed

- **6 departments** with **16 child categories**:
  - Screws → MDF Screws, Gypsum Screws
  - MDF Fittings → Drawer Rails, Brackets, Cabinet Hinges, Cabinet Handles
  - Door Accessories → Door Hinges, Door Locks
  - Tapes → Corner Tapes, Fiber Tapes
  - Bathroom Accessories → Soap Holder, Tissue Paper Holder, Towel Bar, Corner Basket, Towel Ring, Glass Shelf
  - Chrome Pipes & Brackets (no children in the seed)
- **26 products** (SKU prefixes `BE-SC-`, `BE-MF-`, `BE-DA-`, `BE-TP-`,
  `BE-BA-`, `BE-CP-`) with descriptions, specifications, stock, demo prices,
  compare-at prices, units sold and SVG illustrations. The 6-piece Bathroom
  Accessories Set sits directly in the Bathroom Accessories department; Chrome
  Pipe 1m and Chrome Pipe Bracket 22mm sit directly in Chrome Pipes & Brackets.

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
│       └── Admin/            # Auth, Dashboard, Product, Category, Order, Message, Setting, Account
├── views/
│   ├── layouts/              # main (storefront), admin, auth
│   ├── partials/             # header, footer, product card
│   ├── storefront/           # home, shop, product, cart, checkout, order-success, about, contact, faq, delivery-returns, privacy
│   ├── admin/                # dashboard, products, categories, orders, messages, settings, account, auth
│   └── errors/error.php
├── database/
│   ├── schema.sql            # categories, products, orders, order_items, admin_users, settings, contact_messages
│   ├── seed.sql              # Blue Essentials catalogue, settings and admin user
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

| What | Where | Current value |
| ---- | ----- | ------------- |
| Product prices / compare-at prices | Admin → Products (or `database/seed.sql`) | **Demo prices in KSh** — the reference site shows no prices and says "Contact us for latest price" |
| Bank transfer details | Admin → Settings | Equity Bank, account name `Blue Essentials Ltd`, account number `0000 0000 0000 00`, Industrial Area Branch — **placeholder**; reference site publishes no bank details |
| WhatsApp number | Admin → Settings (`store_whatsapp`) | `254712833578` — **assumed** to be the Sales line (`+254 712 833 578`) |
| Delivery fee / free-delivery threshold | Admin → Settings | KSh 500 flat; free from KSh 15,000 (demo rules) |
| Product images | Admin → Products / `public/assets/img/products/` | Custom SVG illustrations, not real product photography |
| FAQ / Delivery & Returns / Privacy copy | `views/storefront/faq.php`, `delivery-returns.php`, `privacy.php` | Draft copy written for this MVP — review with the business before launch |
| About page copy | `views/storefront/about.php` | Based on the reference About page; review before launch |
| `contact_messages` | Admin → Messages | Demo submissions appear here after testing; clear test rows before launch |
| Admin login | Admin → My account | `admin@blueessentials.co.ke` / `Admin@1234` |
| Announcement bar / hero copy / store hours | Admin → Settings | Editable from the admin panel |

Real brand data already seeded: brand **Blue Essentials Ltd**, tagline
"Construction Journey Re-imagined.", email `info@blueessentials.co.ke`, Sales
`+254 712 833 578`, Enquiries `+254 741 444 333`, address
`Crystal Complex, Karuguru Road, Off Eastern Bypass, Nairobi, Kenya`, hours
`Mon – Fri · 8:00 AM – 5:00 PM · Sat · 8:00 AM – 2:00 PM`.

Storefront copy in the views is intentionally easy to find and edit; the items
above are the ones that differ from the live reference and should be confirmed
first.

---

## Production checklist

- [ ] Set `APP_DEBUG=0` and confirm errors are logged, not displayed.
- [ ] Create a dedicated MySQL user with rights only on the store database; set
      `DB_*` environment variables accordingly.
- [ ] Serve the site over HTTPS and point the web root at `public/` only.
- [ ] Change the admin password and use a real admin email address; delete or
      protect `database/install.php` on the server.
- [ ] Replace all placeholder content listed above (prices, bank details,
      WhatsApp confirmation, page policies, product photos).
- [ ] Make sure `public/uploads/products/` is writable and that uploads are
      included in backups.
- [ ] Configure regular database backups.
- [ ] Review PHP limits for uploads (`upload_max_filesize`, `post_max_size`) to
      allow 3 MB images.
- [ ] Keep `display_errors` off and `log_errors` on in `php.ini`.
- [ ] Confirm the contact-form inbox is monitored; there is no email notification.

---

## Browser & accessibility notes

- Layouts are verified at desktop (1440 px) and mobile (360–390 px) widths.
- Interactions such as drawers, category mega menu, tabs, quantity steppers,
  password toggles and image previews are progressive enhancements in
  `public/assets/js/app.js`; core browsing, search, cart, checkout and the
  contact form work as normal forms.
- Drawers close with `Escape`, restore focus to their trigger, and lock page
  scroll while open. `prefers-reduced-motion` is respected.
- Product tabs and the home showcase tabs support arrow keys, `Home` and `End`.

## Post-action feedback

Feedback is matched to the weight of the action so small steps never feel like
launch events and important milestones are not easy to miss:

- **Lightweight inline cues** for small steps — cart quantity updates, the admin
  sign-in greeting and contact-message read/unread toggles. They appear next to
  the work, use `role="status"`, and fade out automatically.
- **Action-toasts** for reversible tasks — add to cart (**View cart**), cart
  item removal and cart clearing (**Undo**), and product/category/settings saves
  (**View in store**). Action-toasts stay visible longer, pause while hovered or
  focused, and expose one clear next step. Errors stay inline on admin forms.
- **Full confirmation states** for high-stakes milestones — completing checkout
  (`/order/{number}`), sending a contact enquiry, updating an order's
  status/payment, and changing the admin password. Destructive actions still ask
  for confirmation before running and report completion with a toast.
