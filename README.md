# posts-laravel-react-app-back-end

The backend API for a blog application built with Laravel and React.

Description:
This project provides the server-side API for a full-stack blog application. It is built using the Laravel PHP framework and is designed to handle user authentication, post creation, retrieval, updating, and deletion. This backend serves data to a React frontend.

Features:
* User registration and authentication using JWT.
* CRUD operations for blog posts.
* API endpoints for managing comments on posts.
* Eloquent ORM for database interactions.
* RESTful API design principles.

Installation:
```bash
git clone https://github.com/Ahmed-Osama2022/posts-laravel-react-app-back-end.git
cd posts-laravel-react-app-back-end
composer install
cp .env.example .env
php artisan key:generate
# Update your database credentials in the .env file
php artisan migrate
```

Quick start / Usage:
```bash
php artisan serve
```
This will start the development server, typically at `http://127.0.0.1:8000`.

Configuration:
Database credentials and other application settings can be configured in the `.env` file.

Contributing:
Please refer to the `CONTRIBUTING.md` file for details on how to contribute to this project.

License:
MIT License
