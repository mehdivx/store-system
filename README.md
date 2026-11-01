# Store System

A modern, full-featured e-commerce platform built with **Laravel**, designed to provide a seamless online shopping experience and a comprehensive store management system.

## Overview

Store System is a web-based e-commerce application that connects customers with products through an intuitive storefront while providing administrators with powerful tools to manage daily store operations.

The project focuses on security, reliability, maintainability, and a smooth user experience.

## Features

### Customer Features
- Browse products and categories.
- Search and filter products.
- View detailed product information.
- Shopping cart management.
- Secure checkout process.
- Order placement and tracking.
- Favorites management.
- Customer account and profile management.
- Google authentication.
- Email verification and password reset.
- Discount and coupon support.

### Administration
- Admin dashboard.
- Product and category management.
- Inventory and stock management.
- Order management.
- Customer management.
- Discounts and coupon management.
- Store settings management.
- Account and access management.

### Security and Reliability
- Role-based access control.
- Encrypted URL handling.
- Secure authentication and session management.
- Persistent login expiration and token rotation.
- Order integrity constraints.
- Stock reservation and concurrency handling.
- Checkout idempotency.
- Automated feature and concurrency tests.

## Technology Stack

- **Backend:** PHP, Laravel
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Authentication:** Laravel Authentication, Google OAuth
- **Testing:** PHPUnit

## Requirements

- PHP 8.3 or later
- Composer
- MySQL or MariaDB
- Node.js and npm
- A web server or local development environment such as XAMPP

## Installation

Clone the repository:

```bash
git clone https://github.com/mehdivx/store-system.git
cd store-system
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database credentials in `.env`, then run:

```bash
php artisan migrate
```

Build frontend assets:

```bash
npm run build
```

Start the development server:

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

## Testing

Run the automated test suite:

```bash
php artisan test
```

## Project Status

This project is under active development. Features, improvements, and security enhancements may be added over time.

## License

All rights reserved unless otherwise specified.
