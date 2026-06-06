# 👑 India Kesar - Local Testing & Deployment Guide

This guide explains how to set up, run, and test the **Next.js Static Frontend** and the **Laravel PHP API Backend** together on your local machine, and how to transition to your Hostinger production server when ready...

---

## 🛠️ Step 1: Local Backend Setup (Laravel API)

Go to your API project directory: `C:\Users\khand\.gemini\antigravity\scratch\indiakesar-api`

### 1. Install PHP & Composer

Ensure you have **PHP 8.2+** and **Composer** installed on your system.

### 2. Install Project Dependencies

Open your terminal in the `indiakesar-api` folder and run:

```bash
composer install
```

### 3. Setup Local Environment File

Copy the example environment file to `.env`:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup a Local MySQL Database

1. Start your local MySQL server (using XAMPP, WAMP, or standalone MySQL).
2. Create an empty database named `indiakesar`.
3. Open the newly created `.env` file in the API folder and update the database configuration:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=indiakesar
   DB_USERNAME=root
   DB_PASSWORD=your_local_mysql_password
   ```

### 6. Run Migrations & Seed the Database

Run migrations to build the tables (`products`, `gallery_items`, `admins`, `orders`) and seed initial saffron products and the default admin user:

```bash
php artisan migrate --seed
```

> **Default Seeded Admin Credentials:**
>
> - **Email:** `admin@indiakesar.com`
> - **Password:** `AdminPassword123!`

### 7. Run the Laravel Local Server

```bash
php artisan serve
```

This starts your API backend server at **`http://127.0.0.1:8000`**. Keep this terminal window open.

---

## 💻 Step 2: Local Frontend Setup (Next.js)

Go to your Frontend project directory: `C:\Users\khand\.gemini\antigravity\scratch\indiakesar-headless`

### 1. Install Node Dependencies

Open a second terminal window in the `indiakesar-headless` folder and run:

```bash
pnpm install
# or: npm install
```

### 2. Configure Environment Variables

Create a file named `.env.local` in the root of `indiakesar-headless` and add the following parameters:

```env
# 💳 Razorpay Test Key
NEXT_PUBLIC_RAZORPAY_KEY_ID=rzp_test_your_razorpay_key_id

# 🔗 Local Backend API Connection Override
NEXT_PUBLIC_API_URL=http://127.0.0.1:8000
```

_(Our custom API interceptor in `CartContext.tsx` reads `NEXT_PUBLIC_API_URL` and routes all relative frontend `/api/_`fetch calls directly to your local Laravel server at`http://127.0.0.1:8000/api/*`.)\*

### 3. Start the Next.js Dev Server

```bash
pnpm dev
# or: npm run dev
```

This starts the local storefront website at **`http://localhost:3000`**.

---

## 🧪 Step 3: Local Testing Checklist

Open **`http://localhost:3000`** in your browser and verify the following operations:

### 1. Saffron Products Catalog

- Visit the **Our Products** page.
- The catalog will dynamically query your local Laravel database via `GET /api/products` and list the two seeded products (1g and 5g Saffron jars).

### 2. Premium Image Gallery

- Visit the **Our Gallery** page.
- It queries `GET /api/gallery` to render processing images.

### 3. Contact Form & Map Verification

- Visit the **Contact US** page.
- **Form validation:** Try submitting the form empty or with short texts. You will see specific, red validation highlights for fields (e.g. email checks, character lengths). Correcting the fields will remove the warnings immediately.
- **Embedded Map:** Confirm that a styled, grayscale Google Map centered at your Pampore processing office (`Namlabal, Pampore`) is rendered beautifully. Hovering over it will bring back full color!

### 4. Admin Management Dashboard (`/ik-admin`)

- Navigate to **`http://localhost:3000/ik-admin`**.
- Sign in using the seeded admin credentials:
  - **Email:** `admin@indiakesar.com`
  - **Password:** `AdminPassword123!`
- **Products CRUD:** Add a new test saffron jar, edit prices/images, or delete a product. Verify that changes instantly reflect on the public products catalog page.
- **Gallery CRUD:** Add or edit items and check they update in the gallery.
- **Orders View:** Track incoming captured payments and update their processing states (e.g. `paid`, `shipped`, `delivered`).

### 5. Shopping Cart & Razorpay Payments

- Add Saffron products to your cart.
- Open the cart drawer, click **Proceed To Checkout**, fill out the shipping address, and click **Confirm & Pay Now**.
- The Razorpay checkout dialog will open (prefilled with your details). You can test payments using Razorpay's test modes.

---

## 🚀 Step 4: Deploying to Hostinger (No Code Changes Needed!)

When you are ready to launch, follow these easy steps. **You do not need to change the code** because we set it up to auto-adapt.

### 1. Build and Export the Frontend

In `indiakesar-headless`, compile and export your Next.js application to static HTML files:

```bash
pnpm build
```

This will compile all React pages and output them into the `/out` directory.

### 2. Upload Frontend Static Files

Log into your Hostinger File Manager and upload the contents of the `/out` directory directly to the main `public_html` directory of your website.

### 3. Upload Laravel API Files

Upload the entire `indiakesar-api` project folder to Hostinger. For security, it is best to put the code outside or parallel to the `public_html` directory, and point the API entry points appropriately.

- Hostinger offers automated Git deployment or FTP uploads.
- Rename or upload the Laravel files.

### 4. Route API Traffic using `.htaccess`

To ensure that `/api/...` calls made by the static front-end are routed to your Laravel PHP API, place the `hostinger.htaccess` file (found in your `indiakesar-api` root) inside the main `public_html/` folder. It will route all `/api/*` requests to Laravel's index entry point.

### 5. Configure Hostinger Database & Mail

In Hostinger, create a MySQL database and user. Edit the `.env` file of your deployed Laravel API backend:

```env
# 💳 Production Razorpay (Retrieve live keys)
RAZORPAY_KEY_ID=rzp_live_your_live_key
RAZORPAY_KEY_SECRET=your_live_secret
RAZORPAY_WEBHOOK_SECRET=your_live_webhook_secret

# 🗄️ Hostinger MySQL DB Details
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=u123456_indiakesar
DB_USERNAME=u123456_kesar_user
DB_PASSWORD=your_secure_db_password

# 📧 Hostinger / GoDaddy SMTP Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=info@indiakesar.com
MAIL_PASSWORD=your_godaddy_or_hostinger_email_password
MAIL_ENCRYPTION=ssl
```

Run database migrations on Hostinger (either via SSH terminal or PHP scripts) to build tables in your live database, and you are ready to sell!
