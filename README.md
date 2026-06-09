# Employee Management System

A Laravel-based Employee Management System that allows users to manage employee records with Create, Read, Update, and Delete (CRUD) functionality.

## Features

### Employee Management
- Add new employees
- Edit existing employee details
- Delete employees
- View employee listing

### Employee Information
- Full Name
- Employee Code
- Department
- Manager
- Joining Date
- Email Address
- Phone Number
- Address

### Search & Filters
- Search employees by name
- Filter by department
- Filter by manager
- Filter by joining date range

### Pagination
- Previous / Next navigation
- Optimized employee listing

### Validation
- Required field validation
- Email format validation
- Employee code format validation
- Phone number validation
- Client-side validation using Parsley.js

## Technology Stack

- Laravel 13
- PHP 8.3+
- MySQL
- Blade Templates
- jQuery
- Parsley.js
- HTML5
- CSS3

## Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd employee-management-system
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

Copy the environment file:

```bash
cp .env.example .env
```

Update database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed Master Data (Optional)

```bash
php artisan db:seed
```

### 7. Start Development Server

```bash
php artisan serve
```

Application URL:

```
http://127.0.0.1:8000
```

## Database Structure

### Employees
| Field | Type |
|---------|---------|
| id | bigint |
| full_name | string |
| employee_code | string |
| department_id | foreign key |
| manager_id | foreign key |
| joining_date | date |
| email | string |
| phone_number | string |
| address | text |
| created_at | timestamp |
| updated_at | timestamp |

### Departments
| Field | Type |
|---------|---------|
| id | bigint |
| department_name | string |

### Managers
| Field | Type |
|---------|---------|
| id | bigint |
| manager_name | string |

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
│   ├── Employee.php
│   ├── Department.php
│   └── Manager.php

resources/
└── views/
    └── dashboard.blade.php

public/
└── css/
    └── custom.css

routes/
└── web.php
```

## Validation Rules

### Full Name
- Required
- Minimum 3 characters

### Employee Code
- Required
- Letters, numbers, and hyphens only

### Department
- Required

### Manager
- Required

### Joining Date
- Required

### Email
- Must be valid email format

### Phone Number
- Numbers and common phone symbols only

## Available Operations

| Action | Description |
|----------|-------------|
| Create | Add a new employee |
| Read | View employee list |
| Update | Modify employee details |
| Delete | Remove employee record |
| Search | Search by employee name |
| Filter | Filter by department, manager, date |

## Author

Developed using Laravel 13 and MySQL.
