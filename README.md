# Ultraman Cinema Store

PHP + MySQL e-commerce project for Ultraman movie merchandise and cinema tickets (GCS, TGV, Dadi Cinema).

## Requirements

- PHP 8.0+
- MySQL 5.7+ / MariaDB
- XAMPP, WAMP, or similar local server

## Setup

1. **Do NOT double-click `index.php`** — it must run through XAMPP in the browser.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Put the project in `C:\xampp\htdocs\final-project` (or use the junction already created).
4. Open **`http://localhost/final-project/install.php`** once to create the database.
5. Then open **`http://localhost/final-project/index.php`**
6. Edit `config/database.php` if your MySQL password is not empty.
7. Add product images to `image/productImage/`

## Default Admin Login

- **Email:** admin@admin.com
- **Password:** admin123

## Project Structure

| Area | Pages |
|------|-------|
| Auth | login-form.php, register-form.php, logout.php |
| User | index.php, product.php, checkout.php, profile.php, profile-edit.php, change-password.php |
| Admin | admin/dashboard.php, manage-user*.php, manage-product*.php, manage-order.php |
| Footer | about.php, contact.php, privacyPolicy.php, terms-of-use.php, shipping-policy.php |

## Features

- User registration & login with role-based access (user / admin)
- Browse products by era (GCS, TGV, Dadi Cinema) and category (Top, Bottom, Accessories)
- Product reviews (bad / medium / good)
- Checkout with shipping fee (RM 10) and payment method selection
- User profile & order history
- Admin dashboard with user, product, and order management
