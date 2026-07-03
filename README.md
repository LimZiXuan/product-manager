# Product Manager

A Laravel 11 application for managing products and categories, with a token-authenticated JSON API (Sanctum) and a server-rendered admin panel for CRUD, bulk delete, and Excel export.

## Tech Stack

- PHP 8.2, Laravel 11
- Laravel Sanctum — API token authentication
- maatwebsite/excel — product export to `.xlsx`
- darkaonline/l5-swagger — OpenAPI documentation UI
- MYSQL - database
- Vite — asset bundling for the admin panel views

## Setup Instructions

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install JS dependencies and build assets**
   ```bash
   npm install
   npm run build   # or `npm run dev` while developing
   ```

3. **Environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database**

   The project defaults to MYSQL

5. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```
   This seeds sample categories (`CategorySeeder`).

6. **Serve the app**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` for the welcome page and `http://localhost:8000/admin/products` for the admin panel.

7. **Run tests**
   ```bash
   php artisan test
   ```
   Tests run against an in-memory SQLite database (`phpunit.xml`).

8. **Generate/view API docs**
   ```bash
   php artisan l5-swagger:generate
   ```
   Then visit `http://localhost:8000/api/documentation` for the Swagger UI.

## Docker

1. **Build and start the stack**
   ```bash
   docker compose up --build
   ```
   Visit `http://localhost:8000`.

2. **(Recommended) Set a stable `APP_KEY`**

   By default the entrypoint generates a new `APP_KEY` on first boot if one isn't provided, which invalidates encrypted sessions/cookies across rebuilds. Generate one once and pin it:
   ```bash
   php artisan key:generate --show
   ```
   Then export it before starting the stack, or put it in a `.env` file next to `docker-compose.yml`:
   ```bash
   APP_KEY=base64:...   # in .env next to docker-compose.yml
   ```

3. **Run artisan commands inside the container**
   ```bash
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan test
   docker compose exec app php artisan l5-swagger:generate
   ```

4. **Stop the stack** (add `-v` to also drop the MySQL/storage volumes)
   ```bash
   docker compose down
   ```

Relevant files: `Dockerfile`, `docker-compose.yml`, `docker/entrypoint.sh`, `docker/nginx/default.conf`, `docker/php/php.ini`, `docker/php/opcache.ini`.

## API Endpoints

All JSON API routes are prefixed `/api`. Authenticated routes require a Sanctum bearer token obtained from `/api/register` or `/api/login`, sent as `Authorization: Bearer <token>`.

### Auth

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/api/register` | — | Create a user, returns `{ user, token }` |
| POST | `/api/login` | — | Authenticate, returns `{ user, token }` |
| POST | `/api/logout` | ✅ | Revoke the current access token |
| GET | `/api/me` | ✅ | Return the authenticated user |

### Products

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/api/products` | ✅ | Paginated list. Query params: `category_id`, `status` (`enabled`\|`disabled`), `per_page` |
| POST | `/api/products` | ✅ | Create a product |
| GET | `/api/products/{product}` | ✅ | Show a single product |
| PUT/PATCH | `/api/products/{product}` | ✅ | Update a product |
| DELETE | `/api/products/{product}` | ✅ | Soft-delete a product |
| DELETE | `/api/products/bulk-destroy` | ✅ | Soft-delete multiple products by `ids: []` |

Product responses are shaped by `App\Http\Resources\ProductResource`: `id`, `name`, `description`, `price`, `stock`, `enabled`, `category_id`, `category_name`, `created_at`, `updated_at`.

### Admin panel (server-rendered, session-based, not part of the JSON API)

| Method | Route | Description |
|---|---|---|
| GET | `/admin/products` | List/filter products (Blade view) |
| GET | `/admin/products/create` | Create form |
| POST | `/admin/products` | Store |
| GET | `/admin/products/{product}/edit` | Edit form |
| PUT | `/admin/products/{product}` | Update |
| DELETE | `/admin/products/{product}` | Delete |
| DELETE | `/admin/products/bulk-destroy` | Bulk delete |
| GET | `/admin/products/export` | Download filtered products as `.xlsx` (query params: `status`, `category_id`) |

Full request/response schemas for the JSON API are in the generated Swagger UI at `/api/documentation`.

## Assumptions and Design Choices

- **Two separate product surfaces, shared logic.** `Api\ProductController` (JSON, Sanctum-protected, for external/mobile clients) and `Admin\ProductController` (session-based Blade views, for internal staff) stay as separate controllers since their auth model, request/response format, and consumers differ, but both delegate query/create/update/delete logic to `App\Services\ProductService` rather than duplicating it.
- **Soft deletes on products.** `Product` uses `SoftDeletes` so `destroy`/`bulk-destroy` never hard-delete rows — history and referential integrity (e.g. for past orders/reports) are preserved. Deleted products are excluded from all default queries automatically via Eloquent's global scope.
- **Form Requests for all create/update/bulk-delete flows.** `StoreProductRequest`, `UpdateProductRequest`, `BulkDestroyProductsRequest`, `RegisterRequest`, and `LoginRequest` to consistently manage validation rules outside controllers.
- **Token auth over sessions for the API.** Sanctum's personal access tokens were chosen over session cookies since the JSON API is meant to be consumed by non-browser/stateless clients; the admin panel, by contrast, uses normal Laravel sessions since it's rendered server-side to a browser.
- **`enabled` boolean over a status enum.** Products use a simple boolean flag rather than a multi-value status column, since the only states needed are "visible" and "hidden" — filtering by `status=enabled|disabled` in the API maps directly onto it.
