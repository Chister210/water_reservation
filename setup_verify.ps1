# AquaPure Water Reservation System - Quick Setup Script
# Run this script from PowerShell in the water_reservation directory

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  AquaPure Setup Verification" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if running in correct directory
if (-not (Test-Path "php\config.php")) {
    Write-Host "ERROR: Please run this script from the water_reservation directory!" -ForegroundColor Red
    Write-Host "Current directory: $PWD" -ForegroundColor Yellow
    exit 1
}

Write-Host "[1/5] Checking XAMPP installation..." -ForegroundColor Yellow

# Check if XAMPP is installed
$xamppPath = "C:\xampp"
if (Test-Path $xamppPath) {
    Write-Host "  XAMPP found at: $xamppPath" -ForegroundColor Green
} else {
    Write-Host "  XAMPP not found at default location!" -ForegroundColor Red
    Write-Host "  Please install XAMPP from: https://www.apachefriends.org/" -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "[2/5] Checking Apache status..." -ForegroundColor Yellow

# Check if Apache is running
$apacheProcess = Get-Process -Name "httpd" -ErrorAction SilentlyContinue
if ($apacheProcess) {
    Write-Host "  Apache is running" -ForegroundColor Green
} else {
    Write-Host "  Apache is not running!" -ForegroundColor Red
    Write-Host "  Please start Apache from XAMPP Control Panel" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "[3/5] Checking MySQL status..." -ForegroundColor Yellow

# Check if MySQL is running
$mysqlProcess = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue
if ($mysqlProcess) {
    Write-Host "  MySQL is running" -ForegroundColor Green
} else {
    Write-Host "  MySQL is not running!" -ForegroundColor Red
    Write-Host "  Please start MySQL from XAMPP Control Panel" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "[4/5] Checking database..." -ForegroundColor Yellow

# Check if database exists
$mysqlCmd = "$xamppPath\mysql\bin\mysql.exe"
if (Test-Path $mysqlCmd) {
    $dbCheck = & $mysqlCmd -u root -e "SHOW DATABASES LIKE 'water_reservation_db';" 2>$null
    if ($dbCheck -match "water_reservation_db") {
        Write-Host "  Database 'water_reservation_db' exists" -ForegroundColor Green
    } else {
        Write-Host "  Database not found! Creating database..." -ForegroundColor Yellow
        
        if (Test-Path "sql\water_reservation_db.sql") {
            Write-Host "  Importing database from sql\water_reservation_db.sql..." -ForegroundColor Yellow
            & $mysqlCmd -u root -e "CREATE DATABASE IF NOT EXISTS water_reservation_db;"
            & $mysqlCmd -u root water_reservation_db < "sql\water_reservation_db.sql"
            Write-Host "  Database imported successfully!" -ForegroundColor Green
        } else {
            Write-Host "  SQL file not found at sql\water_reservation_db.sql" -ForegroundColor Red
            Write-Host "  Please import the database manually via phpMyAdmin" -ForegroundColor Yellow
        }
    }
} else {
    Write-Host "  MySQL command not found!" -ForegroundColor Red
}

Write-Host ""
Write-Host "[5/5] Getting system information..." -ForegroundColor Yellow

# Get IP address
$ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.InterfaceAlias -notlike "*Loopback*" } | Select-Object -First 1).IPAddress

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Setup Complete!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Access URLs:" -ForegroundColor White
Write-Host "  Local:    http://localhost/water_reservation/" -ForegroundColor Green
if ($ipAddress) {
    Write-Host "  Network:  http://$ipAddress/water_reservation/" -ForegroundColor Green
}
Write-Host ""
Write-Host "Login Pages:" -ForegroundColor White
Write-Host "  User:     http://localhost/water_reservation/pages/login.html" -ForegroundColor Cyan
Write-Host "  Admin:    http://localhost/water_reservation/admin/login.html" -ForegroundColor Cyan
Write-Host ""
Write-Host "Default Admin Credentials:" -ForegroundColor White
Write-Host "  Username: admin" -ForegroundColor Yellow
Write-Host "  Password: admin123" -ForegroundColor Yellow
Write-Host ""
Write-Host "Verification:" -ForegroundColor White
Write-Host "  Run system check: http://localhost/water_reservation/verify_setup.html" -ForegroundColor Magenta
Write-Host ""
Write-Host "Documentation:" -ForegroundColor White
Write-Host "  Full setup guide: SETUP_GUIDE.md" -ForegroundColor Cyan
Write-Host "  README: README.md" -ForegroundColor Cyan
Write-Host ""
Write-Host "IMPORTANT: Change the default admin password after first login!" -ForegroundColor Red
Write-Host ""
