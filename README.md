# TaskForge

> An internal project & task management tool built with Laravel 12.

TaskForge allows teams to manage clients, projects, tasks, and time logs with role-based access control for Admins, Managers, and Employees.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation & Setup](#installation--setup)
- [Environment Configuration](#environment-configuration)
- [Database & Seeding](#database--seeding)
- [Demo Credentials](#demo-credentials)
- [Roles & Permissions](#roles--permissions)
<!-- - [Screenshots](#screenshots) -->
- [Running Tests](#running-tests)
- [N+1 Query Prevention](#n1-query-prevention)
- [Queue & Scheduled Jobs](#queue--scheduled-jobs)

---

## Features

- Role-based access: Admin, Manager, Employee
- Client management (create, update, delete with active project guard)
- Project management (create, assign members, archive)
- Task management (per project, due date validation)
- Time log tracking (max 600 minutes per entry)
- Project archive event with audit log
- Overdue task notifications via email (daily scheduled job)
 
---

## Tech Stack

| Layer      | Technology             |
|------------|------------------------|
| Framework  | Laravel 12             |
| Language   | PHP 8.2                |
| Database   | MySQL                  |
| Frontend   | Blade + Bootstrap + CSS|
| Auth       | Laravel Breeze         |
| Queue      | Database Queue         |
| Mail       | SMTP (Mailtrap)        |
| Testing    | PHPUnit (SQLite)       |

---

## Requirements

- PHP >= 8.2
- Composer
- MySQL
- WAMP 

---

## Installation & Setup

```bash

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate


```

---

## Environment Configuration

Edit `.env` file with your settings:

```env
APP_NAME=TaskForge
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_forge
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="taskforge@example.com"
MAIL_FROM_NAME="TaskForge"
```

---

## Database & Seeding

```bash
# Run migrations and seed all data
php artisan migrate:fresh --seed
```

This will create:

| Table      | Records        |
|------------|----------------|
| users      | 6 (1 admin, 2 managers, 3 employees) |
| clients    | 5              |
| projects   | 10             |
| tasks      | 31             |
| time_logs  | 100            |

---

## Demo Credentials

| Role     | Email                      | Password  |
|----------|----------------------------|-----------|
| Admin    | admin@taskforge.com        | password  |
| Manager  | manager1@taskforge.com     | password  |
| Manager  | manager2@taskforge.com     | password  |
| Employee | member1@taskforge.com      | password  |
| Employee | member2@taskforge.com      | password  |
| Employee | member3@taskforge.com      | password  |

---

## Roles & Permissions

| Action                    | Admin | Manager | Employee |
|---------------------------|-------|---------|----------|
| Manage Users              | ✅    | ❌      | ❌       |
| Create Client             | ✅    | ✅      | ❌       |
| Delete Client             | ✅    | ✅ (own)| ❌       |
| Create Project            | ✅    | ✅      | ❌       |
| Archive Project           | ✅    | ✅ (own)| ❌       |
| Create Task               | ✅    | ✅ (own)| ✅ (assigned) |
| Log Time                  | ✅    | ✅      | ✅ (assigned) |

---

## Screenshots

> Add 5 screenshots after running the application locally.
> Place images in a /screenshots folder in the root of the project.

### 1. Dashboard
![Dashboard](screenshots/dashboard.png)

### 2. Projects List
![Projects](screenshots/projects.png)

### 3. Project Detail
![Project Detail](screenshots/project-detail.png)

### 4. Tasks View
![Tasks](screenshots/tasks.png)

### 5. Time Logs
![Time Logs](screenshots/timelogs.png)

---

## Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter ProjectTest
php artisan test --filter ClientTest
php artisan test --filter EventTest
php artisan test --filter JobTest
php artisan test --filter TaskTest
php artisan test --filter TimeLogTest
```

Tests use SQLite in-memory database — no MySQL required for testing.

`phpunit.xml` configuration:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="MAIL_MAILER" value="array"/>
```

---

## N+1 Query Prevention

Eager loading is used throughout the application to prevent N+1 queries:

```php
// Projects list
Project::with('client', 'tasks')->get();

// Project detail
Project::with('client', 'tasks.timeLogs', 'members')->find($id);

// Tasks with time sum
Task::withSum('timeLogs', 'minutes')->get();

// Clients with project count
Client::withCount('projects')->get();

// Overdue task job
Task::with('project.creator')->where('due_date', '<', today())->get();
```

---

## Queue & Scheduled Jobs

### Start Queue Worker

```bash
php artisan queue:work
```

### Scheduled Job — Overdue Task Notifications

Runs daily at midnight. Notifies project managers of overdue tasks via email.

```php
Schedule::job(new SendOverdueTaskNotifications)->daily();
```

### Run Manually

```bash
php artisan schedule:run
```

---

## Events & Listeners

| Event             | Listener            | Result                        |
|-------------------|---------------------|-------------------------------|
| ProjectArchived   | LogProjectArchive   | Creates record in audit_logs  |

---

## License

This project was built as an internship assignment. For educational use only.