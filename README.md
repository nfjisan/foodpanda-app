## Overview

1.Foodpanda system

2.SSO from Ecommerce

3.Uses Auth-server Passport token

4.SSO uses Auth-server Passport Password Grant

## Requirements

1.PHP 8.2 or higher.

2.Composer

3.MySQL

4.Auth-server running

5.Ecommerce-app running (for SSO testing)

# Clone repository Setup Steps

git clone <foodpanda-app-repo>

cd foodpanda-app

composer install

cp .env.example .env

php artisan key:generate

DB_DATABASE=foodpanda_db

DB_USERNAME=root

DB_PASSWORD=

# Configure Auth-server in .env

AUTH_SERVER=http://127.0.0.1:8000

php artisan migrate

php artisan serve --port=8080
