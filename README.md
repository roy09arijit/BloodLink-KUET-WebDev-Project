# 🩸 BloodLink KUET

> *A hyperlocal blood donor finder for the KUET community*

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=flat&logo=mysql)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-crimson.svg)](LICENSE)

**BloodLink KUET** is a hyperlocal blood donor management platform built for the Khulna University of Engineering & Technology (KUET) community. It enables students and staff to register as donors and allows anyone in need to instantly find a compatible donor nearby.

---

## ✨ Features

- 🔍 **Smart Search** — Filter donors by blood group and area in real time
- 🩸 **Donor Directory** — Full public donor listing with contact info
- 🏥 **Hospital Directory** — Nearby hospitals and blood banks with blood bank status
- 📝 **Self-Registration** — Anyone can register as a donor with validation
- 🔒 **Admin Panel** — Secure login with session + "Remember Me" cookie
- 🛠️ **Full CRUD** — Admins can add, edit, delete donors, hospitals, and areas
- 📊 **Dashboard** — Blood group breakdown with stats overview
- 📱 **Responsive** — Mobile-first design with Bootstrap 5

---

## 📁 Project Structure

```
BloodLink/
├── index.php              # Home + hero search form
├── search.php             # Donor search results
├── donors.php             # Full donor directory
├── hospitals.php          # Hospital & blood bank listing
├── register.php           # Donor self-registration
├── login.php              # Admin login (session + cookie)
├── logout.php             # Session destroy
├── admin/
│   ├── dashboard.php      # Admin overview + stats
│   ├── manage_donors.php  # CRUD donors
│   ├── manage_hospitals.php # CRUD hospitals
│   └── manage_areas.php   # Manage KUET area zones
├── includes/
│   ├── db.php             # Database connection
│   ├── header.php         # Navbar + <head>
│   └── footer.php         # Footer + JS includes
├── assets/
│   ├── css/style.css      # Custom design system
│   ├── js/main.js         # Client-side JavaScript
│   └── images/logo.png    # KUET logo
└── sql/
    └── bloodlink.sql      # Full DB schema + seed data
```

---

## 🚀 Quick Start (XAMPP)

### 1. Prerequisites
- [XAMPP](https://www.apachefriends.org/) with Apache + MySQL
- PHP 7.4+ (8.x recommended)

### 2. Setup

```bash
# Clone the repository into your XAMPP htdocs folder
git clone https://github.com/roy09arijit/BloodLink.git C:/xampp/htdocs/BloodLink
```

### 3. Database
1. Start **Apache** and **MySQL** in XAMPP Control Panel
2. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
3. Click **Import** → select `sql/bloodlink.sql` → click **Go**

### 4. Run
Open your browser and navigate to:
```
http://localhost/BloodLink/
```

---

## 🗄️ Database Schema

| Table | Purpose |
|-------|---------|
| `donors` | Registered blood donors with contact info and availability |
| `hospitals` | Hospital and blood bank directory |
| `areas` | KUET area/zone list |
| `admins` | Admin credentials (bcrypt hashed passwords) |

---

## 🔐 Admin Access

| Field | Value |
|-------|-------|
| URL | `http://localhost/BloodLink/login.php` |
| Username | `admin` |
| Password | `admin123` |

> ⚠️ **Change the admin password before deploying to production!**

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x (MySQLi, Sessions, Cookies) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| UI Framework | Bootstrap 5.3 |
| Icons | Tabler Icons |
| Fonts | Inter (Google Fonts) |

---

## 📸 Screenshots

> *Coming soon*

---

## 📜 License

This project is licensed under the [MIT License](LICENSE).

---

## 👨‍💻 Author

**Roy09 Arijit**  
KUET Community Project · 2026

> *"Reduced emergency blood-finding time from hours to seconds."*
