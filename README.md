# 📖 Online Bookstore — PHP & MySQL E-Commerce Web App

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-PHPMailer%20%26%20Stripe-885630?logo=composer&logoColor=white)

A full-stack digital e-commerce bookstore built with **PHP (PDO)**, **MySQL/MariaDB**, and **Bootstrap**, featuring a customer storefront, shopping cart & wishlist, instant ZIP/PDF book downloads after checkout, PHPMailer contact form, and a complete Admin Panel.

> **Looking for the microservices version?** Check out [bookstore-cloud](https://github.com/tahasammoury/bookstore-cloud) for the containerized 5-microservice + Docker Compose evolution of this project.

---

## Features

### Customer Storefront
- **Catalog & Search:** Browse featured books, filter by category, and search by keyword
- **Authentication:** Secure user registration, login, and logout with `password_hash()` / `password_verify()`
- **Shopping Cart & Wishlist:** Add/remove books, adjust quantities, save favorites to a wishlist
- **Checkout & Instant Download:** Complete checkout and automatically receive purchased book PDFs bundled as a ZIP archive (`download.php`)
- **Order History:** View past orders under the user account dropdown
- **Contact Form:** Send inquiries via SMTP using PHPMailer (`mail.php`)

### Admin Panel (`/admin-panel`)
- **Dashboard Overview:** Live counts of books, categories, admins, and order statistics
- **Products Management:** Create books (with cover image & PDF upload), toggle active/inactive status, and delete products
- **Categories Management:** Create, update, and delete book categories
- **Admin Management:** View and create administrator accounts
- **Order Statistics:** Track orders and revenue metrics (`orders-statistics.php`)

---

## Tech Stack

- **Backend:** PHP 8+, PDO (MySQL/MariaDB), `ZipArchive`
- **Frontend:** HTML5, CSS3, Bootstrap, Font Awesome, Google Fonts (`Poppins`)
- **Packages (Composer):** `phpmailer/phpmailer`, `stripe/stripe-php`
- **Database:** MySQL / MariaDB (`bookstore.sql` with 7 tables: `admins`, `users`, `categories`, `products`, `cart`, `wishlist`, `orders`)

---

## Project Structure

```text
bookstore/
├── admin-panel/             # Admin dashboard (admins, categories, products, orders stats)
├── auth/                    # Customer login, register, logout
├── books/                   # Downloadable digital book PDFs
├── categories/              # Category listing & single-category view
├── config/
│   └── config.php           # PDO database connection & URL constants
├── css/                     # Custom stylesheets
├── images/                  # Book covers & category images
├── includes/                # Shared header & footer templates
├── shopping/                # Product detail, cart, wishlist, checkout & charge
├── users/                   # Customer order history
├── bookstore.sql            # Full database schema & seed data
├── composer.json            # PHP dependencies (PHPMailer & Stripe SDK)
├── download.php             # Bundles purchased book PDFs into a ZIP download
├── mail.php                 # PHPMailer SMTP contact form handler
├── index.php                # Storefront homepage
├── search.php               # Book search results
└── 4 - Project Report Group 8.docx  # Project documentation & report
```

---

## Getting Started (XAMPP / Local Setup)

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL/MariaDB + PHP 8+)
- [Composer](https://getcomposer.org/) (to install `vendor/` dependencies)
- PHP `zip` extension enabled in `php.ini` (`extension=zip`) for `download.php`

### Step-by-Step Setup

1. **Clone into your web server root** (e.g., `C:\xampp\htdocs\bookstore`)
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/tahasammoury/bookstore.git
   cd bookstore
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create and import the database**
   - Start **Apache** and **MySQL** in the XAMPP Control Panel.
   - Open phpMyAdmin at http://localhost/phpmyadmin.
   - Create a database named `bookstore`.
   - Import `bookstore.sql` into the `bookstore` database.

4. **Configure database, URLs, and optional credentials**
   - Check `config/config.php` to ensure `$host`, `$dbname`, `$user`, `$pass`, and `APPURL` match your local path (default: `http://localhost/bookstore`).
   - *(Optional)* For SMTP contact emails in `mail.php`, set `SMTP_USER` and `SMTP_PASS` environment variables (or configure your own SMTP credentials locally — never commit secrets).
   - *(Optional)* For Stripe payments, set `STRIPE_SECRET_KEY`.

5. **Open the app**
   - **Storefront:** http://localhost/bookstore
   - **Admin Panel:** http://localhost/bookstore/admin-panel
