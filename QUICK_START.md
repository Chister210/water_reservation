# 🚀 QUICK REFERENCE CARD

## ONE-PAGE SETUP GUIDE FOR NEW DEVICE

---

### 📥 STEP 1: INSTALL XAMPP
```
Windows: https://www.apachefriends.org/download.html
Mac:     https://www.apachefriends.org/download.html
Linux:   https://www.apachefriends.org/download.html
```

---

### 📂 STEP 2: COPY FILES
```
Windows:  C:\xampp\htdocs\water_reservation\
Mac:      /Applications/XAMPP/htdocs/water_reservation/
Linux:    /opt/lampp/htdocs/water_reservation/
```

---

### ▶️ STEP 3: START SERVICES
```
Open XAMPP Control Panel
Click "Start" for Apache ✓
Click "Start" for MySQL ✓
```

---

### 🗄️ STEP 4: IMPORT DATABASE

**Option A - phpMyAdmin (Easy):**
```
1. Go to: http://localhost/phpmyadmin
2. Click "New" → Create database: water_reservation_db
3. Click database → Import tab
4. Choose file: sql/water_reservation_db.sql
5. Click "Go"
```

**Option B - Command Line (Fast):**
```bash
# Windows PowerShell:
cd C:\xampp\mysql\bin
.\mysql.exe -u root -e "CREATE DATABASE water_reservation_db;"
.\mysql.exe -u root water_reservation_db < C:\xampp\htdocs\water_reservation\sql\water_reservation_db.sql

# Mac:
/Applications/XAMPP/bin/mysql -u root -e "CREATE DATABASE water_reservation_db;"
/Applications/XAMPP/bin/mysql -u root water_reservation_db < /Applications/XAMPP/htdocs/water_reservation/sql/water_reservation_db.sql

# Linux:
/opt/lampp/bin/mysql -u root -e "CREATE DATABASE water_reservation_db;"
/opt/lampp/bin/mysql -u root water_reservation_db < /opt/lampp/htdocs/water_reservation/sql/water_reservation_db.sql
```

---

### ✅ STEP 5: VERIFY & ACCESS

**Verification:**
```
http://localhost/water_reservation/verify_setup.html
All checks should be green ✅
```

**Access Points:**
```
Homepage:      http://localhost/water_reservation/
User Login:    http://localhost/water_reservation/pages/login.html
Admin Login:   http://localhost/water_reservation/admin/login.html
```

---

### 🔐 DEFAULT LOGIN

**Admin:**
```
Username: admin
Password: admin123
URL: http://localhost/water_reservation/admin/login.html
```

**User:**
```
Create new account via Sign Up page
URL: http://localhost/water_reservation/pages/signup.html
```

⚠️ **CHANGE ADMIN PASSWORD AFTER FIRST LOGIN!**

---

### 📱 ACCESS FROM OTHER DEVICES

**Find your IP:**
```powershell
# Windows:
ipconfig

# Mac/Linux:
ifconfig
```

**Access from other devices:**
```
http://YOUR_IP/water_reservation/

Example: http://192.168.1.100/water_reservation/
```

---

### ⚙️ CONFIGURATION (if needed)

**File:** `php/config.php`

```php
define('DB_HOST', 'localhost');    // Usually don't change
define('DB_USER', 'root');         // Change if different
define('DB_PASS', '');             // Add if MySQL has password
define('DB_NAME', 'water_reservation_db');
```

---

### 🐛 COMMON ISSUES

| Problem | Solution |
|---------|----------|
| Database connection failed | Start MySQL, check credentials |
| 404 Not Found | Check files location, start Apache |
| Port 80 in use | Stop Skype/IIS or change Apache port |
| Can't import database | Use phpMyAdmin, check MySQL is running |
| Can't access from phone | Check firewall, same network |

---

### 📋 VERIFICATION CHECKLIST

- [ ] XAMPP installed
- [ ] Apache running (green)
- [ ] MySQL running (green)
- [ ] Files in htdocs/water_reservation/
- [ ] Database imported
- [ ] Verification page passes
- [ ] Can access homepage
- [ ] Admin login works
- [ ] User signup works

---

### 📚 DOCUMENTATION

- **Quick Start:** This file (QUICK_START.md)
- **Detailed Setup:** SETUP_GUIDE.md
- **Portable Guide:** PORTABLE_SETUP.md
- **Project Info:** README.md

---

### 🆘 HELP

**Check logs:**
```
Windows: C:\xampp\apache\logs\error.log
Mac:     /Applications/XAMPP/logs/error_log
Linux:   /opt/lampp/logs/error_log
```

**Browser console:**
```
Press F12 → Console tab
```

---

### 🎯 THAT'S IT!

If you can access the homepage and login, you're done! 🎉

**Time Required:** 5-10 minutes

**Internet Required:** Only to download XAMPP

**Technical Skills:** Basic (following instructions)

---

**Version:** 1.0.0 | **Date:** December 7, 2025
