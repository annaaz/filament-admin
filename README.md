# Filament Admin Panel

A modern admin panel built with Laravel and Filament PHP.

![Laravel](https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-%20%234F46E5?style=for-the-badge)

## 🚀 Quick Start Guide

Follow these steps to set up the project on a new machine:

### Prerequisites

- PHP 8.1 or higher
- Composer (latest version)
- Node.js 16.x or higher
- MySQL 5.7+ (or MariaDB 10.3+)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone [your-repository-url]
   cd filament-admin
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Set up environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure MySQL database**
   - Create a new MySQL database for this project
   - Update `.env` with your database credentials:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_database_name
     DB_USERNAME=your_mysql_username
     DB_PASSWORD=your_mysql_password
     ```
   - Make sure your MySQL user has proper permissions for the database

6. **Run database migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

9. **Access the admin panel**
   - Visit: http://localhost:8000/admin
   - Login with:
     - Email: admin@example.com
     - Password: password

## 🌟 Features

- User authentication
- Product management
- Responsive admin interface
- Image uploads
- And more...

## 🔧 Maintenance Commands

- Clear application cache:
  ```bash
  php artisan cache:clear
  php artisan config:clear
  php artisan view:clear
  ```

- Generate fresh database with sample data:
  ```bash
  php artisan migrate:fresh --seed
  ```

## 📝 Notes for Developers

- The database seeder creates an admin user and sample products
- Image uploads are stored in `storage/app/public`
- Make sure to run `php artisan storage:link` if you want to serve uploaded files

## 🛠 Troubleshooting

- If you get permission errors, run:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

- If you have database connection issues:
  - Verify MySQL service is running: `sudo service mysql status`
  - Check your `.env` file configuration
  - Make sure the database exists and the user has proper permissions
  - Check MySQL error logs for specific connection issues
  - Try connecting to MySQL manually using the credentials to test the connection

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
