# Inventory

An internal inventory app for managing stock, employee item requests with approval, and the history of stock movements.

## Features

- **Master data**: items (SKU, stock, minimum stock), categories, departments, and units of measure.
- **Item requests**: employees submit a request for one or more items and see the stock on hand while choosing. Approvers are notified, work from a list filtered by status (Pending by default), see current stock on the request, and approve or reject it. Approving reduces stock automatically and records an outgoing stock movement; it fails if any item is short. The requester is notified of the decision, including the reason for a rejection.
- **Stock movements**: incoming stock is recorded manually and increases stock. Outgoing stock is recorded only by approving a request.
- **Low stock alerts**: items at or below their minimum stock are flagged and can be filtered.
- **Content**: text blocks shown in the app that admins can edit.
- **Users & roles**: manage each user's role and department, and each role's permissions.

## Roles

| Role | Access |
|---|---|
| `super_admin` | Everything |
| `admin` | Everything except role settings |
| `employee` | Create and view their own item requests |

Permissions use the `{Ability}:{Entity}` format, for example `Update:Item` or `Approve:ItemRequest`, and are created by `RoleAndPermissionSeeder`.

## Tech stack

- PHP 8.3+, Laravel 13
- Blade with Bootstrap 5 (via CDN) and no build step: Node.js and npm are not needed
- [spatie/laravel-permission](https://spatie.be/docs/laravel-permission) for roles and permissions
- Pest 4 for testing
- MySQL, or SQLite for local development

## Installation

```bash
git clone <repository-url> inventory
cd inventory
composer setup
```

`composer setup` installs dependencies, creates `.env` from `.env.example`, generates the app key, and runs the migrations.

`.env.example` uses SQLite. To use MySQL, create the database and update `.env` before running the migrations:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory
DB_USERNAME=root
DB_PASSWORD=
```

Seed the initial data:

```bash
php artisan db:seed
```

The seeder always creates departments, roles, permissions, and content blocks. When `APP_ENV=local`, it also creates demo accounts, sample items (including some with low stock), and sample requests.

## Running the app

```bash
composer dev
```

Open `http://localhost:8000`. The app is under `/admin`.

Demo accounts (only in the `local` environment), all with the password `password`:

| Email | Role |
|---|---|
| `superadmin@example.com` | super_admin |
| `admin@example.com` | admin |
| `employee@example.com` | employee |

## Testing

```bash
php artisan test --compact
```

Format PHP code with Laravel Pint before committing:

```bash
vendor/bin/pint --dirty
```

## Project layout

| Location | Contents |
|---|---|
| `routes/web.php` | All routes; app pages are under `/admin` (route names `admin.*`) |
| `app/Http/Controllers` | One controller per entity |
| `app/Actions/ApproveItemRequestAction.php` | Request approval and stock deduction |
| `app/Notifications` | In-app notifications for new requests and for decisions |
| `app/Policies` | Authorization per entity |
| `resources/views` | Blade views per entity (`index`, `create`, `edit`, `show`, `_form`) |
| `resources/views/components` | Reusable Blade components |
| `public/css/app.css`, `public/js/app.js` | Custom CSS and JavaScript |

## Documentation

The project documents in `docs/` are written in Indonesian, each as Markdown with PDF and Word versions:

| File | Contents |
|---|---|
| `docs/urs.md` | User requirements specification (URS) |
| `docs/design.md` | Technical design: diagrams, ERD, class and component design |
| `docs/uiux.md` | UI/UX design, accessibility audit, and findings |
