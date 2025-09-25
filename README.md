# Laravel Task Manager (Bootstrap 4)

A simple CRUD Task Manager built with Laravel and Bootstrap 4. Create, edit, search, toggle, and delete tasks with validation and pagination.

## Tech Stack
- PHP 8.2+, Laravel 10/11
- Blade + Bootstrap 4
- SQLite (default) or MySQL/Postgres

## Features
- Create / Read / Update / Delete tasks
- Validation on create/edit
- Status toggle (Pending ↔ Completed)
- Search by title or status
- Pagination (8 per page)
- Delete confirmation modal

## Quick Start

```bash
git clone <your-repo-url> task-manager
cd task-manager

cp .env.example .env
php artisan key:generate

# Use SQLite for fastest setup
mkdir -p database && touch database/database.sqlite
# In .env set:
# DB_CONNECTION=sqlite
# (comment out other DB_* lines)

composer install
php artisan migrate
php artisan serve
