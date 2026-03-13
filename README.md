# Laravel REST API – User Authentication & Profile Management

## Project Overview

This project is a **RESTful API built with Laravel** that allows users to manage their accounts and profiles securely.
The API is designed to be **tested using Postman only** (no frontend interface).

The system demonstrates:

* User authentication
* Secure API routes using token authentication
* Profile management
* Password management
* Account deletion

All protected routes require a valid authentication token.

---

# Features

## Authentication

Users can:

* Register a new account
* Login and receive an authentication token
* Logout and invalidate their token

## Profile Management

Authenticated users can:

* View their profile
* Update their profile information
* Change their password
* Delete their account

---

# Tech Stack

* **Laravel (API only)**
* **Laravel Sanctum** for token-based authentication
* **MySQL** database
* **Postman** for API testing and documentation

---

# Installation

## 1. Clone the repository

```bash
git clone https://github.com/your-username/laravel-auth-api.git
cd laravel-auth-api
```

## 2. Install dependencies

```bash
composer install
```

## 3. Configure environment variables

```bash
cp .env.example .env
```

Update database configuration inside `.env`:

```
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

## 4. Generate application key

```bash
php artisan key:generate
```

## 5. Run database migrations

```bash
php artisan migrate
```

## 6. Start the server

```bash
php artisan serve
```

The API will run at:

```
http://127.0.0.1:8000
```

---

# Authentication

This API uses **Laravel Sanctum Token Authentication**.

After login, the API returns a token.

You must include this token in the header for protected routes:

```
Authorization: Bearer YOUR_TOKEN
```

---

# API Routes

## Public Routes

| Method | Endpoint      | Description                    |
| ------ | ------------- | ------------------------------ |
| POST   | /api/register | Create a new user account      |
| POST   | /api/login    | Login and receive access token |

---

## Protected Routes

All routes below require authentication.

| Method | Endpoint         | Description                    |
| ------ | ---------------- | ------------------------------ |
| POST   | /api/logout      | Logout user                    |
| GET    | /api/me          | Get authenticated user profile |
| PUT    | /api/me          | Update user profile            |
| PUT    | /api/me/password | Change password                |
| DELETE | /api/me          | Delete account                 |

---

# Request Validation Rules

### Register

Required fields:

* name
* email (unique)
* password

---

### Update Profile

Fields allowed:

* name
* email

---

### Change Password

Required fields:

* current_password
* new_password
* new_password_confirmation

Password must be **at least 8 characters**.

---

# API Response Messages

| Situation           | Message                       | HTTP Status |
| ------------------- | ----------------------------- | ----------- |
| Account created     | Account created successfully  | 201         |
| Login success       | Login successful              | 200         |
| Invalid credentials | Invalid credentials           | 401         |
| Unauthorized access | Unauthorized                  | 401         |
| Profile fetched     | Profile fetched successfully  | 200         |
| Profile updated     | Profile updated successfully  | 200         |
| Password updated    | Password updated successfully | 200         |
| Account deleted     | Account deleted successfully  | 200         |

---

# API Documentation

The full API documentation is available through a **Postman Collection**.

The Postman collection includes:

* All API routes
* Request body examples
* Headers configuration
* Authentication instructions
* Expected responses and status codes
* Test scenarios required in the project specification

File included in the repository:

```
/postman/Laravel_API_Auth.postman_collection.json
```

To use it:

1. Open Postman
2. Click **Import**
3. Select the collection file
4. Start testing the API

---

# Test Scenario

The following scenario can be executed using the Postman collection:

1. **Register a new user**

```
POST /api/register
```

2. **Login**

```
POST /api/login
```

Copy the returned token.

3. **Access protected route without token**

```
GET /api/me
```

Expected response:

```
Unauthorized
```

4. **Access protected route with token**

```
GET /api/me
Authorization: Bearer TOKEN
```

5. **Update profile**

```
PUT /api/me
```

6. **Change password**

```
PUT /api/me/password
```

7. **Logout**

```
POST /api/logout
```

8. **Try accessing profile with old token**

```
GET /api/me
```

Expected result:

```
Unauthorized
```

---

# Security Considerations

* Passwords are securely **hashed using Laravel Hash**
* Protected routes use **Sanctum middleware**
* Input validation is applied to all endpoints
* Users can only access and modify **their own profile**

---

# Project Structure

```
app/
 ├── Http/Controllers/Api
 │     ├── AuthController.php
 │     └── ProfileController.php

routes/
 └── api.php

database/
 └── migrations
```

---

# Author

Backend Developer Project – Laravel REST API
Authentication & Profile Management System
