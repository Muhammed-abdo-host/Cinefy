# CineFy

CineFy is a movie journal built with Laravel, Blade, MySQL, and Sanctum. Browse a movie catalog, search and filter by genre, rate and discuss films, save favorites, and manage a personal profile. Administrators can manage movies and genres. The web interface supports light and dark themes.

## Requirements

- PHP 8.3 or newer with `pdo_mysql` enabled (`pdo_sqlite` is also needed to run the test suite)
- Composer
- Node.js and npm
- A running MySQL server

## Local setup

1. Install PHP and JavaScript dependencies and create the environment file:

   ```bash
   composer install
   cp .env.example .env
   npm install
   ```

2. Generate the application key:

   ```bash
   php artisan key:generate
   ```

3. Create a MySQL database, then set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. The example values target a local MySQL server and a database named `cinefy`.

4. Create the tables and load the starter movie catalog:

   ```bash
   php artisan migrate --seed
   ```

5. Build frontend assets:

   ```bash
   npm run build
   ```

6. Start the Laravel server:

   ```bash
   php artisan serve
   ```

   For frontend development with hot reload, run `npm run dev` in a second terminal.

## Tests and builds

Run the PHPUnit suite:

```bash
php artisan test
```

The test configuration uses an in-memory SQLite database, so PHP must have `pdo_sqlite` enabled even though the application uses MySQL.

Build production frontend assets with:

```bash
npm run build
```

## Main routes

- `/` — CineFy home page
- `/movies` — searchable and filterable movie collection
- `/movies/{slug}` — movie details, ratings, favorites, and discussion
- `/login` and `/register` — account access
- `/profile` — authenticated user profile
- `/admin/movies` and `/admin/genres` — administrator catalog management
- `/api/movies` and `/api/genres` — catalog API endpoints

Admin routes require an authenticated user with the `is_admin` flag enabled.
