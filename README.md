# Laravel E-Commerce Management System

A full-featured e-commerce web application built with **Laravel 13**, **PHP 8.3+**, **Blade**, **Tailwind CSS**, and **Alpine.js**.

> **Current Status:** All 5 UI phases (Shop, Account, Auth, and Admin) are complete using static placeholder data (`app/Support/DemoData.php`) and stub controller actions. Backend implementation (migrations, models, validation, auth, and business logic) is documented below.

---

## Table of Contents

1. [Project Structure](#project-structure)
2. [Database Tables & Schema](#database-tables--schema)
3. [Migrations Plan](#migrations-plan)
4. [Entity Relationships](#entity-relationships)
5. [Models Plan](#models-plan)
6. [Utility & Support Files](#utility--support-files)
7. [Middleware & Form Requests](#middleware--form-requests)
8. [Seeders & Storage](#seeders--storage)
9. [Backend Implementation Roadmap](#backend-implementation-roadmap)

---

## Project Structure

### Controllers (`app/Http/Controllers/`)

Every controller separates **UI** methods (`show...`, returning views) from **Logic** methods (action verbs, returning redirects):

```text
app/Http/Controllers/
├── Controller.php
├── Auth/
│   └── AuthController.php          # Login, Register, Logout, Forgot Password
├── Shop/
│   ├── ShopController.php          # Product listing, search/filter, product details
│   ├── CartController.php          # Cart CRUD, clear cart, apply coupon
│   ├── WishlistController.php      # Wishlist add/remove
│   ├── CheckoutController.php      # Checkout form, place order, confirmation
│   ├── OrderController.php         # Customer order history & tracking
│   └── ReviewController.php        # Submit product reviews & ratings
├── Account/
│   ├── AccountController.php       # Account overview, saved addresses
│   ├── ProfileController.php       # Update profile & change password
│   └── NotificationController.php  # Customer notifications
└── Admin/
    ├── DashboardController.php     # Admin stats, weekly chart, low stock
    ├── CategoryController.php      # Category CRUD
    ├── ProductController.php       # Product CRUD + image upload
    ├── CouponController.php        # Coupon & discount CRUD
    ├── OrderController.php         # Order listing, details & status updates
    ├── ReviewController.php        # Review moderation (approve / delete)
    ├── InventoryController.php     # Stock levels & adjustments
    ├── ReportController.php        # Sales reports & CSV export
    └── NotificationController.php  # Admin notifications
```

### Views (`resources/views/`)

```text
resources/views/
├── components/         # Reusable Blade components (<x-icon>, <x-stars>)
├── layouts/            # guest, app (admin), shop, account
├── partials/           # head, admin-nav, notification-list
├── auth/               # login, register, forgot-password
├── shop/               # index, show, cart, wishlist, checkout, order-success, orders, order-show, notifications
├── account/            # index, addresses, profile
└── admin/              # dashboard, categories/, products/, coupons/, orders/, reviews/, inventory/, reports/, notifications/
```

---

## Database Tables & Schema

### 1. `users` *(extends Laravel default)*
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `name` | `string` | Required |
| `email` | `string` | Unique |
| `phone` | `string` | Nullable |
| `role` | `enum('admin', 'user')` | Default `'user'` |
| `email_verified_at` | `timestamp` | Nullable |
| `password` | `string` | Hashed |
| `remember_token` | `string` | Nullable |
| `created_at` / `updated_at` | `timestamps` | |

### 2. `addresses`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `user_id` | `foreignId` | References `users.id` (cascade delete) |
| `label` | `string` | e.g. `Home`, `Office` |
| `name` | `string` | Recipient full name |
| `phone` | `string` | Contact phone |
| `address_line` | `string` | Street address |
| `city` | `string` | City |
| `postal_code` | `string` | Nullable |
| `country` | `string` | Default `'Cambodia'` |
| `is_default` | `boolean` | Default `false` |
| `created_at` / `updated_at` | `timestamps` | |

### 3. `categories`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `name` | `string` | Required |
| `slug` | `string` | Unique |
| `description` | `text` | Nullable |
| `created_at` / `updated_at` | `timestamps` | |

### 4. `products`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `category_id` | `foreignId` | References `categories.id` (nullOnDelete or cascade) |
| `name` | `string` | Required |
| `slug` | `string` | Unique |
| `description` | `text` | Nullable |
| `price` | `decimal(10, 2)` | Required |
| `stock` | `unsignedInteger` | Default `0` |
| `image` | `string` | Nullable, path in `storage/app/public/products/` |
| `status` | `enum('active', 'inactive')` | Default `'active'` |
| `created_at` / `updated_at` | `timestamps` | |

### 5. `cart_items`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `user_id` | `foreignId` | References `users.id` (cascade delete) |
| `product_id` | `foreignId` | References `products.id` (cascade delete) |
| `quantity` | `unsignedInteger` | Default `1` |
| `created_at` / `updated_at` | `timestamps` | Unique composite (`user_id`, `product_id`) |

### 6. `wishlists`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `user_id` | `foreignId` | References `users.id` (cascade delete) |
| `product_id` | `foreignId` | References `products.id` (cascade delete) |
| `created_at` / `updated_at` | `timestamps` | Unique composite (`user_id`, `product_id`) |

### 7. `coupons`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `code` | `string` | Unique, uppercase (e.g. `WELCOME10`) |
| `type` | `enum('percent', 'fixed')` | Discount calculation mode |
| `value` | `decimal(10, 2)` | Percentage or fixed dollar amount |
| `min_order_amount` | `decimal(10, 2)` | Default `0` |
| `usage_limit` | `unsignedInteger` | Nullable (unlimited if null) |
| `used_count` | `unsignedInteger` | Default `0` |
| `expires_at` | `date` | Nullable |
| `is_active` | `boolean` | Default `true` |
| `created_at` / `updated_at` | `timestamps` | |

### 8. `orders`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `order_number` | `string` | Unique (e.g. `ORD-2026-0001`) |
| `user_id` | `foreignId` | References `users.id` |
| `coupon_id` | `foreignId` | Nullable, references `coupons.id` (`nullOnDelete`) |
| `subtotal` | `decimal(10, 2)` | Sum of item totals before discount |
| `discount_amount` | `decimal(10, 2)` | Default `0` |
| `shipping_fee` | `decimal(10, 2)` | Default `0` |
| `total` | `decimal(10, 2)` | `subtotal - discount_amount + shipping_fee` |
| `status` | `enum('pending', 'processing', 'shipped', 'delivered', 'cancelled')` | Default `'pending'` |
| `payment_method` | `enum('cod', 'card', 'bank')` | Default `'cod'` |
| `payment_status` | `enum('unpaid', 'paid', 'refunded')` | Default `'unpaid'` |
| `shipping_name` | `string` | Snapshot at checkout |
| `shipping_phone` | `string` | Snapshot at checkout |
| `shipping_address` | `string` | Snapshot at checkout |
| `shipping_city` | `string` | Snapshot at checkout |
| `shipping_postal_code` | `string` | Nullable |
| `shipping_country` | `string` | Snapshot at checkout |
| `notes` | `text` | Nullable |
| `created_at` / `updated_at` | `timestamps` | |

### 9. `order_items`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `order_id` | `foreignId` | References `orders.id` (cascade delete) |
| `product_id` | `foreignId` | Nullable, references `products.id` (`nullOnDelete`) |
| `product_name` | `string` | Snapshot of product name at purchase time |
| `unit_price` | `decimal(10, 2)` | Snapshot of product price at purchase time |
| `quantity` | `unsignedInteger` | Quantity ordered |
| `line_total` | `decimal(10, 2)` | `unit_price * quantity` |
| `created_at` / `updated_at` | `timestamps` | |

### 10. `reviews`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `user_id` | `foreignId` | References `users.id` (cascade delete) |
| `product_id` | `foreignId` | References `products.id` (cascade delete) |
| `rating` | `unsignedTinyInteger` | 1 to 5 |
| `comment` | `text` | Nullable |
| `status` | `enum('pending', 'approved')` | Default `'pending'` |
| `created_at` / `updated_at` | `timestamps` | Unique composite (`user_id`, `product_id`) |

### 11. `inventory_logs`
| Column | Type | Constraints / Notes |
|---|---|---|
| `id` | `bigIncrements` | Primary key |
| `product_id` | `foreignId` | References `products.id` (cascade delete) |
| `user_id` | `foreignId` | Nullable, admin who adjusted stock |
| `change` | `integer` | Positive (restock) or negative (deduction/order) |
| `stock_after` | `unsignedInteger` | Resulting stock count |
| `reason` | `string` | e.g. `Restock`, `Order #1001`, `Damaged` |
| `created_at` / `updated_at` | `timestamps` | |

### 12. `notifications` *(Laravel built-in)*
Generated via `php artisan make:notifications-table` for database notifications (order updates for customers, new orders / low stock / pending reviews for admins).

---

## Migrations Plan

Run migrations in this order so foreign keys resolve cleanly:

| Order | Migration Name | Purpose |
|---|---|---|
| 1 | `add_role_and_phone_to_users_table` | Add `role` and `phone` columns to `users` |
| 2 | `create_addresses_table` | Saved customer shipping addresses |
| 3 | `create_categories_table` | Product categories |
| 4 | `create_products_table` | Products catalog & stock |
| 5 | `create_cart_items_table` | Persistent shopping cart items |
| 6 | `create_wishlists_table` | Customer wishlists |
| 7 | `create_coupons_table` | Discount coupons & usage limits |
| 8 | `create_orders_table` | Customer orders & shipping snapshots |
| 9 | `create_order_items_table` | Line items per order |
| 10 | `create_reviews_table` | Product reviews & ratings |
| 11 | `create_inventory_logs_table` | Stock adjustment audit trail |
| 12 | `create_notifications_table` | Laravel database notifications (`make:notifications-table`) |

---

## Entity Relationships

```text
User (1) ───────< (N) Address
User (1) ───────< (N) CartItem >─────── (1) Product
User (1) ───────< (N) Wishlist >─────── (1) Product
User (1) ───────< (N) Order
User (1) ───────< (N) Review   >─────── (1) Product
User (1) ───────< (N) Notification (polymorphic)

Category (1) ───< (N) Product
Product (1) ────< (N) InventoryLog
Product (1) ────< (N) OrderItem >────── (1) Order
Coupon (1) ─────< (N) Order (nullable)
```

---

## Models Plan

Create Eloquent models in `app/Models/` with `$fillable`, `$casts`, relationships, and query scopes:

| Model | Key Relationships | Helpful Scopes / Accessors |
|---|---|---|
| `User` | `addresses()`, `cartItems()`, `wishlists()`, `orders()`, `reviews()` | `isAdmin(): bool` |
| `Address` | `user()` | `scopeDefault()` |
| `Category` | `products()` | Route key by `slug` (optional) |
| `Product` | `category()`, `reviews()`, `approvedReviews()`, `inventoryLogs()` | `scopeActive()`, `scopeLowStock($threshold = 15)`, `averageRating()` |
| `CartItem` | `user()`, `product()` | `lineTotal()` |
| `Wishlist` | `user()`, `product()` | |
| `Coupon` | `orders()` | `isValid(float $subtotal): bool`, `calculateDiscount(float $subtotal): float` |
| `Order` | `user()`, `coupon()`, `items()` | `scopeStatus(string $status)` |
| `OrderItem` | `order()`, `product()` | |
| `Review` | `user()`, `product()` | `scopeApproved()`, `scopePending()` |
| `InventoryLog` | `product()`, `user()` | |

---

## Utility & Support Files

Recommended helper/utility classes to keep controllers thin and reusable:

| File Path | Responsibility |
|---|---|
| `app/Support/DemoData.php` | *(Current UI only)* Static placeholder data — remove once all views use Eloquent models |
| `app/Support/OrderStatus.php` *(or `app/Enums/OrderStatus.php`)* | Backed enum for `pending`, `processing`, `shipped`, `delivered`, `cancelled` with badge CSS classes and tracking step index |
| `app/Support/Role.php` *(or `app/Enums/Role.php`)* | Backed enum for `admin` and `user` |
| `app/Services/CartService.php` | Add/update/remove cart items, compute subtotal, apply/validate coupon in session, clear cart |
| `app/Services/OrderService.php` | Wrap checkout in `DB::transaction()`: create order + items, decrement product stock, write `InventoryLog`, increment coupon `used_count`, clear cart, dispatch notifications |
| `app/Services/InventoryService.php` | Adjust product stock safely inside a transaction and log changes to `inventory_logs`; notify admin if stock drops below threshold |
| `app/Services/ImageUploader.php` | Store uploaded product images to `public/products`, generate unique filenames, and delete old images on update/delete |
| `app/Services/SalesReportService.php` | Aggregate revenue, order counts, average order value, top products, category breakdown, and stream CSV export |
| `app/View/Composers/ShopHeaderComposer.php` | Share real cart count, wishlist count, and unread notification count with `layouts.shop` so badges update automatically |

---

## Middleware & Form Requests

### Middleware (`app/Http/Middleware/`)
- **`EnsureUserIsAdmin.php`** (alias `admin` in `bootstrap/app.php`): checks `auth()->check() && auth()->user()->isAdmin()`, otherwise aborts with `403` (or redirects to `login`). Protect the entire `/admin` route group with `['auth', 'admin']`.
- Use Laravel's built-in `auth` middleware for `/cart`, `/wishlist`, `/checkout`, `/orders`, `/notifications`, `/account`, and review submission.
- Use `guest` middleware for `/login`, `/register`, and `/forgot-password`.

### Form Requests (`app/Http/Requests/`)
Keep validation out of controllers by adding dedicated request classes:
- `Auth/LoginRequest.php`, `Auth/RegisterRequest.php`
- `Admin/StoreCategoryRequest.php`, `Admin/UpdateCategoryRequest.php`
- `Admin/StoreProductRequest.php`, `Admin/UpdateProductRequest.php`
- `Admin/StoreCouponRequest.php`, `Admin/UpdateCouponRequest.php`
- `Admin/UpdateOrderStatusRequest.php`, `Admin/AdjustStockRequest.php`
- `Shop/CheckoutRequest.php`, `Shop/StoreReviewRequest.php`
- `Account/StoreAddressRequest.php`, `Account/UpdateProfileRequest.php`, `Account/UpdatePasswordRequest.php`

---

## Seeders & Storage

### Seeders (`database/seeders/`)
- **`UserSeeder`**: 1 default admin (`admin@example.com`) + sample customer account.
- **`CategorySeeder`**: Initial categories (`Electronics`, `Clothing`, `Books`, `Home & Kitchen`).
- **`ProductSeeder`**: Sample products linked to categories.
- **`CouponSeeder`**: Sample coupons (`WELCOME10`, `SAVE5`).

### File Storage
Run once when implementing product image uploads:
```bash
php artisan storage:link
```
Store product images under `storage/app/public/products/` and render via `asset('storage/' . $product->image)`.

---

## Backend Implementation Roadmap

- [ ] **Phase 1 — Auth & Roles:** Add `role`/`phone` migration, `EnsureUserIsAdmin` middleware, wire `AuthController`, protect `/account` & `/admin` routes.
- [ ] **Phase 2 — Catalog:** Create `categories` & `products` migrations/models, `ImageUploader`, wire `Admin\CategoryController`, `Admin\ProductController`, and `Shop\ShopController` (search, filter, sort, pagination).
- [ ] **Phase 3 — Shopping:** Create `cart_items` & `wishlists` migrations/models, `CartService`, `ShopHeaderComposer`, wire `Shop\CartController` & `Shop\WishlistController`.
- [ ] **Phase 4 — Orders:** Create `addresses`, `orders`, `order_items` migrations/models, `OrderService`, wire `Shop\CheckoutController`, `Shop\OrderController`, `Account\AccountController`, and `Admin\OrderController`.
- [ ] **Phase 5 — Advanced:** Create `coupons`, `reviews`, `inventory_logs`, `notifications` migrations/models, `InventoryService`, `SalesReportService`, wire remaining controllers, and remove `app/Support/DemoData.php`.
