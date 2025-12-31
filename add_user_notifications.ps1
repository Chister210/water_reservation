$userPages = @(
    "reservation.html",
    "feedback.html",
    "support.html"
)

foreach ($page in $userPages) {
    $filePath = "c:\xampp\htdocs\water_reservation\user\$page"
    
    if (Test-Path $filePath) {
        Write-Host "Processing $page..."
        
        $content = Get-Content $filePath -Raw
        
        # Add CSS link if not present
        if ($content -notmatch 'notifications\.css') {
            $content = $content -replace '(<link rel="stylesheet" href="\.\./css/auth\.css">)', '$1`n    <link rel="stylesheet" href="../css/notifications.css">'
            Write-Host "  - Added CSS link"
        }
        
        # Add notification HTML to user-actions div
        if ($content -match '<div class="user-actions">' -and $content -notmatch 'notification-container') {
            $notificationHtml = @'
<div class="user-actions">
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
                <button onclick="handleLogout()" class="btn btn-secondary">Logout</button>
            </div>
'@
            $content = $content -replace '<div class="user-actions">[\s\S]*?<button onclick="handleLogout\(\)" class="btn btn-secondary">Logout</button>[\s\S]*?</div>', $notificationHtml
            Write-Host "  - Added notification HTML"
        }
        
        # Add JavaScript if not present
        if ($content -notmatch 'notifications\.js') {
            $content = $content -replace '(</body>)', '    <script src="../js/notifications.js"></script>`n$1'
            Write-Host "  - Added JavaScript"
        }
        
        Set-Content $filePath $content -NoNewline
        Write-Host "$page updated successfully!`n"
    }
}

Write-Host "All user pages updated with notification system!"
