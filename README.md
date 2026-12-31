# 🛍️ Akij Jute Shop

A POS and e-commerce web app for selling jute products online and at the shop counter.

## ✨ Features

### 👤 Customer
- 🔍 Product search and category filter
- 📄 Product details page
- 🛒 AJAX add to cart
- 💳 Online payment with SSLCommerz
- 🧾 Order history and PDF invoices

### 🔐 Admin
- 📊 Sales dashboard and PDF report
- 📦 Product and category management
- ⚠️ Low stock list
- 💵 Counter sale (POS) with printable receipt

## 🧰 Tech Stack

🐘 PHP 8.1+ · 🔴 Laravel 10 · 🗄️ MySQL · 🎨 Bootstrap 5 · ⚡ jQuery AJAX · 📕 DomPDF

## 🏗️ Architecture

```mermaid
flowchart LR
    U[👤 Browser] --> R[🚦 Routes]
    R --> C[🎮 Controllers]
    C --> M[📦 Models]
    M --> D[(🗄️ MySQL)]
    C --> V[🖼️ Blade Views]
    V --> U
    C <--> S[💳 SSLCommerz]
    C --> P[📕 PDF]
```

## 📁 Project Structure

```
app/Http/Controllers/   Shop, Admin and PDF logic
app/Models/             Product, Category, Order, OrderItem, User
database/migrations/    Database tables
database/seeders/       Demo products and admin user
resources/views/        Blade pages (admin/ and pdf/)
routes/web.php          All URLs
public/products/        Product pictures
```
## Screenshots

### Shop
![Shop page](screenshots/1-shop.png)

### Product Details
![Product details page](screenshots/2-product.png)

### Cart and Checkout
![Cart and checkout page](screenshots/3-cart.png)

### Admin Dashboard
![Admin dashboard](screenshots/4-admin-dashboard.png)

### Product Management
![Admin products page](screenshots/5-admin-products.png)

### Counter Sale (POS)
![Counter sale page](screenshots/6-counter-sale.png)
## 🚀 Run the Project

```bash
git clone <your-repo-url>
cd akij-jute-shop
composer install
cp .env.example .env
php artisan key:generate
```

⚙️ Create a MySQL database, then update `.env`:

```
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Dhaka
DB_DATABASE=akij_jute_shop
DB_USERNAME=root
DB_PASSWORD=
SSLC_STORE_ID=your_store_id
SSLC_STORE_PASSWORD=your_store_password
SSLC_SANDBOX=true
```

```bash
php artisan migrate --seed
php artisan serve
```

🌐 Open `http://127.0.0.1:8000`
