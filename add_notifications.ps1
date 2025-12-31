$adminPages = @(
    "users.html",
    "products.html",
    "reports.html",
    "settings.html",
    "dashboard.html"
)

$notificationHtml = @'
<div style="display: flex; align-items: center; gap: 1rem;">
                    <div class="notification-container">
                        <button onclick="toggleNotifications()" class="notification-btn">
                            🔔
                            <span id="notificationBadge" class="notification-badge" style="display: none;">0</span>
                        </button>
                        <div id="notificationDropdown" class="notification-dropdown" style="display: none;">
                            <div class="notification-header">
                                <h3>Notifications</h3>
                                <button onclick="markAllAsRead()" class="mark-all-read">Mark all as read</button>
                            </div>
                            <div id="notificationList" class="notification-list">
                                <p class="no-notifications">No notifications</p>
                            </div>
                        </div>
                    </div>
                    <div class="admin-user">
'@

foreach ($page in $adminPages) {
    $filePath = "c:\xampp\htdocs\water_reservation\admin\$page"
    
    if (Test-Path $filePath) {
        Write-Host "Processing $page..."
        
        # Add CSS link
        $content = Get-Content $filePath -Raw
        if ($content -notmatch 'notifications\.css') {
            $content = $content -replace '(<link rel="stylesheet" href="\.\./css/styles\.css">)', '$1`n    <link rel="stylesheet" href="../css/notifications.css">'
        }
        
        # Add notification HTML
        $pattern = '(<div class="admin-user">)'
        if ($content -match $pattern -and $content -notmatch 'notification-container') {
            $content = $content -replace $pattern, $notificationHtml
        }
        
        # Add JavaScript
        if ($content -notmatch 'admin-notifications\.js') {
            $content = $content -replace '(</body>)', '    <script src="../js/admin-notifications.js"></script>`n$1'
        }
        
        Set-Content $filePath $content -NoNewline
        Write-Host "$page updated successfully!"
    }
}

Write-Host "All admin pages updated with notification system!"
