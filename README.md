# Laravel CRM

![Clients list](screenshots/clients.png.png)
![Client detail](screenshots/client-detail.png.png)

A small CRM built with Laravel to manage clients, deals and notes, with role-based access.

## Features

- REST API with Sanctum token authentication and API Resources
- Authentication with Laravel Breeze
- Clients, deals and notes with Eloquent relationships
- Client CRUD with search, status filter and pagination
- Two roles: admin sees every client, sales users only see their own
- Authorization with a `ClientPolicy` (other users' clients return 403)
- Form request validation
- Feature tests with Pest/PHPUnit

## Tech stack

Laravel, PHP 8.4, SQLite, Blade, Tailwind CSS, Vite

## Getting started

```bash
git clone https://github.com/Orgesa-z/laravel-crm.git
cd laravel-crm
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
composer run dev
```

Then open http://localhost:8000.

## Demo accounts

| Role  | Email             | Password |
|-------|-------------------|----------|
| Admin | admin@example.com | password |
| Sales | sales@example.com | password |

## Tests

```bash
php artisan test
```

## API

Token authentication with Laravel Sanctum.

```bash
# Get a token
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"sales@example.com","password":"password"}'

# List clients
curl http://localhost:8000/api/clients \
  -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN"
```

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/login | Get an API token |
| POST | /api/logout | Revoke the current token |
| GET | /api/clients | List clients (search, status, pagination) |
| POST | /api/clients | Create a client |
| GET | /api/clients/{id} | Show a client |
| PUT | /api/clients/{id} | Update a client |
| DELETE | /api/clients/{id} | Delete a client |