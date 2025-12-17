# GameCenter

A Laravel-based web application for browsing and purchasing games. Features include game catalog, user authentication, shopping cart, and admin panel.

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL or another database supported by Laravel

## Installation

1. Clone the repository:
   ```
   git clone https://github.com/ilya8888r-creator/Kursova-Radovinchik.git
   cd Kursova-Radovinchik
   ```

2. Install PHP dependencies:
   ```
   composer install
   ```

3. Install Node.js dependencies:
   ```
   npm install
   ```

4. Copy the environment file and configure it:
   ```
   cp .env.example .env
   ```
   Edit `.env` to set your database credentials and other settings.

5. Generate application key:
   ```
   php artisan key:generate
   ```

6. Run database migrations:
   ```
   php artisan migrate
   ```

7. (Optional) Seed the database with sample data:
   ```
   php artisan db:seed
   ```

8. Build assets:
   ```
   npm run dev
   ```
   Or for production:
   ```
   npm run build
   ```

9. Start the development server:
   ```
   php artisan serve
   ```

   The application will be available at `http://localhost:8000`.

## Features

- User registration and login
- Game catalog with search and filtering
- Shopping cart functionality
- Admin panel for managing games
- Responsive design

## Usage

- Visit the homepage to browse games.
- Register or log in to add games to cart and checkout.
- Admins can access the admin panel at `/admin` to manage games.

## Contributing

Feel free to submit issues and pull requests.

## License

This project is licensed under the MIT License.
