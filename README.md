# Laravel Todo App

<p align="center">
	<a href="https://laravel.com" target="_blank">
		<img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
	</a>
</p>

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
- [Usage](#usage)
- [API Endpoints](#api-endpoints)
- [Testing](#testing)
- [Code Quality](#code-quality)
- [Contributing](#contributing)
- [License](#license)

---

## Features

- **User Authentication** (Laravel Breeze)
- **CRUD Todo Management** (Create, Read, Update, Delete)
- **User-specific Todos** (each user manages their own)
- **RESTful API** (with Laravel Sanctum authentication)
- **Job Queue** (dispatches notification job on todo creation)
- **Modern UI** (Tailwind CSS, Alpine.js, responsive design)
- **Validation & Policies** (form validation, authorization)
- **Database Migrations & Seeders**
- **Comprehensive Testing** (PHPUnit, Feature & Unit tests)
- **Hot Reloading** (Vite)
- **Extensible** (modular structure, easy to add features)

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **API:** RESTful, Laravel Sanctum
- **Database:** MySQL (default, configurable)
- **Testing:** PHPUnit, Laravel Test Utilities
- **Other:** Composer, NPM, Lodash, Axios

---

## Getting Started

### Prerequisites

- PHP >= 8.3
- Composer
- Node.js & NPM
- MySQL or compatible DB

### Installation

```bash
git clone <your-repo-url>
cd todo-app

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy and configure environment
cp .env.example .env
php artisan key:generate

# Set DB credentials in .env
# Run migrations
php artisan migrate

# (Optional) Seed database
php artisan db:seed

# Build frontend assets
npm run build
```

### Running the App

```bash
# Start Laravel server and Vite (hot reload)
npm run dev
# Or use the all-in-one dev script:
composer run dev
```

Visit [http://localhost:8000](http://localhost:8000).

---

## Usage

### Authentication

- Register and log in to manage your todos.
- Each user has a private todo list.

### Todo Management

- **Add Todo:** Click "Add Todo", fill in the form.
- **Edit/Delete:** Use the action buttons in the todo list.
- **Mark Complete:** Edit a todo and check "Completed".

### UI/UX

- Responsive, modern design with Tailwind CSS.
- Flash messages for actions (success, errors).

---

## API Endpoints

All API routes are under `/api` and require authentication via Laravel Sanctum.

| Method | Endpoint        | Description         |
| ------ | --------------- | ------------------- |
| GET    | /api/todos      | List all user todos |
| POST   | /api/todos      | Create a new todo   |
| GET    | /api/todos/{id} | Get a specific todo |
| PUT    | /api/todos/{id} | Update a todo       |
| DELETE | /api/todos/{id} | Delete a todo       |

**Example:**

```bash
curl -H "Authorization: Bearer <token>" http://localhost:8000/api/todos
```

- See `routes/api.php` for details.
- Use `/api/ping` to test API health.

---

## Testing

- **Run all tests:**
    ```bash
    composer test
    ```
- **Feature & Unit tests:** Located in `tests/Feature` and `tests/Unit`.
- **Test config:** Uses SQLite in-memory by default for speed.

---

## Code Quality

- **Linting:** Run `composer pint` for PHP code style.
- **Static Analysis:** Use `php artisan pail` (if configured).
- **Frontend:** Tailwind, Vite, and PostCSS for modern CSS.

---

## Project Structure

- `app/Models/Todo.php` — Todo model
- `app/Http/Controllers/TodoController.php` — Web CRUD
- `app/Http/Controllers/Api/TodoController.php` — API CRUD
- `app/Http/Resources/TodoResource.php` — API resource formatting
- `resources/views/todos/` — Blade views (index, create, edit)
- `routes/web.php` — Web routes
- `routes/api.php` — API routes
- `database/migrations/` — DB schema

---

## Contributing

- PRs welcome! Please follow PSR-12 and Laravel conventions.
- See [CONTRIBUTING.md](CONTRIBUTING.md) if available.

---

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy coding!** 🚀

If you need further customization or want to add badges, deployment, or CI/CD instructions, let me know!
