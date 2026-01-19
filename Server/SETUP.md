# CRUD UAS System - Dokumentasi

## Deskripsi
Sistem CRUD (Create, Read, Update, Delete) dengan Laravel menggunakan API untuk backend dan Blade Template untuk frontend. Sistem ini mendukung two-tier authentication dengan roles (Admin dan User).

## Fitur Utama

### Authentication
- ✅ User Registration (Sign up)
- ✅ User Login dengan Email & Password
- ✅ Session-based Authentication
- ✅ Role-based Access Control (Admin/User)
- ✅ Secure Logout

### Admin Features
- ✅ Dashboard untuk Admin
- ✅ CRUD Products (Create, Read, Update, Delete)
- ✅ Manage inventory stock
- ✅ View semua products
- ✅ Edit product details
- ✅ Delete products

### User Features
- ✅ Dashboard untuk User
- ✅ View semua products
- ✅ View product details
- ✅ No delete/edit permissions

## Tech Stack

- **Backend**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Templates + Tailwind CSS
- **API**: RESTful API dengan Laravel Sanctum
- **Authentication**: Session + Token-based (API)

## Setup & Installation

### Prerequisites
- PHP 8.1 atau lebih
- Composer
- MySQL Database
- XAMPP (untuk local development)

### Step 1: Clone Repository
```bash
cd c:\xampp\htdocs
git clone <repo-url> CRUD_UAS
cd CRUD_UAS/Server
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file:
```env
DB_DATABASE=crud_uas
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Database Migration & Seeding
```bash
php artisan migrate
php artisan db:seed
```

Ini akan membuat:
- Admin User: admin@example.com / password123
- Regular User: user@example.com / password123
- 10 random users
- 15 sample products

### Step 5: Run Server
```bash
php artisan serve
```

Server akan jalan di: `http://127.0.0.1:8000`

## File Structure

```
Server/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   └── ProductController.php
│   │   │   └── Web/
│   │   │       ├── AuthController.php
│   │   │       └── ProductController.php
│   │   ├── Middleware/
│   │   │   ├── CheckSessionMiddleware.php
│   │   │   ├── CheckAdminMiddleware.php
│   │   │   └── RoleMiddleware.php
│   │   └── Kernel.php
│   └── Models/
│       ├── User.php
│       └── Product.php
├── database/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   └── ProductFactory.php
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── product-index.blade.php
│       │   ├── product-create.blade.php
│       │   └── product-edit.blade.php
│       └── user/
│           ├── dashboard.blade.php
│           └── product-list.blade.php
├── routes/
│   ├── api.php
│   └── web.php
└── .env (database config)
```

## Routes

### Public Routes (No Auth Required)
- `GET /` → Redirect ke /login
- `GET /login` → Login form
- `POST /login` → Process login
- `GET /register` → Register form
- `POST /register` → Process registration
- `POST /logout` → Logout

### Admin Routes (Auth + Admin Role Required)
- `GET /admin/dashboard` → Admin dashboard
- `GET /admin/products` → List all products
- `GET /admin/products/create` → Create product form
- `POST /admin/products` → Store product
- `GET /admin/products/{id}/edit` → Edit product form
- `PUT /admin/products/{id}` → Update product
- `DELETE /admin/products/{id}` → Delete product

### User Routes (Auth Required)
- `GET /user/dashboard` → User dashboard
- `GET /products` → View all products (read-only)

## API Endpoints

### Auth Endpoints
- `POST /api/register` → Register user
- `POST /api/login` → Login & get token
- `POST /api/logout` → Logout (token-based)

### Product Endpoints (Sanctum Protected)
- `GET /api/products` → Get all products
- `GET /api/products/{id}` → Get single product
- `POST /api/products` → Create product (admin only)
- `PUT /api/products/{id}` → Update product (admin only)
- `DELETE /api/products/{id}` → Delete product (admin only)

## Database Schema

### Users Table
```sql
- id (Primary Key)
- name (String)
- email (String, Unique)
- password (String, Hashed)
- role (Enum: 'admin', 'user')
- timestamps
```

### Products Table
```sql
- id (Primary Key)
- name (String)
- price (Integer)
- stock (Integer)
- description (Text, nullable)
- timestamps
```

## Test Credentials

### Admin Account
- Email: admin@example.com
- Password: password123

### User Account
- Email: user@example.com
- Password: password123

## Troubleshooting

### Database Error
```bash
# Pastikan MySQL running
# Cek koneksi di .env
# Reset database
php artisan migrate:fresh --seed
```

### CORS Issues (API)
- Config sudah di-setup di `config/cors.php`
- Frontend URL sudah ditambahkan ke allowed origins

### Session Not Persisting
- Pastikan cookies enabled di browser
- Cek SESSION_DRIVER di .env (default: file)

### Token Issues (API)
- Pastikan Sanctum sudah terinstall
- Use Authorization: Bearer {token} di header

## Development Tips

### Fresh Migration
```bash
php artisan migrate:fresh
```

### Seed Database
```bash
php artisan db:seed
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

### Tinker (Interactive Shell)
```bash
php artisan tinker
```

## Security Notes

- ✅ Passwords di-hash menggunakan bcrypt
- ✅ CSRF protection aktif di routes web
- ✅ Rate limiting tersedia
- ✅ Role-based middleware protection
- ✅ Input validation di semua endpoints

## Future Enhancements

- [ ] Shopping Cart functionality
- [ ] Payment Integration
- [ ] Email Verification
- [ ] Password Reset
- [ ] User Profile Management
- [ ] Product Reviews & Ratings
- [ ] Order History
- [ ] Admin Analytics Dashboard

## Author
UAS CRUD System 2026

## License
MIT License
