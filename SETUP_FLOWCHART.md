# 📊 SETUP FLOWCHART

```
┌─────────────────────────────────────────────────────────────┐
│                   NEW DEVICE SETUP PROCESS                   │
└─────────────────────────────────────────────────────────────┘

                          START HERE
                              ↓
                    ┌─────────────────┐
                    │  Install XAMPP  │
                    │  (5-10 minutes) │
                    └────────┬────────┘
                             ↓
                    ┌─────────────────┐
                    │   Copy Files    │
                    │ to htdocs folder│
                    └────────┬────────┘
                             ↓
                    ┌─────────────────┐
                    │ Start XAMPP CP  │
                    └────────┬────────┘
                             ↓
                    ┌─────────────────┐
                    │  Start Apache   │
                    │    (Click)      │
                    └────────┬────────┘
                             ↓
                    ┌─────────────────┐
                    │  Start MySQL    │
                    │    (Click)      │
                    └────────┬────────┘
                             ↓
                    ┌─────────────────┐
            ┌───────┤  Import DB?     │
            │       └────────┬────────┘
            │                │
    ┌───────▼────────┐  ┌───▼──────────┐
    │  phpMyAdmin    │  │ Command Line │
    │  (GUI Easy)    │  │ (Fast/Auto)  │
    └───────┬────────┘  └───┬──────────┘
            │               │
            └───────┬───────┘
                    ↓
            ┌───────────────┐
            │ Database Ready│
            └───────┬───────┘
                    ↓
            ┌───────────────┐
            │ Open Browser  │
            └───────┬───────┘
                    ↓
      ┌─────────────────────────┐
      │ http://localhost/       │
      │ water_reservation/      │
      │ verify_setup.html       │
      └─────────┬───────────────┘
                │
        ┌───────▼────────┐
        │  All Checks    │◄─── If FAIL: Check logs
        │  Pass? ✓       │
        └───────┬────────┘
                │ YES
                ↓
      ┌─────────────────┐
      │   System Ready  │
      │      🎉         │
      └─────────────────┘


═══════════════════════════════════════════════════════════════

                    DECISION TREE: IMPORT DATABASE

┌─────────────────────────────────────────────────────────────┐
│             How do you want to import the database?          │
└─────────────────────────────────────────────────────────────┘

                     I prefer...
                          │
              ┌───────────┴───────────┐
              │                       │
    ┌─────────▼────────┐    ┌────────▼─────────┐
    │   Easy / Visual  │    │  Fast / Command  │
    └─────────┬────────┘    └────────┬─────────┘
              │                       │
    ┌─────────▼────────┐    ┌────────▼─────────┐
    │   phpMyAdmin     │    │  Terminal/CMD    │
    └─────────┬────────┘    └────────┬─────────┘
              │                       │
    ┌─────────▼────────┐    ┌────────▼─────────────────────────┐
    │ 1. Open browser  │    │ Windows PowerShell:              │
    │ 2. localhost/    │    │ cd C:\xampp\mysql\bin            │
    │    phpmyadmin    │    │ .\mysql.exe -u root -e           │
    │ 3. New database  │    │ "CREATE DATABASE                 │
    │ 4. Import SQL    │    │  water_reservation_db;"          │
    │ 5. Click Go      │    │ .\mysql.exe -u root              │
    └──────────────────┘    │  water_reservation_db <          │
                            │  ..\..\htdocs\water_reservation\ │
                            │  sql\water_reservation_db.sql    │
                            │                                  │
                            │ Mac/Linux:                       │
                            │ Similar but with different paths │
                            └──────────────────────────────────┘


═══════════════════════════════════════════════════════════════

                    TROUBLESHOOTING FLOWCHART

┌─────────────────────────────────────────────────────────────┐
│                    Something went wrong?                     │
└─────────────────────────────────────────────────────────────┘

                What's the issue?
                        │
        ┌───────────────┼───────────────┐
        │               │               │
┌───────▼──────┐  ┌─────▼─────┐  ┌─────▼──────┐
│ Can't access │  │ Database  │  │ Apache/    │
│   website    │  │   error   │  │ MySQL won't│
│  (404/blank) │  │           │  │   start    │
└───────┬──────┘  └─────┬─────┘  └─────┬──────┘
        │               │               │
        │         ┌─────▼─────┐        │
        │         │ MySQL     │        │
        │         │ running?  │        │
        │         └─────┬─────┘        │
        │          NO   │  YES         │
        │         ┌─────▼─────┐        │
        │         │Start MySQL│        │
        │         └─────┬─────┘        │
        │               │              │
        │         ┌─────▼──────┐       │
        │         │ Database   │       │
        │         │ imported?  │       │
        │         └─────┬──────┘       │
        │          NO   │  YES         │
        │         ┌─────▼──────┐       │
        │         │Import SQL  │       │
        │         │    file    │       │
        │         └────────────┘       │
        │                              │
┌───────▼──────────┐          ┌────────▼────────┐
│ • Check Apache   │          │ • Check port    │
│   is running     │          │   conflicts     │
│ • Check files in │          │ • Stop other    │
│   htdocs/water_  │          │   services      │
│   reservation/   │          │ • Check logs    │
│ • Try localhost/ │          │ • Restart XAMPP │
│   dashboard      │          └─────────────────┘
└──────────────────┘


═══════════════════════════════════════════════════════════════

                    ACCESS METHODS DIAGRAM

┌─────────────────────────────────────────────────────────────┐
│              Where do you want to access from?               │
└─────────────────────────────────────────────────────────────┘

                    ┌──────────────┐
                    │ Same Computer│
                    └──────┬───────┘
                           │
                    ┌──────▼──────┐
                    │ Use:        │
                    │ localhost   │
                    └─────────────┘


                    ┌──────────────┐
                    │ Another      │
                    │ Device (Same │
                    │ Network)     │
                    └──────┬───────┘
                           │
                    ┌──────▼──────────┐
                    │ 1. Get IP of    │
                    │    server PC    │
                    └──────┬──────────┘
                           │
                    ┌──────▼──────────┐
                    │ 2. Allow through│
                    │    firewall     │
                    └──────┬──────────┘
                           │
                    ┌──────▼──────────┐
                    │ 3. Use IP       │
                    │    address      │
                    │ Ex: 192.168.1.5 │
                    └─────────────────┘


═══════════════════════════════════════════════════════════════

                    FILE STRUCTURE MAP

water_reservation/
│
├── 📄 index.html ──────────────► Homepage (Start here)
│
├── 📁 admin/ ──────────────────► Admin Panel
│   ├── login.html ─────────────► Admin login page
│   ├── dashboard.html ─────────► Stats & overview
│   ├── reservations.html ──────► Manage orders
│   ├── users.html ─────────────► User management
│   ├── products.html ──────────► Product management
│   ├── feedback.html ──────────► Customer feedback
│   ├── reports.html ───────────► Generate reports
│   └── settings.html ──────────► System settings
│
├── 📁 user/ ───────────────────► User Area
│   └── dashboard.html ─────────► User dashboard
│
├── 📁 pages/ ──────────────────► Public Pages
│   ├── login.html ─────────────► User login
│   ├── signup.html ────────────► Registration
│   └── about.html ─────────────► About page
│
├── 📁 php/ ────────────────────► Backend (API)
│   ├── config.php ─────────────► ⚙️ DB Configuration
│   ├── login.php
│   ├── signup.php
│   ├── reservations.php
│   ├── notifications.php
│   └── ... (all backend logic)
│
├── 📁 sql/ ────────────────────► Database
│   └── water_reservation_db.sql ► 🔴 IMPORTANT!
│
├── 📁 css/ ────────────────────► Styles
├── 📁 js/ ─────────────────────► JavaScript
├── 📁 images/ ─────────────────► Images
│
├── 📄 verify_setup.html ───────► System checker
├── 📄 README.md ───────────────► Project overview
├── 📄 SETUP_GUIDE.md ──────────► Detailed guide
├── 📄 QUICK_START.md ──────────► Quick reference
└── 📄 PORTABLE_SETUP.md ───────► Portability guide


═══════════════════════════════════════════════════════════════

                    URL STRUCTURE

http://localhost/water_reservation/
│
├── / ──────────────────────────► Homepage
│
├── /pages/
│   ├── /login.html ────────────► User login
│   ├── /signup.html ───────────► User signup
│   └── /about.html ────────────► About page
│
├── /user/
│   └── /dashboard.html ────────► User dashboard
│
├── /admin/
│   ├── /login.html ────────────► Admin login
│   ├── /dashboard.html ────────► Admin dashboard
│   ├── /reservations.html ─────► Manage reservations
│   ├── /users.html ────────────► Manage users
│   ├── /products.html ─────────► Manage products
│   ├── /feedback.html ─────────► View feedback
│   ├── /reports.html ──────────► Generate reports
│   └── /settings.html ─────────► Settings
│
└── /verify_setup.html ─────────► Verification tool


═══════════════════════════════════════════════════════════════

                    TIMELINE ESTIMATE

Task                                    Time
─────────────────────────────────────────────────────────
Download XAMPP                          5-15 minutes
Install XAMPP                           3-5 minutes
Copy files                              1 minute
Start Apache & MySQL                    30 seconds
Import database (phpMyAdmin)            2-3 minutes
Import database (command line)          30 seconds
Verify setup                            1 minute
Test features                           5 minutes
─────────────────────────────────────────────────────────
TOTAL (first time):                     15-30 minutes
TOTAL (experienced):                    5-10 minutes


═══════════════════════════════════════════════════════════════

                    MINIMAL SETUP PATH

For the absolute fastest setup (experienced users):

1. Install XAMPP                 (Skip if already installed)
2. Copy folder to htdocs         (1 minute)
3. Start Apache + MySQL          (30 seconds)
4. Run command:                  (30 seconds)
   mysql -u root < sql/water_reservation_db.sql
5. Open browser:                 (10 seconds)
   http://localhost/water_reservation/
   
DONE! ✓                          (Total: ~2 minutes)

```

---

**Legend:**
- 📄 = File
- 📁 = Folder
- ► = Points to / Opens
- 🔴 = Critical/Important
- ⚙️ = Configuration
- ✓ = Success/Complete

---

**Visual Guide Version:** 1.0.0  
**Last Updated:** December 7, 2025
