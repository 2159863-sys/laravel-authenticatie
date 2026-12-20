# Laravel Authenticatie – Ninja Network

A Laravel web application with user registration, login and logout, built week by week as a school project. Logged-in users can manage a list of ninjas that belong to dojos.

## Features

- Register, log in and log out (session-based authentication)
- Routes protected with `auth` and `guest` middleware
- View all ninjas, view one ninja, create a ninja and delete a ninja
- Ninjas linked to dojos with Eloquent relationships
- Form validation with error messages
- Styled login and register pages with Tailwind CSS

## REST API (Laravel Sanctum)

A token-based API for products. Register or log in to get a token and send it as `Authorization: Bearer <token>`, together with `Accept: application/json`.

| Method | URL | Token | Body |
|--------|-----|-------|------|
| POST | `/api/register` | no | `name`, `email`, `password`, `c_password` |
| POST | `/api/login` | no | `email`, `password` |
| POST | `/api/logout` | yes | - |
| GET | `/api/products` | yes | - |
| POST | `/api/products` | yes | `name`, `detail` |
| GET | `/api/products/{id}` | yes | - |
| PUT | `/api/products/{id}` | yes | `name`, `detail` |
| DELETE | `/api/products/{id}` | yes | - |

## Built with

- PHP 8.2
- Laravel 12
- Laravel Sanctum 4
- Blade templates
- Tailwind CSS 4
- Vite

## Getting started

```bash
git clone https://github.com/2159863-sys/laravel-authenticatie.git
cd laravel-authenticatie
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Then open http://localhost:8000 and register an account.

## Project structure

| Path | What it contains |
|------|------------------|
| `routes/web.php` | Auth routes and ninja routes |
| `routes/api.php` | API routes for auth and products |
| `app/Http/Controllers/API` | API controllers |
| `app/Http/Controllers/AuthController.php` | Register, login and logout |
| `app/Http/Controllers/NinjaController.php` | List, show, create and delete ninjas |
| `app/Models` | `User`, `Ninja` and `Dojo` models |
| `resources/views` | Blade views for auth and ninjas |
