# QuickSmart Tuition Management System

Laravel web application for managing tuition students, payments, and student feedback.

## Requirements

- PHP 8.3+
- Composer
- MySQL (XAMPP / Laragon / WAMP)
- Node.js (optional, for Vite assets)

## Setup Steps

### 1. Create MySQL database

Open phpMyAdmin or MySQL CLI and run:

```sql
CREATE DATABASE quicksmart_tuition;
```

### 2. Configure `.env`

Update database settings if needed:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quicksmart_tuition
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install dependencies (if not done)

```bash
composer install
```

### 4. Run migrations and seed test accounts

```bash
php artisan migrate:fresh --seed
```

### 5. Start the development server

```bash
php artisan serve
```

Open: **http://127.0.0.1:8000**

## Default Test Accounts

| Role    | Email                   | Password     | IC              |
|---------|-------------------------|--------------|-----------------|
| Staff   | staff@quicksmart.com    | password123  | 900101-01-0001  |
| Student | student@quicksmart.com  | password123  | 050505-05-0505  |

You can also register new accounts at `/signup`.

## User Flow Summary

**Staff:** Login → `/home` → Add/View/Search/Update/Delete students → Review/Delete feedback → Logout

**Student:** Login → `/dashboard` → Submit feedback → Logout

## Routes

| Method | URL | Description |
|--------|-----|-------------|
| GET | /signup | Sign up form |
| POST | /signup | Register account |
| GET | /login | Login form |
| POST | /login | Authenticate |
| POST | /logout | Logout |
| GET | /home | Staff homepage |
| GET | /dashboard | Student homepage |
| GET | /students | Student list |
| GET | /students/create | Add student |
| POST | /students | Store student |
| GET | /students/{id}/edit | Edit student |
| PUT | /students/{id} | Update student |
| DELETE | /students/{id} | Delete student |
| GET | /students/search | Search students |
| GET | /feedback | Student feedback form |
| POST | /feedback | Submit feedback |
| GET | /reviewfeedback | Staff review feedback |
| DELETE | /feedback/{id} | Delete feedback |

## Project Structure

- `app/Http/Controllers/` – LoginController, StudentController, FeedbackController
- `app/Models/` – User, Student, Feedback, Payment
- `app/Http/Middleware/` – EnsureStaff, EnsureStudent
- `database/migrations/` – users, students, feedback, payments
- `resources/views/` – Blade templates
- `public/css/style.css` – Main stylesheet

## Presentation Tips

- Staff and student use separate homepages after login (role-based redirect).
- Middleware blocks staff pages from students and vice versa.
- Validation uses Laravel server-side rules plus simple JavaScript checks.
- Eloquent relationships: User → Student/Feedback, Student → Payment.
