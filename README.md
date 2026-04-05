# Nest Mart & Grocery - Laravel E-commerce

A full-featured grocery e-commerce website built with Laravel 10.

## Quick Start

### Requirements
- PHP >= 8.1
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js (optional)

### Installation Steps

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Edit .env - set your database credentials:
#    DB_DATABASE=nest_grocery
#    DB_USERNAME=your_db_user
#    DB_PASSWORD=your_db_password

# 5. Create database (in MySQL):
#    CREATE DATABASE nest_grocery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 6. Run migrations and seed sample data
php artisan migrate --seed

# 7. Create storage symlink
php artisan storage:link

# 8. Start development server
php artisan serve
```

Visit: **http://localhost:8000**

### Default Login Credentials
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@nestgrocery.com | password |
| User | user@nestgrocery.com | password |

## Features
- Homepage with hero banner, category sidebar, popular products
- Product shop with filters (category, price, search)
- Product detail pages
- Shopping cart (session-based)
- Wishlist (session-based)
- User authentication (login/register)
- Checkout with multiple payment options
- Order management & tracking
- Newsletter subscription
- 17 sample products, 9 categories seeded

## Folder Structure
```
app/
  Http/Controllers/   - All controllers
  Models/             - Eloquent models
  Http/Middleware/    - Laravel middleware
database/
  migrations/         - Database schema
  seeders/            - Sample data
public/
  css/app.css         - Main stylesheet
  js/app.js           - Main JavaScript
resources/views/      - Blade templates
routes/web.php        - All routes
```
