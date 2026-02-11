# Project Management System (Backend)

## Description
Backend API for Project Management System built with Laravel 11 and Sanctum.

## Features
- Authentication (Register, Login, Logout)
- Role-based Access Control (Admin, Manager, User)
- Project & Task Management
- Comments
- Middleware for logging user activity
- Services and Traits for reusable logic
- Notifications & Queues
- Caching
- Automated Tests (Feature & Unit)

## Setup
1. Clone the repository:
```bash
git clone https://github.com/hanibadhroos/project-management.git


composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve


## Testing
For testing:  php artisan migrate:fresh --env=testing
php artisan test

---
## API collection file is collection.json

### Seeded Data

```php
\App\Models\User::factory(3)->create(['role'=>'admin']);
\App\Models\User::factory(3)->create(['role'=>'manager']);
\App\Models\User::factory(5)->create(['role'=>'user']);

\App\Models\Project::factory(5)->create();
\App\Models\Task::factory(10)->create();
\App\Models\Comment::factory(10)->create();
