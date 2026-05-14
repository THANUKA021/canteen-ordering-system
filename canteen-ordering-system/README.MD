# 🍽️ University Canteen Ordering System

A comprehensive web-based food ordering platform designed for multi-canteen university environments, featuring pin-based order collection, email verification, and flexible rice & curry customization.


## 📋 Features

### For Students
- ✅ Email-verified registration (@stu.kln.ac.lk domain)
- 🏫 Multi-canteen selection with real-time status
- 🍛 Advanced rice & curry ordering with multiple protein options
- 📱 Order tracking with unique daily PIN numbers
- 📧 Email confirmation and notifications
- 📊 Order history and analytics

### For Staff
- 🎛️ Easy canteen status management (Open/Close)
- 📝 Dynamic menu management (up to 1 hour before service)
- 📋 Real-time order queue with PIN verification
- ✅ Simple order completion workflow
- 📈 Daily reports and analytics

### For Administrators
- 👥 Staff account creation and management
- 🏢 Multiple canteen management
- 📊 System-wide analytics and reports
- 🔒 Complete access control

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 8.0 or MariaDB 10.5+
- Apache/Nginx web server
- Email server (SMTP)

### Installation

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/canteen-ordering-system.git
cd canteen-ordering-system
```

2. **Set up the database**
```bash
mysql -u root -p < database/schema.sql
```

3. **Configure the system**
```bash
cp config.example.php config.php
# Edit config.php with your settings
```

4. **Set permissions**
```bash
chmod 755 -R .
chmod 777 uploads/
```

5. **Set up cron jobs**
```bash
crontab -e
# Add the cron jobs from installation guide
```

6. **Access the system**
```
http://localhost/canteen-ordering-system
```

## 📖 Documentation

- [Installation Guide](docs/installation_guide.md)
- [User Manual](docs/user_manual.md)
- [Complete Project Report](docs/project_report.pdf)

## 🛠️ Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap
- **Backend:** PHP 7.4+
- **Database:** MySQL 8.0
- **Email:** SMTP
- **Security:** Bcrypt password hashing, SQL injection prevention, XSS protection


## 🔐 Default Credentials

**Admin:**
- Username: `admin`
- Password: `admin@123`

**Staff Example:**
- Username: `staff0974`
- Password: `admin@123`

⚠️ **Important:** Change these credentials immediately after installation!

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.


## 🙏 Acknowledgments

- University Administration for project support
- Canteen staff for operational insights
- Students who participated in testing

---

**Note:** This system is designed specifically for university canteens. For production use, ensure proper security configurations and regular updates.
```

