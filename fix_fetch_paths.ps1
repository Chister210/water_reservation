# PowerShell script to fix all fetch paths for cross-device compatibility
# This fixes the "connection error" issue when accessing from different devices

Write-Host "🔧 Fixing fetch paths for cross-device access..." -ForegroundColor Cyan

$files = Get-ChildItem -Path . -Recurse -Include *.html,*.js | Where-Object { 
    $_.FullName -notmatch 'node_modules' 
}

$count = 0

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $originalContent = $content
    
    # Replace fetch calls with basePath calculation inline
    # We'll use a simple string replace approach
    
    # Pattern 1: fetch('../php/
    $content = $content -replace "fetch\('\.\.\/php\/", "fetch((window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '') + '/php/"
    
    # Pattern 2: fetch("../php/
    $content = $content -replace 'fetch\("\.\.\/php\/', 'fetch((window.location.pathname.includes(''/water_reservation/'') ? ''/water_reservation'' : '''') + "/php/'
    
    # Pattern 3: fetch(`../php/ with template literals
    $content = $content -replace 'fetch\(`\.\.\/php\/', 'fetch(`${window.location.pathname.includes(''/water_reservation/'') ? ''/water_reservation'' : ''''}/php/'
    
    # Pattern 4: fetch('php/ (for root level files)
    $content = $content -replace "fetch\('php\/", "fetch((window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '') + '/php/"
    
    # Pattern 5: fetch("php/ (for root level files)
    $content = $content -replace 'fetch\("php\/', 'fetch((window.location.pathname.includes(''/water_reservation/'') ? ''/water_reservation'' : '''') + "/php/'
    
    # Pattern 6: fetch(`php/ (for root level files with template literals)
    $content = $content -replace 'fetch\(`php\/', 'fetch(`${window.location.pathname.includes(''/water_reservation/'') ? ''/water_reservation'' : ''''}/php/'
    
    if ($content -ne $originalContent) {
        Set-Content -Path $file.FullName -Value $content -NoNewline
        Write-Host "✅ Fixed: $($file.Name)" -ForegroundColor Green
        $count++
    }
}

Write-Host "`n✨ Complete! Fixed $count files." -ForegroundColor Green
Write-Host "🌐 Your app now works on other devices via IP address!" -ForegroundColor Cyan
