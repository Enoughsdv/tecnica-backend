# Laravel Project Installation Guide

## Requirements

Before you begin, ensure you have the following installed on your system:

- **PHP** >= 8.2
- **Composer** - [Install Composer](https://getcomposer.org/)
- **Node.js** >= 18.0
- **npm** or **yarn**
- **Git** (optional, for cloning the repository)

## Installation Steps

### 1. Clone or Extract the Project

```bash
git clone <repository-url>
cd laravel
```

Or if you have the project folder already, navigate into it:

```bash
cd laravel
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
```

### 4. Environment Configuration

Generate the application key:

```bash
php artisan key:generate
```

### 5. Database Setup

Run the database migrations:

```bash
php artisan migrate
```

(Optional) Seed the database with sample data:

```bash
php artisan db:seed
```

### 6. Build Frontend Assets

Compile your CSS and JavaScript files:

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

## Running the Application

### Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### In Another Terminal (Frontend Development)

If you want to develop with hot module reloading:

```bash
npm run dev
```

## Testing

Run the test suite:

```bash
php artisan test
```

Or with PHPUnit directly:

```bash
./vendor/bin/phpunit
```

## Additional Commands

- **Clear cache**: `php artisan cache:clear`
- **View logs**: `php artisan logs`
- **Make a new migration**: `php artisan make:migration create_table_name`
- **Make a controller**: `php artisan make:controller ControllerName`
- **Format code**: `./vendor/bin/pint`

## Troubleshooting

- **Permission denied**: Run `composer install` as administrator or with `sudo`
- **Database connection errors**: Check your `.env` file database credentials
- **Port 8000 already in use**: Use `php artisan serve --port=8001`

## Support

For Laravel documentation, visit [laravel.com](https://laravel.com)
