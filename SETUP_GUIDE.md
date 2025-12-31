# 🚀 AquaPure Water Reservation System - Setup Guide

## 📋 Complete Step-by-Step Installation Guide

This guide will help you set up the AquaPure Water Reservation System on any device (Windows, Mac, or Linux).

---

## 🔧 Prerequisites

Before starting, make sure you have:

1. **XAMPP** (or equivalent LAMP/WAMP/MAMP stack)
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache Web Server

2. **Web Browser** (Chrome, Firefox, Edge, or Safari)

3. **Text Editor** (Optional - for configuration)
   - VS Code, Notepad++, or any text editor

---

## 📥 Step 1: Download and Install XAMPP

### Windows:
1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Run the installer (e.g., `xampp-windows-x64-8.2.12-0-VS16-installer.exe`)
3. Choose installation directory (default: `C:\xampp`)
4. Select components: Apache, MySQL, PHP (required), phpMyAdmin (recommended)
5. Complete the installation

### Mac:
1. Download XAMPP for Mac from: https://www.apachefriends.org/download.html
2. Open the downloaded `.dmg` file
3. Drag XAMPP to Applications folder
4. Installation path: `/Applications/XAMPP`

### Linux:
1. Download XAMPP for Linux from: https://www.apachefriends.org/download.html
2. Make installer executable: `chmod +x xampp-linux-*-installer.run`
3. Run installer: `sudo ./xampp-linux-*-installer.run`
4. Installation path: `/opt/lampp`

---

## 📂 Step 2: Copy Project Files

### Windows:
1. Copy the entire `water_reservation` folder
2. Paste it into: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\water_reservation\`

### Mac:
1. Copy the entire `water_reservation` folder
2. Paste it into: `/Applications/XAMPP/htdocs/`
3. Final path should be: `/Applications/XAMPP/htdocs/water_reservation/`

### Linux:
1. Copy the entire `water_reservation` folder
2. Paste it into: `/opt/lampp/htdocs/`
3. Final path should be: `/opt/lampp/htdocs/water_reservation/`

---

## 🚀 Step 3: Start XAMPP Services

### Windows:
1. Open **XAMPP Control Panel** (search for it in Start Menu)
2. Click **Start** button next to **Apache**
3. Click **Start** button next to **MySQL**
4. Both should show green "Running" status

### Mac:
1. Open XAMPP from Applications
2. Click **Start** on the XAMPP Manager
3. Click **Manage Servers** tab
4. Start **Apache Web Server** and **MySQL Database**

### Linux:
```bash
sudo /opt/lampp/lampp start
```

---

## 🗄️ Step 4: Import Database

### Method 1: Using phpMyAdmin (Recommended)

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on **New** in the left sidebar
4. Create a new database:
   - Database name: `water_reservation_db`
   - Collation: `utf8mb4_general_ci`
   - Click **Create**
5. Click on the newly created `water_reservation_db` database
6. Click on **Import** tab at the top
7. Click **Choose File** button
8. Navigate to: `water_reservation/sql/install.sql` (use this for best compatibility)
   - Alternative: `water_reservation/sql/water_reservation_db.sql` (full backup)
9. Click **Go** button at the bottom
10. Wait for success message: "Import has been successfully finished"

**Note:** If you encounter import errors, always use `install.sql` as it's designed for maximum compatibility.

### Method 2: Using Command Line (Fast & Reliable)

**Recommended: Use install.sql for maximum compatibility**

#### Windows:
```powershell
cd C:\xampp\mysql\bin
# Using install.sql (recommended - works on all MySQL versions)
.\mysql.exe -u root < C:\xampp\htdocs\water_reservation\sql\install.sql

# OR using full backup
.\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS water_reservation_db;"
.\mysql.exe -u root water_reservation_db < C:\xampp\htdocs\water_reservation\sql\water_reservation_db.sql
```

#### Mac:
```bash
# Using install.sql (recommended)
/Applications/XAMPP/bin/mysql -u root < /Applications/XAMPP/htdocs/water_reservation/sql/install.sql

# OR using full backup
/Applications/XAMPP/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS water_reservation_db;"
/Applications/XAMPP/bin/mysql -u root water_reservation_db < /Applications/XAMPP/htdocs/water_reservation/sql/water_reservation_db.sql
```

#### Linux:
```bash
# Using install.sql (recommended)
/opt/lampp/bin/mysql -u root < /opt/lampp/htdocs/water_reservation/sql/install.sql

# OR using full backup
/opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS water_reservation_db;"
/opt/lampp/bin/mysql -u root water_reservation_db < /opt/lampp/htdocs/water_reservation/sql/water_reservation_db.sql
```

**Why use install.sql?**
- ✅ Works on all MySQL/MariaDB versions (5.5 to 8.0+)
- ✅ No compatibility issues with different SQL modes
- ✅ Automatically creates database
- ✅ Includes all necessary data
- ✅ Clean error-free import

---

## ⚙️ Step 5: Configure Database Connection (If Needed)

**Note:** If your MySQL uses default settings (user: root, no password), skip this step.

If you have a custom MySQL configuration:

1. Open the file: `water_reservation/php/config.php`
2. Modify these lines:

```php
define('DB_HOST', 'localhost');    // Change if using different host
define('DB_USER', 'root');         // Change to your MySQL username
define('DB_PASS', '');             // Add your MySQL password if set
define('DB_NAME', 'water_reservation_db');
```

3. Save the file

---

## ✅ Step 6: Verify Installation

### Test the Application:

1. Open your web browser
2. Go to: `http://localhost/water_reservation/`
3. You should see the AquaPure homepage

### Test User Access:

1. Go to: `http://localhost/water_reservation/pages/login.html`
2. Click **"Sign up"** to create a new user account
3. OR use test credentials (if imported from sample data):
   - Email: `test@example.com`
   - Password: `password123`

### Test Admin Access:

1. Go to: `http://localhost/water_reservation/admin/login.html`
2. Use default admin credentials:
   - Username: `admin`
   - Password: `admin123`
3. **⚠️ IMPORTANT:** Change the admin password immediately after first login!

---

## 📱 Step 7: Access from Other Devices (Same Network)

To access the application from other devices on the same network:

### Find Your Computer's IP Address:

#### Windows:
```powershell
ipconfig
```
Look for "IPv4 Address" (e.g., 192.168.1.100)

#### Mac:
```bash
ifconfig | grep "inet "
```
Look for IP address (e.g., 192.168.1.100)

#### Linux:
```bash
ip addr show
```
OR
```bash
hostname -I
```

### Allow Access Through Firewall:

#### Windows:
1. Open **Windows Defender Firewall**
2. Click **Allow an app or feature**
3. Find **Apache HTTP Server**
4. Check both **Private** and **Public** boxes

#### Mac:
1. System Preferences → Security & Privacy → Firewall
2. Click **Firewall Options**
3. Add XAMPP/Apache to allowed apps

#### Linux:
```bash
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
```

### Access from Other Devices:

From other devices on the same network, open browser and go to:
```
http://YOUR_IP_ADDRESS/water_reservation/
```

Example: `http://192.168.1.100/water_reservation/`

---

## 🔒 Step 8: Security Setup (Important!)

### 1. Change Default Admin Password:
- Login to admin panel
- Go to Settings
- Update admin password

### 2. Set MySQL Root Password (Recommended):

#### Using phpMyAdmin:
1. Go to `http://localhost/phpmyadmin`
2. Click **User accounts** tab
3. Click **Edit privileges** for root user
4. Click **Change password**
5. Set a strong password
6. Update `config.php` with the new password

#### Using Command Line:
```bash
mysqladmin -u root password NEWPASSWORD
```

Then update `php/config.php`:
```php
define('DB_PASS', 'NEWPASSWORD');
```

---

## 🧪 Step 9: Test All Features

### User Features:
- ✅ Sign up new account
- ✅ Login
- ✅ View products
- ✅ Make reservation
- ✅ View reservation history
- ✅ Receive notifications
- ✅ Submit feedback
- ✅ Contact support

### Admin Features:
- ✅ Login to admin panel
- ✅ View dashboard statistics
- ✅ Manage reservations (approve/reject/complete)
- ✅ View users list
- ✅ Manage products
- ✅ View feedback
- ✅ Generate reports
- ✅ Receive notifications
- ✅ System settings

---

## 🐛 Troubleshooting

### Issue: "SQL import fails" or "Error importing database"
**Solution:**

**Method 1: Use the clean install.sql file (Recommended)**
```bash
# Windows:
cd C:\xampp\mysql\bin
.\mysql.exe -u root < C:\xampp\htdocs\water_reservation\sql\install.sql

# Mac:
/Applications/XAMPP/bin/mysql -u root < /Applications/XAMPP/htdocs/water_reservation/sql/install.sql

# Linux:
/opt/lampp/bin/mysql -u root < /opt/lampp/htdocs/water_reservation/sql/install.sql
```

**Method 2: Manual import via phpMyAdmin**
- Use `sql/install.sql` instead of `sql/water_reservation_db.sql`
- If you get "max_allowed_packet" error:
  1. Open phpMyAdmin
  2. Go to SQL tab
  3. Run: `SET GLOBAL max_allowed_packet=67108864;`
  4. Try import again

**Method 3: Import table by table**
- If large SQL file fails, the `install.sql` creates tables one by one
- Check error message - it usually tells which line failed
- You can manually copy specific table CREATE statements

**Common SQL Import Errors:**
- **"Table already exists"** → Safe to ignore or use `DROP TABLE IF EXISTS`
- **"Unknown collation"** → Your MySQL version differs, use `install.sql`
- **"Syntax error near DEFAULT CURRENT_TIMESTAMP"** → Use `install.sql` (compatible with all versions)
- **"Access denied"** → MySQL user needs CREATE privileges

### Issue: "Connection error" when logging in on different device
**Solution:**

This is the most common issue when moving to a different device. The problem is usually:

**Problem 1: Database not imported**
```bash
# Verify database exists
mysql -u root -e "SHOW DATABASES LIKE 'water_reservation_db';"

# Import if missing
mysql -u root < sql/install.sql
```

**Problem 2: MySQL not running**
- Check XAMPP Control Panel
- Make sure MySQL shows green "Running" status
- Restart MySQL if needed

**Problem 3: Wrong database credentials in config.php**
- Open `php/config.php`
- Verify settings match your MySQL:
```php
define('DB_HOST', 'localhost');    // Usually localhost
define('DB_USER', 'root');         // Your MySQL username
define('DB_PASS', '');             // Your MySQL password (if set)
define('DB_NAME', 'water_reservation_db');
```

**Problem 4: Port conflicts**
- Default MySQL port: 3306
- Check if another MySQL service is running
- Check XAMPP error logs for port conflicts

**Test the connection:**
```bash
# Open in browser
http://localhost/water_reservation/verify_setup.html
```
All checks should be green ✅

### Issue: "Database connection failed"
**Solution:**
- Check if MySQL is running in XAMPP Control Panel
- Verify database name is `water_reservation_db`
- Check credentials in `php/config.php`

### Issue: "404 Not Found"
**Solution:**
- Check if files are in correct location: `htdocs/water_reservation/`
- Verify Apache is running in XAMPP
- Check URL: `http://localhost/water_reservation/`

### Issue: "Port 80 already in use"
**Solution:**
- Stop Skype, IIS, or other services using port 80
- OR change Apache port in XAMPP: Config → httpd.conf → Change port 80 to 8080
- Access via: `http://localhost:8080/water_reservation/`

### Issue: "MySQL won't start"
**Solution:**
- Check if port 3306 is in use
- Stop other MySQL services
- OR change MySQL port in XAMPP config

### Issue: "Notifications not working"
**Solution:**
- Check if notifications table exists: `SHOW TABLES;`
- Verify browser allows JavaScript
- Check browser console for errors (F12)

### Issue: "Cannot access from another device"
**Solution:**
- Verify both devices are on same network
- Check firewall settings
- Try using computer name instead of IP: `http://COMPUTERNAME/water_reservation/`

---

## 📁 Project Structure

```
water_reservation/
├── admin/              # Admin panel pages
│   ├── dashboard.html
│   ├── reservations.html
│   ├── users.html
│   ├── products.html
│   ├── feedback.html
│   ├── reports.html
│   └── settings.html
├── css/                # Stylesheets
│   ├── styles.css
│   └── notifications.css
├── js/                 # JavaScript files
│   ├── notifications.js
│   └── admin-notifications.js
├── pages/              # User pages
│   ├── login.html
│   ├── signup.html
│   └── about.html
├── php/                # Backend PHP files
│   ├── config.php      # ⚙️ Database configuration
│   ├── login.php
│   ├── signup.php
│   ├── reservations.php
│   ├── notifications.php
│   └── ...
├── sql/                # Database files
│   └── water_reservation_db.sql
├── user/               # User dashboard
│   └── dashboard.html
├── index.html          # Homepage
└── SETUP_GUIDE.md      # This file
```

---

## 🌐 Default URLs

- **Homepage:** `http://localhost/water_reservation/`
- **User Login:** `http://localhost/water_reservation/pages/login.html`
- **User Signup:** `http://localhost/water_reservation/pages/signup.html`
- **User Dashboard:** `http://localhost/water_reservation/user/dashboard.html`
- **Admin Login:** `http://localhost/water_reservation/admin/login.html`
- **Admin Dashboard:** `http://localhost/water_reservation/admin/dashboard.html`

---

## 📊 Database Tables

The system includes the following tables:

1. **users** - User accounts and profiles
2. **admin_users** - Admin accounts
3. **reservations** - Water delivery reservations
4. **products** - Water products and services
5. **notifications** - System notifications (user ↔ admin)
6. **feedback** - Customer feedback
7. **system_settings** - Application settings

---

## 🆘 Need Help?

If you encounter issues not covered in troubleshooting:

1. Check XAMPP error logs:
   - Windows: `C:\xampp\apache\logs\error.log`
   - Mac: `/Applications/XAMPP/logs/error_log`
   - Linux: `/opt/lampp/logs/error_log`

2. Check browser console (Press F12)

3. Verify all services are running in XAMPP Control Panel

4. Ensure PHP version is 7.4 or higher:
   - Open: `http://localhost/dashboard/phpinfo.php`

---

## 🎉 Success!

If you can see the homepage and login successfully, your installation is complete!

### Next Steps:
1. Change default admin password
2. Customize system settings
3. Add products/services
4. Test all features
5. Set up regular database backups

---

## 📝 Notes

- **Backup Regularly:** Export database regularly via phpMyAdmin
- **Security:** Never use default passwords in production
- **Updates:** Keep XAMPP and PHP updated
- **Performance:** For production, consider using a proper web server (Apache/Nginx) with optimized PHP settings

---

## 📄 License

AquaPure Water Reservation System
© 2025 - All Rights Reserved

---

**Version:** 1.0.0
**Last Updated:** December 7, 2025
**Tested On:** XAMPP 8.2.12, PHP 8.2, MySQL 8.0
