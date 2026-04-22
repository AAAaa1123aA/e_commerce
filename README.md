# [E-Commerce API]

A robust and scalable RESTful API built with **Laravel 12**, designed to handle e-commerce operations efficiently. This project focuses on clean architecture, secure authentication, and maintainable code.

## 🚀 Key Features

* **API-Only Architecture:** Decoupled backend architecture providing clean JSON responses.
* **Clean Architecture:** Implementation of Repository and Service layer patterns to separate business logic from data access.
* **Secure Authentication:** Built with **Laravel Sanctum** for safe API token management.
* **Automated Documentation:** Interactive API documentation powered by **Scramble (OpenAPI/Swagger)**.
* **Activity Logging:** Integration of **Spatie Activity Logs** to track crucial data changes.
* **Error Handling:** Standardized API error responses for better client-side integration.

## 🛠 Tech Stack

* **Framework:** Laravel 12.x
* **Language:** PHP 8.2+
* **Database:** MySQL
* **Authentication:** Laravel Sanctum
* **Documentation:** Scramble (OpenAPI)
* **Patterns:** Repository Pattern & Service Layer

## 📋 Getting Started

Follow these steps to set up the project locally:

### Prerequisites
* PHP 8.2 or higher
* Composer
* MySQL Server

### Installation

1. Clone the repository:

git clone https://github.com/AAAaa1123aA/e_commerce.git
cd e-commerce

2.Install dependencies:
composer install

3.Configure Environment:
cp .env.example .env
php artisan key:generate
(Make sure to update your database credentials in the .env file)

4.Run Migrations:
php artisan migrate

5.Start the development server:
php artisan serve

📖 API Documentation
This project uses Scramble to automatically generate an interactive API documentation. Once the server is running, you can access the documentation at:
http://localhost:8000/docs/api

Developed by Ali Asaad