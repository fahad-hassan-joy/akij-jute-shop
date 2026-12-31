Akij Jute Shop setup (Laravel 10)

1. composer create-project laravel/laravel:^10.0 akij-jute-shop
2. Copy all folders into the project and replace existing files.
3. composer require barryvdh/laravel-dompdf
4. Add to .env: APP_TIMEZONE, SSLC_STORE_ID, SSLC_STORE_PASSWORD, SSLC_SANDBOX=true
5. In config/app.php: 'timezone' => env('APP_TIMEZONE', 'UTC'),
6. php artisan migrate --seed
7. php artisan serve

Admin login: admin@gmail.com / 12345678 (change before going live)
