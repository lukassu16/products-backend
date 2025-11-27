# Product Catalog API (Laravel 10)

A clean, modular product catalog API built in Laravel 10 with advanced filtering,
category-specific attributes, CSV import, and a layered architecture:
**Controller → Service → Repository → Model** with dedicated filters and resource mapping.

## 🔧 Technologies
- Laravel 10 / PHP 8.2+
- MySQL or SQLite
- Maatwebsite/Excel (CSV import)
- Structured architecture (SOLID, clean, testable)
- Vue 3 frontend (separate project)

## 🚀 Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed