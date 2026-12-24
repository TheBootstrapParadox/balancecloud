# Balance Your Checkbook

The Website and API

## Development Setup

### Prerequisites

- PHP 8.4 or later
- MySQL
- Composer
- Node.js 22.18 or later, or 24.11 or later (production runs 24.24.0), and NPM

### Installation

1. Clone the repository
2. Install PHP dependencies:

    ```bash
    composer install
    ```

3. Install NPM dependencies:

    ```bash
    npm install
    ```

4. Copy environment file:

    ```bash
    cp .env.example .env
    ```

5. Configure your `.env` file with database credentials and other settings

6. Generate application key:

    ```bash
    php artisan key:generate
    ```

7. Run database migrations:

    ```bash
    php artisan migrate
    ```

8. Install Laravel Passport:

    ```bash
    php artisan passport:install
    ```

9. Create Passport clients (if not already created):

    ```bash
    # Create personal access client (for API tokens)
    php artisan passport:client --personal

    # Create password grant client (for web authentication)
    php artisan passport:client --password
    ```

    The web app's client is public (no secret): clear its secret with `UPDATE oauth_clients SET secret = NULL WHERE id = <id>`. Create the command-line tool's client as public too, so it needs no secret:

    ```bash
    php artisan passport:client --password --public --name="BalanceCloud CLI"
    ```

    The admin dashboard's client is public too, and it is the only client that may take the `dashboard` scope. On a fresh database, `php artisan db:seed --class=DashboardClientSeeder` creates it. On an existing one, run `UPDATE oauth_clients SET secret = NULL, allowed_scopes = '["dashboard"]' WHERE name = 'Dashboard Client';`. The dashboard needs no client secret; sign-in still needs a username, a password and the admin role.

## Testing

### Test Database Setup

For running tests, you need a separate test database to avoid affecting your development data.

1. **Create a test database:**

    ```sql
    CREATE DATABASE laravel_balance_test;
    GRANT ALL PRIVILEGES ON laravel_balance_test.* TO 'your_db_user'@'localhost';
    ```

2. **Create `.env.testing` file:**

    ```bash
    cp .env .env.testing
    ```

3. **Update `.env.testing` with test database configuration:**

    ```env
    APP_ENV=testing
    DB_CONNECTION=mysql
    DB_DATABASE=laravel_balance_test
    CACHE_DRIVER=array
    SESSION_DRIVER=array
    QUEUE_CONNECTION=sync
    ```

4. **Run migrations on test database:**
    ```bash
    php artisan migrate:fresh --env=testing
    ```

### Running Tests

Run all tests:

```bash
php artisan test
```

Run tests and stop on first failure:

```bash
php artisan test --stop-on-failure
```

Run specific test file:

```bash
php artisan test tests/Feature/Admin/UsersControllerTest.php
```

Run specific test method:

```bash
php artisan test --filter="test_method_name"
```

### Test Database Management

The test database uses `DatabaseTransactions` trait, which means:

- Each test runs in a transaction that gets rolled back after the test
- Data from one test doesn't affect another test
- Your development database remains untouched

To refresh the test database schema:

```bash
php artisan migrate:fresh --env=testing
```

## Development

### Starting the Development Server

```bash
php artisan serve
```

### Building Assets

Development build:

```bash
npm run dev
```

Production build:

```bash
npm run build
```

Watch for changes:

```bash
npm run watch
```
