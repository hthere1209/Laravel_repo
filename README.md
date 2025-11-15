# Laravel CRUD Application

A well-structured Laravel CRUD (Create, Read, Update, Delete) application with a modern UI built using Bootstrap 5.

## Features

- ✅ User Authentication (Login & Register)
- ✅ Protected Routes - Only authenticated users can access products
- ✅ Full CRUD operations for Products
- ✅ Form validation with custom error messages
- ✅ Modern, responsive UI with Bootstrap 5
- ✅ Pagination support
- ✅ RESTful routing
- ✅ Form Request validation
- ✅ Clean MVC architecture
- ✅ Eloquent ORM

## Requirements

- PHP >= 8.1
- Composer
- MySQL/MariaDB or SQLite
- Web server (Apache/Nginx) or PHP built-in server

## Installation

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Copy environment file:**
   ```bash
   cp .env.example .env
   ```

3. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

4. **Configure database:**
   Edit `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_crud
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Run migrations:**
   ```bash
   php artisan migrate
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```

7. **Visit the application:**
   Open your browser and navigate to `http://localhost:8000`

## Project Structure

```
laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   └── ProductController.php
│   │   └── Requests/
│   │       ├── StoreProductRequest.php
│   │       └── UpdateProductRequest.php
│   └── Models/
│       ├── Product.php
│       └── User.php
├── database/
│   └── migrations/
│       └── 2024_01_01_000001_create_products_table.php
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       └── products/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
└── routes/
    └── web.php
```

## Routes

### Authentication Routes (Public)
- `GET /login` - Show login form
- `POST /login` - Handle login
- `GET /register` - Show registration form
- `POST /register` - Handle registration
- `POST /logout` - Handle logout (authenticated only)

### Product Routes (Protected - Requires Authentication)
- `GET /products` - List all products
- `GET /products/create` - Show create form
- `POST /products` - Store new product
- `GET /products/{id}` - Show product details
- `GET /products/{id}/edit` - Show edit form
- `PUT /products/{id}` - Update product
- `DELETE /products/{id}` - Delete product

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - User's email (unique)
- `email_verified_at` - Email verification timestamp
- `password` - Hashed password
- `remember_token` - Remember me token
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Products Table
- `id` - Primary key
- `name` - Product name (required)
- `description` - Product description (optional)
- `price` - Product price (decimal, required)
- `quantity` - Stock quantity (integer, required)
- `category` - Product category (required)
- `created_at` - Timestamp
- `updated_at` - Timestamp

## Usage

### Getting Started
1. **Register a new account:** Click "Register" in the navigation bar
2. **Login:** Use your credentials to log in
3. **Access products:** Once logged in, you'll be redirected to the products page

### Product Management (After Login)
1. **View all products:** Navigate to the home page or `/products`
2. **Create a product:** Click "Add New Product" button
3. **View product details:** Click the eye icon on any product
4. **Edit a product:** Click the pencil icon on any product
5. **Delete a product:** Click the trash icon on any product
6. **Logout:** Click on your name in the navigation bar and select "Logout"

## Technologies Used

- **Laravel 10** - PHP Framework
- **Bootstrap 5** - CSS Framework
- **Bootstrap Icons** - Icon library
- **MySQL/SQLite** - Database

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

