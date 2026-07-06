# E-SHOP — Multi-Feature E-Commerce Platform

## Overview

E-SHOP is a full-featured e-commerce platform built on Laravel 10 that provides a complete online shopping solution. It enables merchants to manage product catalogs, process orders with multiple payment methods, handle customer communications via WhatsApp, and maintain a content blog — all from a single administrative dashboard. The platform addresses the real-world business need for a unified, extensible e-commerce system with multi-currency support, coupon-based discounting, and real-time notifications.

## Key Features

- **Product Management** — Full CRUD with nested categories (parent-child), brands, multi-currency pricing, stock tracking, discounting, featured/trending flags, and size variants
- **Shopping Cart & Wishlist** — Persisted cart with quantity management, stock validation, and wishlist-to-cart migration
- **Order Lifecycle** — Order placement, status flow (`new` → `process` → `delivered` / `cancel`), PDF invoice generation, and order tracking by number
- **Payment Integration** — PayPal Express Checkout and Cash on Delivery (COD)
- **Coupon System** — Fixed-amount and percentage-based discount codes applied at checkout
- **Multi-Currency Support** — Currencies with a base currency flag, linked to products and shipping
- **Multi-Language Localization** — Session-based locale switching with translated content
- **Content Management (Blog)** — Posts with categories, tags, threaded comments, and search
- **WhatsApp Notifications** — Order confirmations via WhatsApp Cloud API using dynamic templates
- **Real-Time Broadcasting** — Pusher-powered notifications for admin dashboard
- **Social Authentication** — OAuth login via Google, Facebook, and GitHub (Laravel Socialite)
- **Newsletter Subscriptions** — Integration with Spatie Laravel Newsletter
- **Role-Based Access** — Admin and User roles with separate dashboards and route protection
- **Dynamic Settings** — Admin-configurable app settings stored in database with caching
- **Full-Text Search** — Laravel Scout with Algolia/Meilisearch driver support
- **File Management** — Integrated UniSharp Laravel Filemanager for media

## Architecture

### Overall Architecture Style

The project follows a **Monolithic architecture with layered separation** built on the Laravel framework. While it deploys as a single application, the codebase is organized into logical layers that enforce separation of concerns:

```mermaid
graph TD
    subgraph Presentation
        A[Blade Views]
        B[Vue.js Components]
        C[API Resources]
    end
    subgraph HTTP
        D[Controllers]
        E[Form Requests]
        F[Middleware]
    end
    subgraph Business Logic
        G[Repositories]
        H[Events / Listeners]
        I[Notifications]
    end
    subgraph Persistence
        J[Eloquent Models]
        K[(MySQL Database)]
    end
    A --> D
    B --> D
    C --> D
    D --> E
    D --> F
    D --> G
    D --> H
    H --> I
    G --> J
    J --> K
```

### Dependency Flow

Dependencies flow **inward**: Controllers depend on Repository interfaces (abstractions), which are injected via Laravel's service container. Repositories depend on Eloquent Models. Events and Listeners operate asynchronously to decouple side-effects (WhatsApp notifications, broadcasting) from the request cycle.

```mermaid
graph LR
    subgraph Request Cycle
        A[HTTP Request] --> B[Middleware Stack]
        B --> C[Controller]
        C --> D[Form Request Validation]
        C --> E[Repository Interface]
        E --> F[Repository Implementation]
        F --> G[Eloquent Model]
        G --> H[(Database)]
    end
    subgraph Async
        C --> I[Event]
        I --> J[Listener]
        J --> K[WhatsApp Notification]
        J --> L[Database Notification]
        J --> M[Pusher Broadcast]
    end
```

## Design Patterns

| Pattern | Location | Purpose |
|---------|----------|---------|
| **Repository Pattern** | `app/Repositories/*` | Abstracts data access behind interfaces, enabling testability and persistence ignorance |
| **Dependency Injection** | Controller constructors, `RepositoryServiceProvider` | Laravel's IoC container resolves repository bindings; interfaces mapped to implementations |
| **Active Record** | `app/Models/*` | Eloquent models encapsulate database access, relationships, and domain logic |
| **Observer (Event-Driven)** | `Events/OrderConfirm`, `Listeners/SendOrderConfirm` | Decouples order placement from WhatsApp notification dispatch |
| **Strategy** | `Coupon::discount()` | Coupon types (`fixed` vs `percent`) use conditional strategy to compute discount |
| **Global Scope** | `ActiveScope`, `orderBy` scopes | Applies default constraints transparently to all queries |
| **Fluent Builder** | `BaseRepository` chained API | `new()->featured()->with('cat_info')->get()` enables composable queries |
| **Template Method** | `BaseRepository::getAll()` | Defines algorithm skeleton (`filterFields → sort → paginate`) with overridable steps |
| **Trait** | `GeneralTrait`, `ApiResource` | Reuses cross-cutting concerns (API responses, pagination) without inheritance |
| **Data Transfer Object** | `app/Http/Resources/*` | `CategoryResource`, `UserResource` shape API response structures |

## Project Structure

```
ecommerce/
├── app/
│   ├── Console/                      # Artisan command registration & scheduling
│   ├── Events/                       # Domain events (OrderConfirm, OrderShipped, MessageSent)
│   ├── Exceptions/                   # Exception handler
│   ├── helpers/                      # Global helper classes (Helper, WhatsApp)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                 # Auth controllers (Login, Register, Reset, OAuth)
│   │   │   ├── AdminController.php   # Dashboard, settings, profile, storage link
│   │   │   ├── FrontendController.php # Public pages, products, blog, auth forms
│   │   │   ├── ProductController.php # Admin product CRUD
│   │   │   ├── OrderController.php   # Order management, tracking, PDF, income chart
│   │   │   ├── CartController.php    # Add-to-cart, update, delete, checkout
│   │   │   ├── PaypalController.php  # PayPal Express Checkout flow
│   │   │   ├── CategoryController.php # Categories with parent-child AJAX
│   │   │   ├── BannerController.php  # Banner CRUD
│   │   │   ├── BrandController.php   # Brand CRUD
│   │   │   ├── CouponController.php  # Coupon CRUD
│   │   │   ├── CurrencyController.php # Currency CRUD
│   │   │   ├── ShippingController.php # Shipping methods CRUD
│   │   │   ├── UsersController.php   # User management
│   │   │   ├── MessageController.php # Contact messages with real-time broadcast
│   │   │   ├── NotificationController.php # Notification read/delete
│   │   │   ├── PostController.php, PostCategoryController.php, PostTagController.php, PostCommentController.php # Blog CRUD
│   │   │   ├── ProductReviewController.php # Product reviews
│   │   │   ├── WishlistController.php # Wishlist management
│   │   │   ├── HomeController.php    # User dashboard, profile, orders, reviews, comments
│   │   │   ├── SettingsController.php # App settings management
│   │   │   └── WhatsappTemplateController.php # WhatsApp template management
│   │   ├── Middleware/               # Admin, User, Localization, CheckIfLogin, CSRF, etc.
│   │   ├── Requests/                 # Form request validation classes
│   │   └── Resources/               # API resource transformers
│   ├── Interfaces/                   # CrudInterface, GeneralInterface
│   ├── Listeners/                    # Event handlers (SendOrderConfirm)
│   ├── Models/                       # Eloquent models
│   │   └── Scopes/                   # ActiveScope global scope
│   ├── Notifications/               # StatusNotification (DB+Broadcast), WhatsAppNotify
│   ├── Providers/
│   │   ├── AppServiceProvider.php    # Pagination, view composers
│   │   ├── RepositoryServiceProvider.php # Interface→implementation bindings
│   │   ├── EventServiceProvider.php  # Event→listener mapping
│   │   └── AuthServiceProvider.php, BroadcastServiceProvider.php, RouteServiceProvider.php
│   ├── Repositories/
│   │   ├── BaseRepository/           # Abstract base with CRUD, scoping, filtering, sorting
│   │   └── Product/, Order/, Cart/, Category/, Brand/, Banner/, Coupon/,
│   │       Currency/, Country/, Shipping/, User/, Post/, PostCategory/,
│   │       PostTag/, PostComment/, ProductReview/, Auth/, Whatsapp/
│   ├── Rules/                        # Custom validation rules
│   ├── Traits/                       # GeneralTrait, ApiResource
│   ├── View/Components/              # Blade components
│   └── User.php                      # Authenticatable user model
├── config/                           # All application configuration
├── database/
│   ├── migrations/                   # 21 migration files
│   └── seeders/                      # Database seeders
├── public/                           # Public assets, index.php
├── resources/
│   ├── js/                           # Vue.js components
│   ├── sass/                         # SCSS styles
│   └── views/                        # Blade templates
│       ├── backend/                  # Admin dashboard
│       ├── frontend/                 # Public site
│       ├── user/                     # User dashboard
│       ├── auth/                     # Login/register
│       └── layouts/                  # Master layouts
├── routes/
│   ├── web.php                       # Frontend & user routes
│   ├── admin.php                     # Admin routes
│   ├── api.php                       # API routes
│   └── channels.php                  # Broadcasting channels
├── storage/                          # Logs, cache, uploads
└── tests/                            # PHPUnit tests
    ├── Feature/
    └── Unit/
```

## Database Design

### Main Entities and Relationships

```mermaid
erDiagram
    users ||--o{ orders : places
    users ||--o{ carts : owns
    users ||--o{ wishlists : has
    users ||--o| user_info : has
    users ||--o{ product_reviews : writes
    users ||--o{ post_comments : writes

    categories ||--o{ categories : "self-referencing parent"
    categories ||--o{ products : "as parent"
    categories ||--o{ products : "as sub"

    brands ||--o{ products : has

    products ||--o{ carts : "in cart"
    products ||--o{ wishlists : "in wishlist"
    products ||--o{ product_reviews : has

    orders ||--o{ carts : contains
    orders ||--o{ shippings : "shipping method"

    currencies ||--o{ products : prices
    currencies ||--o{ shippings : prices

    coupons ||--o{ currencies : belongs

    post_categories ||--o{ posts : categorizes
    post_tags ||--o{ posts : tags
    posts ||--o{ post_comments : has

    whatsapp_templates ||--o| whatsapp_templates_mappings : configures

    users {
        int id PK
        string name
        string email UK
        string password
        enum role "admin|user"
        enum status "active|inactive"
        string provider
        string provider_id
    }

    categories {
        int id PK
        string title
        string slug UK
        text summary
        bool is_parent
        int parent_id FK "self-ref, nullable"
        enum status "active|inactive"
    }

    products {
        int id PK
        string title
        string slug UK
        text summary
        int stock
        enum condition "default|new|hot"
        enum status "active|inactive"
        float price
        float discount
        bool is_featured
        bool is_trend
        int cat_id FK
        int child_cat_id FK "nullable"
        int brand_id FK
        string currency_id FK
    }

    orders {
        int id PK
        string order_number UK
        int user_id FK
        float sub_total
        float coupon "nullable"
        float total_amount
        int quantity
        enum payment_method "cod|paypal"
        enum payment_status "paid|unpaid"
        enum status "new|process|delivered|cancel"
        int shipping_id FK
    }

    carts {
        int id PK
        int product_id FK
        int order_id FK "nullable"
        int user_id FK
        float price
        int quantity
        float amount
    }
```

### Key Design Decisions

| Decision | Rationale |
|----------|-----------|
| Self-referencing categories | Supports unlimited nesting without a separate pivot table |
| Cart as persisted model | Enables order history, abandoned cart recovery, and accurate reporting |
| Order status as enum | Enforces finite state machine: `new → process → delivered | cancel` |
| Currency as separate model | Allows multi-currency pricing and base currency configuration |
| `user_info` as separate table | Separates authentication concerns from profile/address data |
| `WhatsappTemplate` + `WhatsappTemplatesMapping` | Decouples WhatsApp template definition from its business-rule mapping |

## Authentication & Authorization

### Authentication Flow

```
User → Login Form → Email/Password + Status Check → Session Creation → Role-based Redirect
```

- **Session-based authentication** via Laravel's `AuthenticatesUsers` trait
- **Status validation** — Users must have `status = 'active'` (`LoginController::credentials()`)
- **Social OAuth** — Google, Facebook, and GitHub login with auto-registration via Laravel Socialite
- **Password reset** — Laravel's built-in reset flow

### Authorization

- **Role-based middleware**: `admin` and `user` middleware check `$request->user()->role`
- `Admin` middleware — Checks `role == 'admin'`; redirects with error if unauthorized
- `User` middleware — Checks `auth()->check()`; saves intended route and redirects to login
- `CheckIfLogin` — Prevents authenticated users from accessing login/register pages
- Admin routes protected by `['auth', 'admin']` middleware group
- User routes protected by `user` middleware
- API authentication via **Laravel Sanctum** token-based auth

## API Design

### Current API Surface

| Method | Endpoint | Auth | Purpose |
|--------|----------|------|---------|
| GET | `/api/user` | Sanctum | Return authenticated user |
| GET | `/api/banner` | None | Public banner list (JSON) |

### Validation

- **Form Requests** for all admin CRUD (e.g., `OrderRequest`, `ProductsRequest`, `BannerRequest`, `CategoryRequest`)
- `ApiFormRequest` base class extends `FormRequest` for consistent validation behavior
- Dynamic rules with `Rule::requiredIf()` based on user state

### Error Handling

- `app/Exceptions/Handler.php` — Custom exception rendering (currently delegates to parent)
- Session flash messages (`success`, `error`) for web controller feedback

## Business Logic

### Order Placement Workflow

```mermaid
sequenceDiagram
    actor Customer
    participant Cart
    participant Coupon
    participant OrderRepo
    participant PayPal
    participant Admin

    Customer->>Cart: Add products
    Customer->>Coupon: Apply coupon (optional)
    Customer->>OrderRepo: Submit order
    OrderRepo->>OrderRepo: Generate order number
    OrderRepo->>OrderRepo: Calculate subtotal + shipping - coupon
    OrderRepo->>OrderRepo: Create order record
    OrderRepo->>Cart: Associate cart items with order
    OrderRepo->>Admin: Send notification
    OrderRepo->>Customer: Return order
    alt PayPal
        Customer->>PayPal: Redirect to PayPal
        PayPal->>Customer: Return on success
    else COD
        Customer->>Customer: Clear cart session
    end
```

### Product Filtering and Search

```
FrontendController::prepareProducts()
  ├── search     → ProductRepository::search() via Scout
  ├── price      → priceBetween([min, max])
  ├── category   → whereCategorySlug()
  ├── subCategory → whereRelationHas('subCategory')
  ├── brand      → whereBrandSlug()
  └── sortBy     → orderBy()
```

### Order Status State Machine

```
new → process → delivered
   ↘
    cancel
```

On `delivered` transition: product stock is decremented by ordered quantity.

### Coupon Discount Strategy

```php
if ($this->type == "fixed")  return $this->value;
if ($this->type == "percent") return ($this->value / 100) * $total;
```

## Performance Considerations

| Technique | Implementation |
|-----------|---------------|
| **Caching** | `Setting::getAllSettings()` uses `Cache::rememberForever()`; flushed on create/update |
| **Eager Loading** | `Product::with(['cat_info', 'rel_prods', 'getReview'])`, `Order::with('cart_info')` |
| **Global Scopes** | `orderByDesc('updated_at')` on all major models ensures consistent ordering |
| **Pagination** | All lists use `paginate(10)` with `withQueryString()` for filter persistence |
| **Search** | Laravel Scout offloads full-text search to dedicated services |
| **Indexing** | Foreign keys and `slug` columns are database-indexed (unique) |

## Security Considerations

| Concern | Mitigation |
|---------|------------|
| CSRF | `VerifyCsrfToken` middleware on all web routes |
| SQL Injection | Eloquent ORM with parameter binding; no raw queries |
| XSS | Blade's `{{ }}` auto-escapes output |
| Authorization | Middleware-based role checks on all admin routes |
| Input Validation | Form Request validation for all CRUD operations |
| Throttling | API routes limited to 60 requests/minute |
| Mass Assignment | `$fillable` properties on all models |
| Password Security | Bcrypt hashing; `MatchOldPassword` rule on changes |
| Session Security | Session-based auth with configurable lifetime (120 min) |

## Testing

### Infrastructure

| Type | Location | Purpose |
|------|----------|---------|
| Unit Tests | `tests/Unit/` | Isolated class-level tests |
| Feature Tests | `tests/Feature/` | HTTP request/response integration tests |

### Configuration (`phpunit.xml`)

- **Database**: SQLite in-memory for test isolation
- **Cache**: Array driver
- **Mail**: Array driver (no actual sending)
- **Queue**: Sync (immediate execution)
- **Session**: Array driver
- **Coverage**: Whitelist configured on `app/` directory

## Technologies Used

| Category | Technology |
|----------|------------|
| **Backend Framework** | Laravel 10 |
| **Language** | PHP ^8.1 |
| **Database** | MySQL |
| **Authentication** | Laravel Auth (session), Laravel Sanctum (API tokens), Laravel Socialite (OAuth) |
| **Payment** | PayPal Express Checkout (`srmklive/paypal`) |
| **Search** | Laravel Scout |
| **Real-Time** | Pusher (`pusher-php-server`, `laravel-echo`, `pusher-js`) |
| **Notifications** | Database, Broadcast, WhatsApp (`netflie/laravel-notification-whatsapp`) |
| **Newsletter** | Spatie Laravel Newsletter |
| **File Management** | UniSharp Laravel Filemanager |
| **PDF Generation** | barryvdh/laravel-dompdf |
| **Frontend** | Blade, Vue.js 2, Bootstrap 4, jQuery, Sass |
| **Build Tools** | Laravel Mix (Webpack) |
| **Testing** | PHPUnit 10, Mockery |
| **Static Analysis** | Laravel Pint, StyleCI |
| **Dev Environment** | Laravel Sail (Docker) |
| **HTTP Client** | Guzzle |

## Engineering Decisions

### Why Repository Pattern?

The codebase uses the Repository pattern to decouple data access logic from controllers. This provides:
- **Testability** — Controllers can be tested with mocked repositories
- **Swapability** — The ORM can be replaced without changing controllers
- **Query reuse** — Complex query logic is centralized in `BaseRepository`

### Why Global Scopes?

Global scopes like `ActiveScope` and `orderBy` ensure that:
- All queries automatically filter inactive records (unless bypassed via `withoutScopes()`)
- All results are consistently ordered without manual `->orderBy()` calls
- Prevents bugs where a developer forgets to filter active records

### Why an Abstract `BaseRepository`?

The base repository encapsulates common CRUD logic, fluent query building, pagination, and filtering — reducing boilerplate in specialized repositories to 5–20 lines each. For example, `CartRepository` is only 27 lines.

### Why Event-Driven WhatsApp Notifications?

Order confirmation WhatsApp messages are dispatched via Events/Listeners rather than inline in the controller. This:
- Keeps the controller focused on HTTP concerns
- Allows the notification to fail without affecting the order
- Makes notification logic independently testable
- Enables future notification channels without modifying core logic

### Why Session-Based Locale?

Storing locale in session rather than database avoids overhead and keeps API endpoints stateless. The `Localization` middleware reads session on every request.

## Scalability

```mermaid
graph TD
    A[Load Balancer] --> B[Web Server 1]
    A --> C[Web Server 2]
    A --> D[Web Server N]
    B --> E[MySQL Master]
    C --> E
    D --> E
    E --> F[MySQL Read Replica]
    B --> G[Redis Cache]
    C --> G
    D --> G
    B --> H[Queue Worker]
    C --> H
    D --> H
    H --> I[Redis / SQS Queue]
```

| Strategy | Application |
|----------|-------------|
| **Horizontal scaling** | Stateless Laravel (session in Redis/database) supports multiple web servers behind a load balancer |
| **Database scaling** | Read replicas for product browsing; normalized schema |
| **Caching** | Settings cached permanently; Redis/Memcached ready for products/categories |
| **Queue workers** | Queue configured for database, Redis, SQS; WhatsApp notifications, PDF generation can be queued |
| **Eloquent optimization** | Eager loading prevents N+1; pagination limits result sets |
| **Search** | Scout offloads full-text search to dedicated services (Algolia/Meilisearch) |

## Installation

```bash
# 1. Clone the repository
git clone <repository-url> ecommerce
cd ecommerce

# 2. Install PHP dependencies
composer install

# 3. Install and compile frontend dependencies
npm install
npm run production

# 4. Environment configuration
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=ecommerce
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Run migrations and seeders
php artisan migrate --seed

# 7. Storage link
php artisan storage:link

# 8. Start development server
php artisan serve
```

## Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `APP_NAME` | Application name | `E-SHOP` |
| `APP_ENV` | Environment | `local` |
| `APP_DEBUG` | Debug mode | `true` |
| `DB_CONNECTION` | Database driver | `mysql` |
| `DB_HOST` | Database host | `127.0.0.1` |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | — |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | — |
| `BROADCAST_DRIVER` | Broadcasting driver | `log` |
| `CACHE_DRIVER` | Cache driver | `file` |
| `QUEUE_CONNECTION` | Queue connection | `sync` |
| `SESSION_DRIVER` | Session driver | `file` |
| `SESSION_LIFETIME` | Session lifetime (min) | `120` |
| `REDIS_HOST` | Redis host | `127.0.0.1` |
| `REDIS_PASSWORD` | Redis password | `null` |
| `REDIS_PORT` | Redis port | `6379` |
| `MAIL_MAILER` | Mail driver | `smtp` |
| `MAIL_HOST` | SMTP host | `smtp.mailtrap.io` |
| `MAIL_PORT` | SMTP port | `2525` |
| `MAIL_USERNAME` | SMTP username | — |
| `MAIL_PASSWORD` | SMTP password | — |
| `PUSHER_APP_ID` | Pusher app ID | — |
| `PUSHER_APP_KEY` | Pusher app key | — |
| `PUSHER_APP_SECRET` | Pusher app secret | — |
| `PUSHER_APP_CLUSTER` | Pusher cluster | `mt1` |
| `PAYPAL_MODE` | PayPal mode | `sandbox` |
| `PAYPAL_SANDBOX_API_USERNAME` | PayPal sandbox username | — |
| `PAYPAL_SANDBOX_API_PASSWORD` | PayPal sandbox password | — |
| `PAYPAL_SANDBOX_API_SECRET` | PayPal sandbox secret | — |
| `PAYPAL_CURRENCY` | PayPal currency | `USD` |
| `WHATSAPP_FROM_PHONE_NUMBER_ID` | WhatsApp phone number ID | — |
| `WHATSAPP_BUSINESS_ACCOUNT_ID` | WhatsApp business account ID | — |
| `WHATSAPP_TOKEN` | WhatsApp access token | — |
| `GOOGLE_CLIENT_ID` | Google OAuth client ID | — |
| `GOOGLE_CLIENT_SECRET` | Google OAuth secret | — |
| `AWS_ACCESS_KEY_ID` | AWS access key | — |
| `AWS_SECRET_ACCESS_KEY` | AWS secret key | — |
| `AWS_DEFAULT_REGION` | AWS region | `us-east-1` |
| `AWS_BUCKET` | AWS S3 bucket | — |

## Running Tests

```bash
# Run all tests
php artisan test

# Or with PHPUnit
./vendor/bin/phpunit

# Run specific suite
./vendor/bin/phpunit --testsuite=Feature
./vendor/bin/phpunit --testsuite=Unit
```

## Deployment

### Requirements

- PHP ^8.1
- Composer 2.x
- MySQL 5.7+ / 8.0
- Node.js & NPM
- Redis (optional, for caching/queues)
- Web server: Nginx or Apache

### Production Build

```bash
composer install --optimize-autoloader --no-dev
npm install && npm run production

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan migrate --force
```

### Scheduler (Cron)

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Queue Worker (Supervisor)

```bash
php artisan queue:work --daemon
```

## Future Improvements

| Area | Suggestion |
|------|------------|
| **Test Coverage** | Add unit tests for repositories, feature tests for order/payment workflows, integration tests for notifications |
| **API Expansion** | Build full RESTful API for mobile clients with versioning, rate limiting, and OpenAPI documentation |
| **Caching Strategy** | Add model caching for products, categories, brands using cache tags |
| **Queue Async** | Move PDF generation, WhatsApp notifications, and email to queue workers |
| **Elasticsearch** | Replace Scout with Elasticsearch for advanced faceted search |
| **Admin SPA** | Convert admin panel to Vue.js/React SPA with RESTful backend |
| **Multi-Tenancy** | Add multi-tenant support for multiple merchants |
| **CI/CD Pipeline** | Add GitHub Actions for automated testing, static analysis, and deployment |
| **Docker Compose** | Formalize production-grade Docker Compose setup |

## Technical Highlights

### Architecture Quality

Clean separation of concerns through a layered architecture: **Presentation → Controller → Repository → Model**. The Repository pattern introduces a deliberate abstraction layer that insulates business logic from persistence details, making the system amenable to unit testing and ORM replacement.

### Maintainability

- **Consistent patterns**: All 15+ entity types follow the same CRUD pattern (Repository + Interface + Controller), making the codebase predictable
- **Minimal boilerplate**: `BaseRepository` reduces entity-specific repository code to an average of 30 lines per entity
- **Centralized scoping**: Global scopes ensure consistent data filtering without scattered `where('status', 'active')` calls
- **Validation decoupling**: Form Request classes keep validation rules out of controllers

### Extensibility

- **Plugin-architecture repositories**: New entities require only an interface, a repository class (5–20 lines), and a service provider binding
- **Event-driven side-effects**: Adding SMS notifications requires only a new Listener — no controller changes
- **Strategy-pattern coupons**: New discount types require only a condition in `Coupon::discount()`
- **Multi-currency is a first-class concern**: Currency is a standalone model with relationships to products and shipping

### Testing Practices

The testing infrastructure uses SQLite in-memory for fast, isolated feature tests. Mockery is available for repository mocking. The architecture is designed for testability via interface injection.

### Security Practices

- CSRF protection on all web routes
- Parameterized queries via Eloquent (no SQL injection)
- Role-based middleware preventing privilege escalation
- Mass-assignment protection via `$fillable`
- Password hashing with bcrypt
- Session-based authentication with status checks
- Throttled API endpoints

### Scalability Considerations

The database schema is normalized with proper foreign keys and indexing. Horizontal scaling is supported via Redis session sharing. Read replicas can serve product traffic. Queue workers handle asynchronous tasks. Scout offloads search to dedicated infrastructure.
