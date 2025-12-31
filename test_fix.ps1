# Quick Test Script for Cross-Device Login Fix

Write-Host "========================================"
Write-Host " Connection Error Fix - Test Script"
Write-Host "========================================`n"

# Check if XAMPP is running
Write-Host "1. Checking XAMPP Status..." -ForegroundColor Yellow
$apacheRunning = Get-Process -Name "httpd" -ErrorAction SilentlyContinue
$mysqlRunning = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue

if ($apacheRunning) {
    Write-Host "   [OK] Apache is running" -ForegroundColor Green
} else {
    Write-Host "   [ERROR] Apache is NOT running" -ForegroundColor Red
}

if ($mysqlRunning) {
    Write-Host "   [OK] MySQL is running" -ForegroundColor Green
} else {
    Write-Host "   [ERROR] MySQL is NOT running" -ForegroundColor Red
}

# Get local IP address
Write-Host "`n2. Your Network Information:" -ForegroundColor Yellow
try {
    $ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.InterfaceAlias -notlike "*Loopback*" -and $_.IPAddress -like "192.168.*"}).IPAddress | Select-Object -First 1
    
    if ($ipAddress) {
        Write-Host "   Your IP: $ipAddress" -ForegroundColor Cyan
        Write-Host "   Access from other devices:" -ForegroundColor Green
        Write-Host "   http://$ipAddress/water_reservation/" -ForegroundColor White
    }
} catch {
    Write-Host "   Run 'ipconfig' to find your IPv4 address" -ForegroundColor Yellow
}

# Check if key files exist
Write-Host "`n3. Checking Fix Files..." -ForegroundColor Yellow
$files = @(
    "js\api-helper.js",
    "pages\login.html",
    "admin\login.html"
)

$allGood = $true
foreach ($file in $files) {
    if (Test-Path $file) {
        Write-Host "   [OK] $file" -ForegroundColor Green
    } else {
        Write-Host "   [MISSING] $file" -ForegroundColor Red
        $allGood = $false
    }
}

# Check if api-helper is included
Write-Host "`n4. Verifying API Helper Integration..." -ForegroundColor Yellow
if (Test-Path "pages\login.html") {
    $loginPage = Get-Content "pages\login.html" -Raw
    if ($loginPage -match "api-helper\.js") {
        Write-Host "   [OK] API Helper is included" -ForegroundColor Green
    } else {
        Write-Host "   [ERROR] API Helper NOT found" -ForegroundColor Red
        $allGood = $false
    }
}

# Summary
Write-Host "`n========================================" -ForegroundColor Cyan
if ($allGood) {
    Write-Host "STATUS: All checks passed!" -ForegroundColor Green
    Write-Host "`nTest Steps:" -ForegroundColor Yellow
    Write-Host "1. Test login on localhost" -ForegroundColor White
    Write-Host "2. Test from another device using IP above" -ForegroundColor White
    Write-Host "3. Login should work on BOTH!" -ForegroundColor Green
} else {
    Write-Host "STATUS: Some files are missing!" -ForegroundColor Red
}
Write-Host "========================================`n" -ForegroundColor Cyan
