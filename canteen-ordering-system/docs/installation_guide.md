# 📘 Simple Installation Guide

## University Canteen Ordering System - Quick Setup

---

## 1️⃣ Required Software

You need these installed on your server/computer:

- **Apache** (Web Server)
- **PHP 7.4+** (Programming Language)
- **MySQL 8.0+** (Database)

**Install on Ubuntu/Linux:**
```bash
sudo apt update
sudo apt install apache2 php php-mysql mysql-server -y
```

---

## 2️⃣ Upload Project Files

1. Download project from GitHub
2. Extract to: `/var/www/html/canteen`
```bash
cd /var/www/html
unzip canteen-ordering-system.zip
```

---

## 3️⃣ Create Database

**Login to MySQL:**
```bash
sudo mysql -u root -p
```

**Run these commands:**
```sql
CREATE DATABASE canteen_db;
CREATE USER 'canteen_user'@'localhost' IDENTIFIED BY 'canteen123';
GRANT ALL PRIVILEGES ON canteen_db.* TO 'canteen_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 4️⃣ Import SQL File
```bash
sudo mysql -u canteen_user -p canteen_db < database/schema.sql
```

**Enter password when asked:** `canteen123`

---

## 5️⃣ Configure System

Create `config.php` file in project root:
```php
<?php
// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'canteen_user');
define('DB_PASS', 'canteen123');
define('DB_NAME', 'canteen_db');

// Website URL
define('SITE_URL', 'http://localhost/canteen');

// Student Email Domain
define('ALLOWED_EMAIL_DOMAIN', '@stu.kln.ac.lk');
?>
```

---

## 6️⃣ Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/html/canteen
sudo chmod -R 755 /var/www/html/canteen
sudo chmod 777 /var/www/html/canteen/uploads
```

---

## 7️⃣ Default Login Credentials

### 🔐 Admin Login:
- **Email:** `admin@kln.ac.lk`
- **Password:** `admin123`

### 👨‍🍳 Staff Login:
- **Email:** `staff@kln.ac.lk`
- **Password:** `admin123`

### 👨‍🎓 Students:
- Must register with university email (@stu.kln.ac.lk)
- Self-registration through website

---

## 8️⃣ Access System

Open browser and go to:
```
http://localhost/canteen
```

---

## 9️⃣ Setup Automatic Tasks (Optional)

For PIN reset and order migration:
```bash
sudo crontab -e
```

Add these lines:
```cron
0 0 * * * /usr/bin/php /var/www/html/canteen/cron/reset_pins.php
59 23 * * * /usr/bin/php /var/www/html/canteen/cron/migrate_uncollected.php
```

---

## ✅ That's It!

Your system is ready to use.

**Quick Test:**
1. Login as admin (admin@kln.ac.lk / admin123)
2. Login as staff (staff@kln.ac.lk / admin123)
3. Register as student with @stu.kln.ac.lk email

---

## 🆘 Problems?

**Database connection error:**
```bash
sudo systemctl start mysql
```

**Permission denied:**
```bash
sudo chmod -R 755 /var/www/html/canteen
```

**Page not found:**
```bash
sudo systemctl restart apache2
```

---

**END**