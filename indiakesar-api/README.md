# 👑 India Kesar Company — Laravel PHP API

This is the migrated, secure, lightweight **Laravel PHP API backend** for the India Kesar saffron e-commerce website. It replaces all Next.js API routes and the Supabase PostgreSQL database to allow deployment on cost-effective, standard shared hosting plans like **Hostinger Single** (which do not support Node.js processes).

---

## 🏗️ Architecture Summary

- **Frontend**: Next.js static HTML/JS export (placed in Hostinger's `public_html` root).
- **Backend**: Laravel PHP API (placed in a subdirectory outside `public_html` for maximum security, with its `public/` folder contents or `.htaccess` routing inside `public_html`).
- **Database**: Hostinger MySQL (3 tables: admins, products, orders).
- **Mail**: Hostinger SMTP / GoDaddy SMTP / Resend.
- **Payments**: Razorpay (server-side order creation + secure HMAC-SHA256 webhook capture).

---

## 📂 Project Structure

```
indiakesar-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminAuthController.php     # JWT Login/Logout
│   │   │   ├── CheckoutController.php      # Razorpay order generation with price verification
│   │   │   ├── OrderController.php         # Admin order retrieval & updates
│   │   │   └── WebhookController.php       # Razorpay webhook verification & execution
│   │   └── Middleware/
│   │       └── VerifyAdminToken.php        # JWT Cookie Validation
│   ├── Mail/
│   │   ├── OrderReceiptMail.php            # Customer receipt mailable
│   │   └── AdminOrderNotificationMail.php  # Admin alert mailable
│   └── Models/
│       ├── Admin.php                       # Admin Model
│       ├── Product.php                     # Saffron Product Model
│       └── Order.php                       # Customer Order Model
├── bootstrap/
│   └── app.php                             # Middleware aliases & API route configurations
├── config/
│   ├── app.php                             # App config (JWT secret)
│   ├── cors.php                            # CORS settings
│   └── services.php                        # Razorpay & Resend credentials
├── database/
│   ├── migrations/                         # Migration schemas (admins, products, orders)
│   └── seeders/                            # Seeder for saffron products and admin user
├── resources/views/emails/
│   ├── order-receipt.blade.php             # Elegant customer receipt email view
│   └── admin-notification.blade.php        # Detailed admin alert email view
├── routes/
│   └── api.php                             # All backend API endpoints
├── .env.example                            # Configuration template
├── hostinger.htaccess                      # public_html routing rules bridge
└── composer.json                           # Dependencies (Razorpay, Firebase JWT)
```

---

## 🚀 Setup & Local Verification

### Requirements
- **PHP 8.2+**
- **Composer**
- **MySQL 8.0+**

### Local Installation Steps
1. Navigate to the API project directory:
   ```bash
   cd C:\Users\khand\.gemini\antigravity\scratch\indiakesar-api
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Create your `.env` configuration file:
   ```bash
   cp .env.example .env
   ```
4. Generate the Laravel application key:
   ```bash
   php artisan key:generate
   ```
5. Open `.env` and configure:
   - **Database**: Set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` to your local MySQL database.
   - **Razorpay**: Enter your Razorpay credentials.
   - **JWT**: Set a secure `JWT_SECRET` (minimum 32-character string).
   - **Mail**: Set your SMTP mail details.
6. Run migrations to create database tables:
   ```bash
   php artisan migrate
   ```
7. Seed the database with the core Saffron products and default admin account:
   ```bash
   php artisan db:seed
   ```
   *Note: This creates the default admin `admin@indiakesar.com` with the password `AdminPassword123!`.*
8. Start the local server:
   ```bash
   php artisan serve
   ```
   Your API will now be running at `http://localhost:8000`.

---

## ☁️ Hostinger Shared Hosting Deployment

Deploying Laravel on Hostinger shared hosting without SSH or complex setups is straightforward. Follow these steps:

### Step 1: Upload the Backend Code
1. Compress your entire `indiakesar-api` folder into a `.zip` file (exclude the `vendor/` and `.env` folders if you prefer, but you will need to run composer install or upload the `vendor` folder).
2. Log into your **Hostinger hPanel**.
3. Go to **Files -> File Manager**.
4. Create a folder named `indiakesar-api` in your user root folder (i.e., **above/outside** `public_html`).
5. Upload the `.zip` file here and extract it.

### Step 2: Configure Database
1. Go to **Databases -> MySQL Databases** in hPanel.
2. Create a new database and a database user. Note down the details.
3. Open `phpMyAdmin` from hPanel and select your new database.
4. Import the three migrations, or run them locally and export your local MySQL database, then import it directly into Hostinger phpMyAdmin.
5. In phpMyAdmin, verify that:
   - The `admins` table has your admin record.
   - The `products` table has the seeded `saffron-1-gram` and `saffron-5-gram` rows.

### Step 3: Configure Environment Variables
1. In the File Manager, open the `indiakesar-api` folder.
2. Create a new file named `.env`.
3. Copy the contents of `.env.example` into `.env` and fill in:
   - `DB_HOST=127.0.0.1` (or local database host provided by Hostinger)
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (your Hostinger database credentials)
   - `JWT_SECRET` (generate a secure 32-character string)
   - `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`
   - `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS=info@indiakesar.com`

### Step 4: Configure the Public Web Root Bridge
1. Copy the contents of `indiakesar-api/public/index.php` and paste them into a new `index.php` inside the **main `public_html`** folder.
2. Edit the newly created `public_html/index.php` paths to point to the `indiakesar-api` folder outside `public_html`:
   ```php
   // Change:
   require __DIR__.'/../vendor/autoload.php';
   // To:
   require __DIR__.'/../indiakesar-api/vendor/autoload.php';

   // Change:
   $app = require_once __DIR__.'/../bootstrap/app.php';
   // To:
   $app = require_once __DIR__.'/../indiakesar-api/bootstrap/app.php';
   ```
3. Upload the `hostinger.htaccess` file as `.htaccess` inside the **main `public_html`** folder.
4. Copy the Next.js frontend static build files (from the Next.js `out/` folder) directly into the `public_html` folder.

### Step 5: Update Razorpay Dashboard Webhook
1. Go to your **Razorpay Dashboard**.
2. Navigate to **Settings -> Webhooks**.
3. Edit or add a new webhook URL pointed to:
   `https://indiakesar.com/api/webhooks/razorpay`
4. Select the events: `payment.captured` and `order.paid`.
5. Enter your webhook secret matching `RAZORPAY_WEBHOOK_SECRET` in `.env`.

---

## 🔒 Security Measures Included

- **Server-Side Pricing**: Prices are looked up directly from the database during checkout to prevent cart tampering.
- **HMAC Verification**: Webhooks verify the Razorpay signature securely using a timing-attack-resistant constant time comparison (`hash_equals`).
- **HttpOnly Cookie Auth**: Admin logins set a cryptographically secure, HttpOnly, SameSite JWT token cookie, protecting the dashboard from XSS and CSRF token thefts.
- **CSRF Whitelisting**: Razorpay callbacks are whitelisted from CSRF checks in `bootstrap/app.php` to prevent API endpoint errors during payment captures.
