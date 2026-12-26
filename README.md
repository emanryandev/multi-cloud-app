# Multi Cloud App: Courses CRUD API

Laravel 13 practice project that exposes a `courses` resource as a REST API. The project is
organized around a thin controller, a form request for validation, a service layer for business
logic and an API resource for responses.

## Architecture

<p align="center"><img src="docs/diagrams/multicloud_courses_api.png" alt="Courses API request flow" width="456"></p>

## API

| Method | Path | Action |
|---|---|---|
| GET | `/api/courses` | List courses |
| POST | `/api/courses` | Create a course |
| GET | `/api/courses/{course}` | Show a course |
| PUT/PATCH | `/api/courses/{course}` | Update a course |
| DELETE | `/api/courses/{course}` | Delete a course |

`routes/api.php` registers `Route::apiResource('courses', CoursesController::class)` and a
JSON fallback. OpenAPI documentation is available through L5-Swagger.

## Application flow

1. `SecurityHeaders` middleware adds security response headers.
2. `CoursesRequest` validates the incoming payload.
3. `CoursesController` delegates to `CoursesService`.
4. `CoursesService` reads and writes the `courses` model.
5. `CoursesResource` formats the JSON response.

## Stack

- PHP `^8.3`, Laravel `^13.8`, Laravel Sanctum, L5-Swagger
- `predis/predis` for Redis connectivity, database session, queue and cache stores in `.env.example`
- PHPUnit, Larastan, Pint

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Notes

- Default database connection in `.env.example` is SQLite; MySQL settings are present as
  comments.
- No credentials or `.env` files are committed.
