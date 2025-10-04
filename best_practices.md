# 📘 Project Best Practices

## 1. Project Purpose

This is a Laravel 12 web application built for learning backend development with PHP. The project demonstrates a product management system with both traditional Blade-based web views and RESTful API endpoints. It showcases CRUD operations, file uploads, database migrations, and the separation between web and API routes. The application uses Laravel's Eloquent ORM for database interactions and follows the MVC (Model-View-Controller) architectural pattern.

## 2. Project Structure

### Overview
The project follows Laravel's standard directory structure with clear separation of concerns:

```
app/
├── Http/
│   └── Controllers/     # Request handlers for web and API routes
├── Models/              # Eloquent ORM models representing database tables
└── Providers/           # Service providers for bootstrapping application services

database/
├── migrations/          # Database schema definitions with timestamps
├── factories/           # Model factories for testing and seeding
└── seeders/            # Database seeders for populating test data

resources/
├── views/              # Blade templates for web UI
├── css/                # Stylesheets (Tailwind CSS)
└── js/                 # Frontend JavaScript

routes/
├── web.php             # Web routes returning Blade views
├── api.php             # RESTful API routes returning JSON
└── console.php         # Artisan console commands

tests/
├── Feature/            # Integration/feature tests
└── Unit/               # Unit tests for isolated components

public/                 # Publicly accessible files (entry point)
storage/                # File uploads, logs, compiled views
config/                 # Application configuration files
```
### Key Directories

- **`app/Http/Controllers/`**: Contains controller classes that handle HTTP requests. Controllers should be thin, delegating business logic to services or models.
- **`app/Models/`**: Eloquent models representing database tables. Models handle data relationships and business logic.
- **`database/migrations/`**: Version-controlled database schema changes. Migration files use timestamp prefixes (e.g., `2025_10_01_034428_create_products_table.php`).
- **`resources/views/`**: Blade templates for rendering HTML. Uses `.blade.php` extension.
- **`routes/`**: Route definitions separated by purpose (web vs API).
- **`stubs/nwidart-stubs/`**: Custom stubs for the `nwidart/laravel-modules` package, enabling modular architecture.

## 3. Test Strategy

### Framework
- **PHPUnit** (v11.5.3) is the primary testing framework
- Tests are configured via `phpunit.xml` in the project root
- Test environment uses in-memory SQLite database for speed and isolation

### Test Organization
```
tests/
├── Feature/          # Feature/integration tests
│   └── ExampleTest.php
├── Unit/             # Unit tests
│   └── ExampleTest.php
└── TestCase.php      # Base test case with Laravel-specific helpers
```

### Testing Philosophy
- **Feature Tests**: Test complete user workflows, HTTP requests/responses, and database interactions
  - Located in `tests/Feature/`
  - Extend `Tests\TestCase` (Laravel's test case)
  - Use Laravel's testing helpers: `$this->get()`, `$this->post()`, `assertStatus()`, etc.
  
- **Unit Tests**: Test isolated components and business logic
  - Located in `tests/Unit/`
  - Extend `PHPUnit\Framework\TestCase` for pure unit tests
  - Should not depend on Laravel framework features

### Running Tests
```bash
# Run all tests
php artisan test

# Or using composer script
composer test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

### Test Environment Configuration
- `APP_ENV=testing` - Ensures test environment
- `DB_CONNECTION=sqlite` with `DB_DATABASE=:memory:` - Fast in-memory database
- `CACHE_STORE=array`, `SESSION_DRIVER=array` - Array-based drivers for speed
- `QUEUE_CONNECTION=sync` - Synchronous queue processing in tests

### Mocking Guidelines
- Use Mockery (included via `mockery/mockery`) for mocking dependencies
- Mock external services, APIs, and file system operations
- Use Laravel's built-in fakes for common services:
  - `Storage::fake()` for file uploads
  - `Mail::fake()` for email testing
  - `Queue::fake()` for job testing

## 4. Code Style

### Language-Specific Rules

#### PHP Version
- **PHP 8.2+** required
- Use modern PHP features: typed properties, constructor property promotion, match expressions, etc.

#### Type Declarations
- Use type hints for method parameters and return types where possible
- Example from migrations:
  ```php
  public function up(): void
  {
      Schema::create('products', function (Blueprint $table) {
          // ...
      });
  }
  ```

#### Nullable Types
- Use `nullable()` in migrations for optional fields
- Use `??` null coalescing operator for default values:
  ```php
  $product->description = $req->description ?? '';
  $product->category = $req->category ?? $req->category_id ?? null;
  ```

### Naming Conventions

#### Controllers
- **PascalCase** with `Controller` suffix: `ProductController`
- Method names use **camelCase**: `addproduct()`, `listproduct()`, `store()`
- RESTful method names preferred for APIs: `store()`, `index()`, `show()`, `update()`, `destroy()`

#### Models
- **PascalCase**, singular form: `Product`, `User`
- Table names are plural, snake_case: `products`, `users`
- Eloquent automatically maps `Product` model to `products` table

#### Routes
- Web routes use **kebab-case**: `/add-product`, `/products`
- API routes use **kebab-case** with resource naming: `/api/products`
- Route names (if used) should be **dot.notation**: `products.index`, `products.store`

#### Variables
- **camelCase** for variables: `$product`, `$validated`, `$req`
- **snake_case** for database columns: `category_id`, `created_at`

#### Files
- Controllers: **PascalCase** - `ProductController.php`
- Models: **PascalCase** - `Product.php`
- Migrations: **snake_case with timestamp** - `2025_10_01_034428_create_products_table.php`
- Views: **snake_case** - `addproduct.blade.php`, `products.blade.php`

### Commenting and Documentation
- Minimal inline comments in current codebase
- PHPDoc blocks used for method documentation in tests:
  ```php
  /**
   * A basic test example.
   */
  public function test_the_application_returns_a_successful_response(): void
  ```
- Prefer self-documenting code over excessive comments
- Use comments to explain "why" not "what"

### Error Handling

#### Validation
- Use Laravel's `validate()` method for API requests:
  ```php
  $validated = $request->validate([
      'name' => 'required|string|max:255',
      'price' => 'required',
      'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
  ]);
  ```
- Validation errors automatically return JSON for API routes
- Blade forms display errors using `@if ($errors->any())`

#### Conditional Checks
- Use `filled()` to check if input has value:
  ```php
  if ($req->filled('stock')) {
      $product->stock = (string) $req->stock;
  }
  ```
- Use `hasFile()` before processing file uploads:
  ```php
  if ($req->hasFile('image')) {
      $path = $req->file('image')->store('products', 'public');
  }
  ```

#### Type Casting
- Explicitly cast numeric values to strings when storing in string columns:
  ```php
  $product->price = (string) $req->price;
  $product->stock = (string) $req->stock;
  ```

## 5. Common Patterns

### Controller Patterns

#### Dual-Purpose Controllers
Controllers support both web (Blade) and API (JSON) requests:
- **Web methods**: `addproduct()`, `listproduct()` - return views or redirects
- **API methods**: `store()` - return JSON responses with status codes

#### Request Handling
```php
// Web route - no validation, direct assignment
public function addproduct(Request $req)
{
    $product = new Product;
    $product->name = $req->name;
    // ...
    $product->save();
    return redirect('/products');
}

// API route - with validation, JSON response
public function store(Request $request)
{
    $validated = $request->validate([...]);
    $product = new Product();
    $product->name = $validated['name'];
    // ...
    $product->save();
    return response()->json([
        'message' => 'Product created successfully',
        'data' => $product,
    ], 201);
}
```

### File Upload Pattern
```php
if ($request->hasFile('image')) {
    $path = $request->file('image')->store('products', 'public');
    $product->image = $path;
}
```
- Files stored in `storage/app/public/products/`
- Access via `asset('storage/' . $product->image)` in views
- Requires `php artisan storage:link` to create symbolic link

### Database Patterns

#### Migrations
- Use anonymous class syntax: `return new class extends Migration`
- Define `up()` and `down()` methods for reversibility
- Use Blueprint fluent API for schema definition
- Set sensible defaults: `->default('in stock')`, `->nullable()`

#### Model Usage
- Instantiate with `new Model()`
- Assign properties directly: `$product->name = $value`
- Save with `->save()`
- Retrieve with Eloquent methods: `Product::latest()->get()`

### View Patterns

#### Blade Directives
- `@csrf` - CSRF token for forms
- `@if ($errors->any())` - Display validation errors
- `@forelse` / `@empty` - Loop with empty state handling
- `{{ }}` - Echo escaped data
- `{!! !!}` - Echo unescaped HTML (use cautiously)

#### Tailwind CSS
- Utility-first CSS framework
- Classes applied directly in HTML: `class="bg-gray-100 p-4 rounded-xl"`
- Responsive design with breakpoint prefixes
- Custom configuration in `tailwind.config.js`

## 6. Do's and Don'ts

### ✅ Do's

1. **Always use CSRF protection** for web forms with `@csrf` directive
2. **Validate API requests** using Laravel's validation rules
3. **Use Eloquent ORM** instead of raw SQL queries for database operations
4. **Separate web and API routes** in `routes/web.php` and `routes/api.php`
5. **Return appropriate HTTP status codes** in API responses (200, 201, 404, 422, etc.)
6. **Use migrations** for all database schema changes - never modify the database directly
7. **Store uploaded files** in `storage/app/public/` and create symbolic link with `php artisan storage:link`
8. **Use `latest()` or `oldest()`** for chronological ordering instead of manual `orderBy()`
9. **Check file existence** with `hasFile()` before processing uploads
10. **Use environment variables** (`.env`) for configuration, never hardcode credentials
11. **Run `php artisan config:clear`** after changing configuration files
12. **Use Laravel's helper functions**: `asset()`, `route()`, `url()`, `config()`, etc.
13. **Follow RESTful conventions** for API endpoints (GET, POST, PUT/PATCH, DELETE)
14. **Use resource controllers** for standard CRUD operations
15. **Write tests** for critical business logic and API endpoints

### ❌ Don'ts

1. **Don't skip validation** on user input, especially for API endpoints
2. **Don't store sensitive data** in version control (`.env` is gitignored)
3. **Don't use mass assignment** without defining `$fillable` or `$guarded` in models
4. **Don't mix business logic** in controllers - keep them thin
5. **Don't hardcode file paths** - use Laravel's storage helpers
6. **Don't forget to handle file upload errors** and validate file types/sizes
7. **Don't use `DB::raw()`** unless absolutely necessary - prefer Eloquent
8. **Don't return Blade views** from API routes - always return JSON
9. **Don't forget to run migrations** after pulling changes: `php artisan migrate`
10. **Don't commit `vendor/` or `node_modules/`** directories
11. **Don't use `dd()` or `dump()`** in production code - use proper logging
12. **Don't ignore Laravel's naming conventions** - it breaks auto-discovery
13. **Don't create migrations manually** - use `php artisan make:migration`
14. **Don't modify migration files** after they've been run in production
15. **Don't use `SELECT *`** in production - specify needed columns for performance

## 7. Tools & Dependencies

### Core Framework
- **Laravel 12.0** - PHP web application framework
- **PHP 8.2+** - Required PHP version

### Key Dependencies

#### Production
- **laravel/framework** (^12.0) - Core Laravel framework
- **laravel/tinker** (^2.10.1) - REPL for interacting with application
- **nwidart/laravel-modules** (^12.0) - Modular application architecture support

#### Development
- **phpunit/phpunit** (^11.5.3) - Testing framework
- **mockery/mockery** (^1.6) - Mocking library for tests
- **fakerphp/faker** (^1.23) - Generate fake data for testing/seeding
- **laravel/pint** (^1.24) - PHP code style fixer (opinionated)
- **laravel/sail** (^1.41) - Docker development environment
- **laravel/pail** (^1.2.2) - Real-time log viewer
- **nunomaduro/collision** (^8.6) - Beautiful error reporting for CLI

### Frontend
- **Tailwind CSS** - Utility-first CSS framework
- **Vite** - Frontend build tool (configured in `vite.config.js`)

### Project Setup

#### Initial Setup
```bash
# Clone repository
git clone <repository-url>
cd laravel-project

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create database (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Create storage symbolic link
php artisan storage:link

# Build frontend assets
npm run build
```

#### Development Workflow
```bash
# Start development server (all services)
composer dev
# This runs: server, queue worker, log viewer, and Vite dev server concurrently

# Or start services individually:
php artisan serve              # Development server (http://localhost:8000)
npm run dev                    # Vite dev server with hot reload
php artisan queue:listen       # Queue worker
php artisan pail               # Real-time logs

# Run tests
composer test
# or
php artisan test

# Code formatting
./vendor/bin/pint              # Fix code style issues
```

#### Useful Artisan Commands
```bash
# Generate files
php artisan make:controller ProductController
php artisan make:model Product -m          # With migration
php artisan make:migration create_products_table
php artisan make:seeder ProductSeeder
php artisan make:test ProductTest

# Database
php artisan migrate                        # Run migrations
php artisan migrate:fresh --seed           # Fresh database with seeders
php artisan db:seed                        # Run seeders

# Cache management
php artisan config:clear                   # Clear config cache
php artisan cache:clear                    # Clear application cache
php artisan view:clear                     # Clear compiled views
php artisan route:clear                    # Clear route cache

# Optimization (production)
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 8. Other Notes

### For LLM Code Generation

#### Context Awareness
- This is a **learning project** - code may not follow all production best practices
- Some patterns are simplified for educational purposes (e.g., no form requests, no service layer)
- The project demonstrates both traditional web and modern API approaches

#### When Generating New Code

1. **Controllers**: 
   - Create separate methods for web and API if both are needed
   - Web methods return views or redirects
   - API methods return JSON with proper status codes
   - Validate API requests, web validation is optional for learning

2. **Models**:
   - Keep models simple initially
   - Add `$fillable` or `$guarded` if using mass assignment
   - Define relationships when needed (hasMany, belongsTo, etc.)

3. **Migrations**:
   - Always include `id()` and `timestamps()` for new tables
   - Use appropriate column types: `string()`, `text()`, `integer()`, `decimal()`, etc.
   - Add `nullable()` for optional fields
   - Set sensible defaults with `default()`

4. **Routes**:
   - Place web routes in `routes/web.php`
   - Place API routes in `routes/api.php` (automatically prefixed with `/api`)
   - Use resource routes for standard CRUD: `Route::resource('products', ProductController::class)`

5. **Views**:
   - Use Blade syntax: `{{ }}` for echoing, `@directive` for control structures
   - Include `@csrf` in all forms
   - Use Tailwind utility classes for styling
   - Display validation errors with `@if ($errors->any())`

#### Data Type Handling
- **Price/Stock**: Currently stored as strings in database (unusual but intentional for learning)
- When generating similar code, consider using `decimal('price', 8, 2)` for prices
- Use `integer('stock')` or `unsignedInteger('stock')` for stock quantities

#### File Uploads
- Always validate file type and size
- Store in `storage/app/public/` subdirectories
- Save relative path in database (e.g., `products/filename.jpg`)
- Display using `asset('storage/' . $path)` in views

#### Modular Architecture
- The project includes `nwidart/laravel-modules` for future modular development
- Custom stubs in `stubs/nwidart-stubs/` define module scaffolding
- Modules would be created in a `Modules/` directory (not yet present)

#### Testing Considerations
- Feature tests should test complete workflows (form submission, API calls)
- Use factories for generating test data
- Use `RefreshDatabase` trait to reset database between tests
- Mock external services and file uploads in tests

#### Common Gotchas
- Remember to run `php artisan storage:link` after setting up project
- Clear config cache when changing `.env`: `php artisan config:clear`
- Blade views are cached - clear with `php artisan view:clear` if changes don't appear
- API routes automatically have `/api` prefix - don't add it in `routes/api.php`
- CSRF protection applies to web routes but not API routes (uses different authentication)

#### Code Generation Preferences
- Prefer explicit over implicit (e.g., `$product->save()` over mass assignment initially)
- Use Laravel helpers over PHP functions when available
- Follow Laravel conventions for auto-discovery (naming, directory structure)
- Keep controllers thin - extract complex logic to services/models as project grows
- Write self-documenting code with clear variable names
- Add type hints to new methods for better IDE support and type safety
    
