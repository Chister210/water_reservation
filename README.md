# 💧 AquaPure Water Reservation System

A complete web-based water delivery reservation and management system with real-time notifications.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?logo=mysql)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)

---

## ✨ Features

### 👤 User Features
- 🔐 User registration and authentication
- 💧 Browse water products and services
- 📋 Create and manage reservations
- 📊 View reservation history and status
- 🔔 Real-time notifications
- 💬 Submit feedback
- 📞 Contact support

### 👨‍💼 Admin Features
- 📊 Comprehensive dashboard with statistics
- 📋 Manage all reservations (approve/reject/complete)
- 👥 View and manage users
- 💧 Product management
- 💬 View customer feedback
- 📈 Generate reports (daily, weekly, monthly)
- 🔔 Real-time notification system
- ⚙️ System settings

### 🔔 Notification System
- Bidirectional notifications (admin ↔ user)
- Auto-refresh every 30 seconds
- Mark as read (single or all)
- Notification triggers:
  - New reservation created
  - Reservation status updated
  - New feedback submitted
  - Custom admin messages

---

## 🚀 Quick Start

### Prerequisites
- XAMPP (or LAMP/WAMP/MAMP)
- PHP 7.4+
- MySQL 5.7+
- Modern web browser

### Installation (3 Simple Steps)

#### 1️⃣ Copy Files
```bash
# Copy the water_reservation folder to htdocs
# Windows: C:\xampp\htdocs\water_reservation\
# Mac: /Applications/XAMPP/htdocs/water_reservation/
# Linux: /opt/lampp/htdocs/water_reservation/
```

#### 2️⃣ Import Database
```bash
# Via phpMyAdmin:
# 1. Go to http://localhost/phpmyadmin
# 2. Create database: water_reservation_db
# 3. Import: sql/water_reservation_db.sql

# OR via command line:
mysql -u root -e "CREATE DATABASE water_reservation_db;"
mysql -u root water_reservation_db < sql/water_reservation_db.sql
```

#### 3️⃣ Start XAMPP & Access
```bash
# Start Apache and MySQL in XAMPP Control Panel
# Open browser: http://localhost/water_reservation/
```

---

## 📖 Detailed Setup Guide

For complete step-by-step instructions, see **[SETUP_GUIDE.md](SETUP_GUIDE.md)**

The detailed guide covers:
- ✅ Installing XAMPP on Windows/Mac/Linux
- ✅ Database configuration
- ✅ Accessing from other devices
- ✅ Security setup
- ✅ Troubleshooting
- ✅ Production deployment

---

## 🔑 Default Credentials

### Admin Access
- **URL:** `http://localhost/water_reservation/admin/login.html`
- **Username:** `admin`
- **Password:** `admin123`

### User Access
- **URL:** `http://localhost/water_reservation/pages/login.html`
- **Create new account** or use test account (if available)

⚠️ **IMPORTANT:** Change admin password immediately after first login!

---

## 📁 Project Structure

```
water_reservation/
├── admin/                  # Admin panel
│   ├── dashboard.html     # Admin dashboard
│   ├── reservations.html  # Manage reservations
│   ├── users.html         # User management
│   ├── products.html      # Product management
│   ├── feedback.html      # Customer feedback
│   ├── reports.html       # Generate reports
│   └── settings.html      # System settings
├── css/                   # Stylesheets
├── js/                    # JavaScript files
│   ├── notifications.js   # User notifications
│   └── admin-notifications.js
├── pages/                 # Public pages
│   ├── login.html
│   ├── signup.html
│   └── about.html
├── php/                   # Backend API
│   ├── config.php        # 🔧 Database config
│   ├── login.php
│   ├── signup.php
│   ├── reservations.php
│   ├── notifications.php
│   ├── feedback.php
│   └── ...
├── sql/                   # Database
│   └── water_reservation_db.sql
├── user/                  # User dashboard
│   └── dashboard.html
├── index.html            # Homepage
├── README.md             # This file
└── SETUP_GUIDE.md        # Detailed setup guide
```

---

## 🗄️ Database Schema

### Main Tables

**users**
- User accounts and profiles
- Fields: id, full_name, email, password, phone, address, etc.

**admin_users**
- Admin accounts
- Fields: id, username, password, email, created_at

**reservations**
- Water delivery orders
- Fields: id, user_id, service, quantity, status, delivery_date, etc.

**notifications**
- System notifications
- Fields: id, user_id, admin_id, type, title, message, is_read, created_at

**feedback**
- Customer feedback
- Fields: id, user_id, name, email, rating, category, message, created_at

**products**
- Water products/services
- Fields: id, name, description, price, stock, image, status

**system_settings**
- Application settings
- Fields: id, setting_key, setting_value, updated_at

---

## 🛠️ Configuration

### Database Connection

Edit `php/config.php`:

```php
define('DB_HOST', 'localhost');    // Database host
define('DB_USER', 'root');         // Database username
define('DB_PASS', '');             // Database password
define('DB_NAME', 'water_reservation_db');
```

### Accessing from Other Devices

1. Find your computer's IP address:
   ```bash
   # Windows
   ipconfig
   
   # Mac/Linux
   ifconfig
   ```

2. Open firewall port 80 for Apache

3. Access from other devices:
   ```
   http://YOUR_IP_ADDRESS/water_reservation/
   ```

---

## 🔄 API Endpoints

### User Endpoints
```
POST /php/signup.php          - User registration
POST /php/login.php           - User login
GET  /php/user_dashboard.php  - Get user data
POST /php/reservations.php    - Create reservation
GET  /php/reservations.php    - Get reservations
POST /php/feedback.php        - Submit feedback
```

### Admin Endpoints
```
POST /php/admin_login.php           - Admin login
GET  /php/admin_dashboard.php       - Dashboard stats
GET  /php/admin_reservations.php    - Get reservations
PUT  /php/admin_reservations.php    - Update status
GET  /php/admin_reports.php         - Generate reports
GET  /php/users.php                 - Get users list
```

### Notification Endpoints
```
GET    /php/notifications.php       - Fetch notifications
POST   /php/notifications.php       - Create notification
PUT    /php/notifications.php       - Mark as read
DELETE /php/notifications.php       - Delete notification
```

---

## 🔒 Security Features

- ✅ Password hashing (bcrypt)
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection
- ✅ Session management
- ✅ Input validation and sanitization
- ✅ Secure admin authentication

---

## 🧪 Testing

### Test Checklist

**User Side:**
- [ ] Sign up new account
- [ ] Login
- [ ] View products
- [ ] Create reservation
- [ ] View reservation history
- [ ] Receive notifications
- [ ] Submit feedback

**Admin Side:**
- [ ] Admin login
- [ ] View dashboard statistics
- [ ] Manage reservations
- [ ] Update reservation status
- [ ] View users
- [ ] View feedback
- [ ] Generate reports
- [ ] Receive notifications

---

## 🐛 Troubleshooting

### Common Issues

**Problem:** Database connection failed
**Solution:** 
- Check XAMPP MySQL is running
- Verify database name and credentials in `config.php`

**Problem:** 404 Not Found
**Solution:** 
- Verify files are in `htdocs/water_reservation/`
- Check Apache is running

**Problem:** Port 80 in use
**Solution:** 
- Stop conflicting services (Skype, IIS)
- OR change Apache port to 8080

**Problem:** Can't access from another device
**Solution:** 
- Check firewall settings
- Verify both devices on same network
- Use correct IP address

For more troubleshooting, see [SETUP_GUIDE.md](SETUP_GUIDE.md)

---

## 📊 System Requirements

### Minimum Requirements
- **Server:** Apache 2.4+
- **PHP:** 7.4+
- **MySQL:** 5.7+
- **RAM:** 512MB
- **Storage:** 100MB

### Recommended Requirements
- **Server:** Apache 2.4+
- **PHP:** 8.0+
- **MySQL:** 8.0+
- **RAM:** 1GB+
- **Storage:** 500MB+

---

## 🚀 Performance Tips

1. **Enable PHP OPcache** for better performance
2. **Use production MySQL settings** for better database performance
3. **Enable gzip compression** in Apache
4. **Optimize images** before uploading
5. **Regular database maintenance** (optimize tables)
6. **Set up cron jobs** for cleanup tasks

---

## 🔄 Backup & Maintenance

### Database Backup
```bash
# Export database
mysqldump -u root water_reservation_db > backup_$(date +%Y%m%d).sql

# Restore database
mysql -u root water_reservation_db < backup_20250107.sql
```

### File Backup
- Backup `water_reservation/` folder regularly
- Keep copies of `php/config.php` safely

---

## 📱 Browser Support

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Opera 76+

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

---

## 📝 License

This project is licensed under the MIT License.

---

## 📧 Support

For issues, questions, or suggestions:
- Create an issue in the repository
- Contact the development team

---

## 🎯 Roadmap

### Planned Features
- [ ] Email notifications
- [ ] SMS notifications
- [ ] Payment gateway integration
- [ ] Multiple delivery addresses
- [ ] Mobile app (iOS/Android)
- [ ] Customer reviews and ratings
- [ ] Loyalty points system
- [ ] Advanced analytics dashboard
- [ ] Multi-language support

---

## 🙏 Acknowledgments

Built with:
- PHP & MySQL
- HTML5, CSS3, JavaScript
- Font Awesome icons
- Modern responsive design

---

## 📅 Version History

**v1.0.0** (December 7, 2025)
- ✨ Initial release
- 🔔 Notification system
- 📊 Admin dashboard
- 💬 Feedback system
- 📈 Reports generation

---

## 💡 Tips

1. **Change default passwords** immediately
2. **Regular backups** are essential
3. **Monitor error logs** for issues
4. **Keep software updated** for security
5. **Test on staging** before production changes

---

**Made with ❤️ for efficient water delivery management**

**🌐 Get Started:** [SETUP_GUIDE.md](SETUP_GUIDE.md)
