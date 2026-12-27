# E-SHOP — Advance E-Commerce Platform

A full-featured, multi-role e-commerce platform built with Laravel 10.

## Overview

E-SHOP solves the need for a complete, extensible online store: shoppers browse and filter products, manage a cart and wishlist, place orders, and pay via PayPal or cash on delivery, while merchants run the entire business from a dedicated admin dashboard. The core workflow is browse → cart → checkout → order fulfillment, supported by coupon discounts, shipping rules, order tracking, product reviews, a blog, and real-time customer messaging.

## Highlights

- Multi-role authentication with role-based access control (admin / user) via custom middleware
- Repository Pattern with interface contracts, bound through a dedicated `RepositoryServiceProvider`
- Modular, domain-oriented modules (Product, Order, Cart, Category, Coupon, Shipping, Post, Banner, WhatsApp)
- Eloquent global scopes, custom accessors, and model relationships for clean data access
- Full-text product search powered by Laravel Scout
- Real-time chat using Pusher + Laravel Echo and broadcasting events
- Payment integration via PayPal, plus cash-on-delivery checkout
- PDF invoice generation with DomPDF and file uploads via Laravel File Manager
- WhatsApp notification templates with dynamic field mapping (netflie)
- Social login (Laravel Socialite), newsletter subscriptions, and multi-language (localization) support
- API resources (`UserResource`, `CategoryResource`) and a JSON-first trait for consistent responses

## Architecture

- Standard Laravel MVC with a clearly separated **Repository layer** between controllers and Eloquent models
- **Domain modules** in `app/Repositories/<Module>` grouped around business entities, each exposing an interface implemented by a concrete repository
- **Layered separation**: Controllers → Repositories (Interfaces) → Models, with `app/Interfaces` (CRUD + general contracts) and a reusable `BaseRepository`
- **Dependency injection** through the `RepositoryServiceProvider` keeps controllers decoupled and testable
- **Event-driven messaging**: broadcasting events (`MessageSent`) for real-time chat; order/notification events dispatched to listeners
- **Notifications** pipeline for in-app and WhatsApp status notifications
- Frontend is Blade templates with Bootstrap 4, jQuery, and Vue components compiled via Laravel Mix
- Routes organized by concern (`web.php`, `admin.php`, `api.php`, `channels.php`)

## Core Features

- Product catalog with categories, sub-categories, brands, discounts, stock, and featured/trending flags
- Cart and wishlist with coupon-based discounts and shipping-based checkout
- Order lifecycle: place order, track status, view PDF invoice, and auto-decrement stock on delivery
- Admin dashboard for managing products, orders, users, banners, brands, blog, messages, and settings
- Product reviews, blog posts with comments, contact messages, and WhatsApp order notifications
- Configurable settings (currencies, countries, banners, and store parameters) stored in the database

## Technology Stack

| Category | Technology |
|----------|------------|
| Backend | PHP 8.1, Laravel 10 |
| Frontend | Blade, Bootstrap 4, jQuery, Vue 2, Laravel Mix |
| Database | MySQL |
| Authentication | Laravel Auth, Sanctum, Socialite, custom RBAC middleware |
| Infrastructure | Queue/Jobs, broadcasting (Pusher), Laravel Scout |
| Libraries | PayPal SDK, DomPDF, File Manager, Spatie Newsletter, WhatsApp Notifications |

## Engineering Focus

This project demonstrates solid engineering fundamentals: interface-driven design with the Repository Pattern, dependency inversion via a service provider, clean model domain modeling with scopes and relationships, consistent API response contracts, form request validation, and event-driven real-time features. The codebase emphasizes separation of concerns, reusability, and maintainability — controllers stay thin while business logic lives in reusable repositories.

## Project Structure

- `app/Http/Controllers` — thin controllers handling HTTP concerns
- `app/Repositories` — domain modules, each with interface + implementation
- `app/Interfaces` — shared CRUD and general contracts
- `app/Models` — Eloquent models with scopes, casts, and relationships
- `app/Http/Requests` — form request validation rules
- `app/Http/Resources` — API transformation layer
- `app/Events` / `app/Listeners` / `app/Notifications` — real-time and notification pipelines
- `app/Providers` — framework and dependency-injection bindings
- `routes` — web, admin, API, and broadcasting channel routes
- `resources/views` — Blade templates for frontend and admin backoffice
- `database` — migrations, seeders, and SQL schema
- `tests` — PHPUnit feature and unit tests

## Quick Start

1. `composer install`
2. `cp .env.example .env && php artisan key:generate`
3. Configure MySQL credentials in `.env`, then `php artisan migrate --seed`
4. `npm install && npm run dev`
5. `php artisan serve`

## License

MIT License.

## Repository Summary

E-SHOP: multi-role Laravel 10/PHP/MySQL e-commerce platform with Repository Pattern, PayPal/COD checkout, Pusher real-time chat and admin dashboard.
