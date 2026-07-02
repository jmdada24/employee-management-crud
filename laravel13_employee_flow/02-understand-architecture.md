# 02 — Understand the Architecture

## Goal

Before coding, understand where each responsibility belongs.

## Employee app request flow

When the user submits the employee form, Laravel should process it like this:

```txt
Browser form submit
→ web.php route
→ EmployeeController
→ StoreEmployeeRequest validation
→ EmployeeRepository
→ Employee model
→ SQLite database
→ Redirect back to employee list
```

## Folder responsibility

| Part | Responsibility |
|---|---|
| Migration | Creates the database table structure |
| Model | Represents one database table as a PHP class |
| Form Request | Validates input before controller logic runs |
| Repository | Handles database operations for employees |
| Controller | Receives web requests and decides what to return |
| Routes | Maps URLs to controller methods |
| Blade Views | Displays forms, tables, and pages |
| Tests | Confirms your backend flow works |

## Employee table fields

Your static page has these fields:

```txt
first name
last name
employee code
position
salary
```

In Laravel/database naming style, use snake_case:

```txt
first_name
last_name
employee_code
position
salary
```

## Planned routes

You will use Laravel resource routes:

| HTTP Method | URL | Purpose |
|---|---|---|
| GET | /employees | Display list and create form |
| POST | /employees | Store new employee |
| GET | /employees/{employee}/edit | Show edit form |
| PUT/PATCH | /employees/{employee} | Update employee |
| DELETE | /employees/{employee} | Delete employee |

You will skip the `show` page for now because this is a simple table-based CRUD app.

## Do not move on until

You can explain this flow without looking:

```txt
Route → Controller → Request validation → Repository → Model → Database
```
