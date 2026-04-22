# AGENT.md — Mini E-Commerce Platform

> This file describes the architecture, conventions, and rules of this project.
> AI coding agents (Claude, Cursor, Copilot, etc.) should read this before generating any code.

---

## Project Overview

**Name:** Mini E-Commerce Platform (ShopWave)
**Stack:** Laravel 12.x, Livewire 3, Tailwind CSS 4.x, Alpine.js 3.x, MySQL
**Architecture:** Domain-Driven Design (DDD)
**PHP Version:** 8.2+
**Testing:** PHPUnit

---

## Domain Map

This app has four bounded contexts:

| Domain | Responsibility | Key Models |
|---|---|---|
| **IdentityAndAccess** | Users, roles, authentication | `User` |
| **ProductCatalog** | Vendors, products, marketplace browsing | `Vendor`, `Product` |
| **Cart** | Shopping cart with stock validation | `Cart`, `CartItem` |
| **OrderManagement** | Checkout, orders, status tracking | `Order`, `OrderItem` |

### Key Relationships

```
User ──has one──▶ Vendor (if role = vendor or buyer_vendor)
Vendor ──has many──▶ Product
User ──has one──▶ Cart
Cart ──has many──▶ CartItem ──belongs to──▶ Product
Order ──belongs to──▶ User (buyer)
Order ──has many──▶ OrderItem ──belongs to──▶ Product
OrderItem ──belongs to──▶ Vendor (denormalised for vendor order views)
```

---

## Directory Structure

```
app/
├── Domain/
│   ├── IdentityAndAccess/
│   │   ├── Actions/
│   │   ├── Enums/                # UserRole (buyer, vendor, buyer_vendor, admin)
│   │   ├── Models/
│   │   └── Policies/
│   ├── ProductCatalog/
│   │   ├── Actions/              # CreateProductAction, UpdateProductAction
│   │   ├── DTOs/                 # CreateProductDTO
│   │   ├── Enums/                # ProductStatus (draft, active, archived)
│   │   ├── Models/               # Vendor, Product
│   │   ├── Policies/
│   │   └── Services/
│   ├── Cart/
│   │   ├── Actions/              # AddToCartAction, RemoveFromCartAction, UpdateCartItemAction
│   │   ├── Models/               # Cart, CartItem
│   │   └── Services/
│   └── OrderManagement/
│       ├── Actions/              # CreateOrderAction, UpdateOrderStatusAction
│       ├── DTOs/                 # CreateOrderDTO
│       ├── Enums/                # OrderStatus, PaymentMethod
│       ├── Models/               # Order, OrderItem
│       └── Services/             # CheckoutService, PaymentSimulatorService
├── Http/
│   └── Middleware/               # Authenticate
├── Livewire/
│   ├── Market/                   # ProductIndex
│   ├── Cart/                     # CartIndex
│   ├── Checkout/                 # CheckoutIndex
│   ├── Vendor/                   # ProductIndex, ProductCreate, ProductEdit, OrderIndex
│   └── Buyer/                    # OrderIndex, OrderShow
resources/
├── views/
│   ├── livewire/
│   │   ├── market/               # product-index
│   │   ├── cart/                 # cart-index
│   │   ├── checkout/             # checkout-index
│   │   ├── vendor/               # product-index, product-create, product-edit, order-index
│   │   └── buyer/                # order-index, order-show
│   ├── layouts/                  # app.blade.php
│   └── components/               # nav-bar.blade.php
database/
├── migrations/
├── seeders/                      # DatabaseSeeder
└── factories/                    # One factory per model
tests/
├── Feature/                      # CheckoutTest, RoleAccessTest, CartSecurityTest
└── Unit/                         # OrderStatusTest
```

---

## Conventions & Rules

### Naming

- **Models:** Singular PascalCase → `Product`, `CartItem`, `OrderItem`
- **Tables:** Plural snake_case → `products`, `cart_items`, `order_items`
- **Actions:** Verb + Noun + "Action" → `CreateProductAction`, `AddToCartAction`
- **DTOs:** Noun + "DTO" → `CreateProductDTO`, `CreateOrderDTO`
- **Enums:** Noun → `OrderStatus`, `UserRole`, `PaymentMethod`
- **Services:** Noun + "Service" → `CheckoutService`, `PaymentSimulatorService`
- **Livewire Components:** PascalCase in `app/Livewire/{Domain}/`

### Architecture Rules

1. **Controllers are thin.** We use Livewire components instead of controllers for all UI. Zero business logic in components beyond delegation.
2. **Actions do one thing.** `CreateOrderAction` creates an order. It does not send emails or clear carts.
3. **Services orchestrate.** `CheckoutService` calls `CreateOrderAction` + stock decrement + cart clearing inside a DB transaction.
4. **Models own relationships and scopes.** `Product::scopeActive()`, `Product::scopeForVendor($vendor)`.
5. **DTOs carry data between layers.** Never pass raw request data into an Action. Always use a DTO.
6. **Enums for finite sets.** `OrderStatus`, `UserRole`, `PaymentMethod` — never magic strings.

### Roles

We use a `role` column on the `users` table with four possible values:

| Role | Value | Can Buy | Can Sell |
|---|---|---|---|
| Buyer | `buyer` | ✅ | ❌ |
| Vendor | `vendor` | ❌ | ✅ |
| Buyer+Vendor | `buyer_vendor` | ✅ | ✅ |
| Admin | `admin` | ❌ | ❌ |

Role checks use helper methods on the User model:
- `$user->isBuyer()` → true for `buyer` and `buyer_vendor`
- `$user->isVendor()` → true for `vendor` and `buyer_vendor`
- `$user->isAdmin()` → true for `admin`

### Database

- **Primary keys:** ULIDs → `$table->ulid('id')->primary()`
- **Foreign keys:** Always constrained → `$table->foreignUlid('vendor_id')->constrained()->cascadeOnDelete()`
- **Money:** Use `decimal(10, 2)` for prices. Never `float`.
- **Soft deletes:** On `products` and `orders`. Not on `cart_items`.
- **Indexes:** On any column used in `WHERE`, `ORDER BY`, or `JOIN`.
- **Session driver:** `file` (not database)

### Business Rules

- Stock validation happens at two points: when **adding to cart** (warns) AND at **checkout** (rejects).
- Checkout uses `DB::transaction()`. Stock decrement, order creation, and cart clearing are atomic.
- Pessimistic locking (`lockForUpdate()`) is used during stock decrement to prevent race conditions when two buyers checkout the last item simultaneously.
- Payment simulation: orders over **$999 fail**. All others succeed. Handled by `PaymentSimulatorService`.
- Order status transitions: `pending → paid → shipped → delivered`. Only forward transitions allowed. Enforced via `OrderStatus::canTransitionTo()`.
- Price is **not snapshotted in the cart** — cart always reflects current product price. Price is **locked at checkout time** by copying it into `order_items.price`.
- Vendors cannot see or buy their own products in the marketplace.
- Selective checkout: buyers can choose which cart items to checkout, leaving others in the cart.

### Frontend / UI

- **Livewire 3** class-based components (not Volt single-file) for all interactive pages.
- **Tailwind CSS** only — no custom CSS files.
- **Green & White** color scheme throughout.
- Navbar component at `resources/views/components/nav-bar.blade.php` — conditionally shows links based on user role.
- Auth layout at `resources/views/components/layouts/auth/simple.blade.php` — split screen green/white design.

### Testing

- **Feature tests:** `CheckoutTest`, `RoleAccessTest`, `CartSecurityTest`
- **Unit tests:** `OrderStatusTest`
- Use `RefreshDatabase` trait on all tests.
- Use Factories — never manual `::create([...])` with raw arrays.
- Tests cover: checkout success/failure, stock decrement, payment simulation, role access, cart ownership, concurrent checkout, price locking, order status transitions, vendor product deletion edge case.

### Git

- Imperative mood, max 72 chars: `Add checkout flow with stock validation`
- One logical change per commit.

---

## Test Credentials (after seeding)

| Email | Password | Role |
|---|---|---|
| admin@test.com | password | Admin |
| buyer@test.com | password | Buyer |
| both@test.com | password | Buyer + Vendor |
| alice@test.com | password | Vendor (TechHaven) |
| bob@test.com | password | Vendor (StyleHub) |
| carol@test.com | password | Vendor (GadgetZone) |
| dave@test.com | password | Vendor (HomeNest) |

---

## Common Commands

```bash
php artisan serve                          # Start dev server
php artisan migrate:fresh --seed           # Reset DB with sample data
php artisan make:migration create_X_table  # New migration
php artisan test                           # Run all tests
php artisan test --filter=CheckoutTest     # Run specific test
php artisan optimize:clear                 # Clear all caches
```

---

## Edge Cases Identified

| Edge Case | How We Handle It |
|---|---|
| Two buyers checkout last item simultaneously | Pessimistic lock (`lockForUpdate`) inside DB transaction |
| Vendor deletes product in buyer's cart | Checkout throws exception, soft delete hides from cart |
| Cart empty at checkout | CheckoutService throws "No items selected" exception |
| Stock available at cart time but gone at checkout | Double validation — cart warns, checkout rejects with lock |
| Vendor buying own products | Filtered out of marketplace query for vendor users |
| Price changes after cart addition | Cart reflects live price, order locks price at checkout time |
| User accessing another user's cart | Cart always scoped to `Auth::id()` — no cross-user access possible |

> **Note on Controllers:** This project uses Livewire components as route handlers directly
> (e.g. `Route::get('/marketplace', ProductIndex::class)`). Traditional HTTP controllers
> are intentionally omitted — Livewire components serve the same routing purpose while
> keeping the UI and interaction logic co-located. All business logic is still delegated
> to Actions and Services, never placed in the component itself.
