# Blog Content Platform

**Student:** Phol Songchou  
**Topic:** B – Blog / Content Platform  
**Framework:** Laravel 13  
**GitHub:** https://github.com/Songchou123/Final_Exam_Laravel

## 1. Project Description

A Laravel web application where authors can publish blog posts and readers can browse posts and write comments.

## 2. Features

- User authentication and profile management.
- Three roles: Admin, Author, and Reader.
- Post CRUD (Create, Read, Update, Delete).
- Upload post cover images.
- Manage post categories.
- Comment on posts.
- Authorization and database relationships.

## 3. Technology Stack

- PHP 8.5
- Laravel 13
- MySQL / SQLite
- Blade
- Tailwind CSS
- JavaScript
- Composer, Node.js, and npm

## 4. Installation

**Prerequisites:** PHP, Composer, MySQL or SQLite, Node.js, npm, and Git.

Clone the project:

```bash
git clone https://github.com/Songchou123/Final_Exam_Laravel.git
cd Final_Exam_Laravel/blog_platform
```

Install dependencies:

```bash
composer install
npm install
```

Configure the environment:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`, then run:

```bash
php artisan migrate --seed
php artisan storage:link
```

Start the application:

```bash
php artisan serve
```

In another terminal:

```bash
npm run dev
```

Open: http://127.0.0.1:8000

## 5. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | songchou@gmail.com | A12345678 |
| Author | author@email.com | Author1234 |
| Author | author02@email.com | Author123456 |
| reader | you can create by yourself

*Replace these with your actual seeded demo accounts.*

## 6. Run Tests

```bash
php artisan test
```

## 7. Author

**Phol Songchou**  
PHP / Laravel Final Exam  
**Topic B: Blog / Content Platform**