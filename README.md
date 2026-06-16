# Gondar Agricultural Marketplace System (GAMS)

![GAMS Banner](https://images.unsplash.com/photo-1464226184884-fa280b87c399?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80)

## Overview
The **Gondar Agricultural Marketplace System (GAMS)** is a web-based platform designed to connect local farmers in the Gondar region directly with buyers. By eliminating traditional middlemen, GAMS ensures fair market prices for farmers, secure escrow-based transactions for buyers, and comprehensive administrative oversight for the regional agricultural office.

## 🚀 Key Features

* **Multi-Role Dashboards**: Tailored interfaces and secure routing for Farmers, Buyers, Regional Office Staff, and Administrators.
* **Escrow Financial System**: A secure wallet and ledger system where buyer funds are held in escrow until physical delivery is confirmed, protecting both parties.
* **Bilingual Support**: Dynamic translation engine supporting both English and Amharic, designed to be easily extensible.
* **USSD Simulator**: Built-in USSD access code (`*805#`) simulator allowing farmers to check prices and manage stock without internet access.
* **Agile Inventory Management**: Real-time stock tracking with multi-layered transaction guards to prevent negative inventory balances.
* **Admin Utilities**: Native PHP PDO database backup tools, bypassing shared-hosting terminal restrictions (e.g., InfinityFree).
* **Automated Email Notifications**: Integrated with PHPMailer for secure SMTP email delivery (OTP, order confirmations, etc.).

## 💻 Tech Stack
* **Backend**: Custom MVC Architecture built on raw PHP 8+
* **Database**: MySQL (PDO Prepared Statements)
* **Frontend**: Vanilla HTML5, CSS3 (Custom Premium CSS Variables & Glassmorphism), and Javascript
* **Integrations**: Chapa Payment Gateway (for wallet deposits), PHPMailer
* **Hosting Compatibility**: Designed for shared hosting environments like InfinityFree and Hostinger.

---

## 🛠️ Local Installation Guide

### Prerequisites
* A local server environment like XAMPP or WAMP (PHP 8.0+ recommended)
* Composer (for installing PHP dependencies like PHPMailer)
* MySQL Database

### Step 1: Clone the Repository
```bash
git clone https://github.com/Abel-Berhane-web/GAMS.git
cd GAMS
```

### Step 2: Install Dependencies
Because the `vendor` folder is ignored by git, you must install the dependencies (PHPMailer):
```bash
composer install
```

### Step 3: Database Setup
1. Open phpMyAdmin and create a new database named `gams_db`.
2. Import the database schema from the `/sql/schema.sql` file (or use the provided `gams_db.sql` dump if you have one).

### Step 4: Configuration
The repository includes safe template files. You must duplicate them to create your local config files:

1. **Database Config:**
   Copy `config/database.example.php` to `config/database.php` and update it with your local MySQL credentials.
   ```php
   // config/database.php
   return [
       'host' => 'localhost',
       'port' => 3306,
       'database' => 'gams_db',
       'username' => 'root',
       'password' => '',
       'charset' => 'utf8mb4',
   ];
   ```

2. **App Config:**
   Copy `config/app.example.php` to `config/app.php` and add your Chapa keys and SMTP Gmail passwords.
   *(Note: `app.php` dynamically detects if you are on localhost or a live server to prevent URL routing errors!)*

### Step 5: Run the Application
Start your local server (WAMP/XAMPP) and navigate to `http://localhost/GAMS` in your browser.

---

## 🌍 Production Deployment (InfinityFree)

GAMS is explicitly optimized for free shared hosting platforms like InfinityFree.

1. Create a MySQL database in your InfinityFree vPanel and import your local database.
2. Upload all files via FileZilla to your `htdocs` directory (excluding `.git` and test scripts).
3. Update `config/database.php` with your InfinityFree `sqlXXX.infinityfree.com` credentials.
4. **Cookie Protection Bypass**: GAMS includes a smart JavaScript snippet in `views/partials/head.php` and dynamic URL detection in `config/app.php` to automatically handle InfinityFree's `TestCookie-nginx-module` without breaking form POST requests.

## 🛡️ Security Features
* **CSRF Protection**: Native CSRF token generation and validation required on all state-changing `POST` requests.
* **SQL Injection Prevention**: 100% PDO Prepared statements for database queries.
* **Escrow Auditing**: Double-entry ledger system prevents wallet tampering.
* **Sanitized Configurations**: Critical credentials (`app.php`, `database.php`) are strictly `.gitignore`'d. 

---

## ⚖️ Legal & Licensing (All Rights Reserved)
> [!WARNING]
> **No License Granted for Copying or Use**
> 
> This repository is published strictly for public viewing and portfolio representation. **You have no legal right to download, clone, fork, modify, or use this source code for any purpose.** 
> 
> If you wish to obtain permission to download, test, or use this software, you **must contact the author directly**. Unauthorized use or downloading constitutes copyright infringement.
>
> 📩 **Contact for Permissions:** [https://t.me/abel_be27](https://t.me/abel_be27)
> 
> Please read the [LICENSE](LICENSE) file for the full legal Terms of Use.

## 👨‍💻 Author
**Abel Berhane**
