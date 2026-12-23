# Premium Camera Shop — Full-Stack E-Commerce Platform

A full-stack MVC e-commerce web application built with **PHP**, **MySQL**, and **RESTful APIs**, featuring **Stripe payment checkout**, **Google OAuth + JWT authentication**, **field-level encryption** for sensitive user/payment data, and an **Admin Dashboard**.

## Key Features
- **MVC Architecture**: Clean separation across `controllers/`, `models/`, `views/`, and JSON `api/` endpoints.
- **Authentication & Security**:
  - Email/password login + **Google OAuth** (`api/google_auth.php`, `api/google.php`)
  - **JWT** session handling
  - Field-level encryption helpers (`lib/EncryptionHelper.php`, `lib/PaymentEncryption.php`, `models/UserEncrypted.php`)
- **Checkout & Payments**:
  - **Stripe** payment integration (`api/stripe_payment.php`, `api/checkout.php`, `api/create_order.php`)
- **Admin Management Portal**:
  - Dashboard analytics (`api/admin_stats.php`, `views/admin/admin_dashboard.php`)
  - Order management, customer detail views, and product CRUD with image uploads (`upload.php`, `api/upload_image_sql.php`)

## Tech Stack
- **Backend**: PHP (PDO, MVC, REST API)
- **Database**: MySQL (`premium_camera_shop.sql`)
- **Integrations**: Stripe PHP SDK, Google Identity Services (OAuth 2.0)

## Local Setup

1. **Import Database**:
   ```bash
   mysql -u root -p -e "CREATE DATABASE premium_camera_shop;"
   mysql -u root -p premium_camera_shop < premium_camera_shop.sql
   ```
2. **Configure Environment & Encryption Key**:
   ```bash
   cp .env.example .env
   cp config/encryption_key.example.php config/encryption_key.php
   ```
   Fill in your MySQL credentials, JWT secret, Google OAuth Client ID, and Stripe test keys in `.env`, and set a strong 32-byte key in `config/encryption_key.php`.
3. **Install Stripe PHP SDK** (if using Composer):
   ```bash
   composer require stripe/stripe-php
   ```
4. **Serve Locally**:
   ```bash
   php -S localhost:8000
   ```
