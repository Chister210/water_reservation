// Notification Functions
let notificationDropdownOpen = false;

function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    notificationDropdownOpen = !notificationDropdownOpen;
    dropdown.style.display = notificationDropdownOpen ? 'block' : 'none';
    
    if (notificationDropdownOpen) {
        loadNotifications();
    }
}

async function loadNotifications() {
    const userId = sessionStorage.getItem('userId') || localStorage.getItem('userId');
    if (!userId) return;

    try {
        const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
        const response = await fetch(`${basePath}/php/notifications.php?type=user&user_id=${userId}`);
        const data = await response.json();

        if (data.success) {
            displayNotifications(data.notifications);
            updateNotificationBadge(data.unread_count);
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
    }
}

function displayNotifications(notifications) {
    const listContainer = document.getElementById('notificationList');
    
    if (!notifications || notifications.length === 0) {
        listContainer.innerHTML = '<p class="no-notifications">No notifications</p>';
        return;
    }

    listContainer.innerHTML = notifications.map(notif => `
        <div class="notification-item ${notif.is_read == 0 ? 'unread' : ''}" 
             onclick="markNotificationAsRead(${notif.id})">
            <div class="notification-title">${notif.title}</div>
            <div class="notification-message">${notif.message}</div>
            <div class="notification-time">${formatTime(notif.created_at)}</div>
        </div>
    `).join('');
}

function updateNotificationBadge(count) {
    const badge = document.getElementById('notificationBadge');
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = 'flex';
    } else {
        badge.style.display = 'none';
    }
}

async function markNotificationAsRead(notificationId) {
    try {
        const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
        const response = await fetch(`${basePath}/php/notifications.php`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ notification_id: notificationId })
        });

        const data = await response.json();
        if (data.success) {
            loadNotifications(); // Refresh the list
        }
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
}

async function markAllAsRead() {
    const userId = sessionStorage.getItem('userId') || localStorage.getItem('userId');
    if (!userId) return;

    try {
        const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
        const response = await fetch(`${basePath}/php/notifications.php`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: parseInt(userId), type: 'user', mark_all: true })
        });

        const data = await response.json();
        if (data.success) {
            loadNotifications(); // Refresh the list
        }
    } catch (error) {
        console.error('Error marking all as read:', error);
    }
}

function formatTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMins / 60);
    const diffDays = Math.floor(diffHours / 24);

    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    return date.toLocaleDateString();
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const container = document.querySelector('.notification-container');
    if (container && !container.contains(event.target) && notificationDropdownOpen) {
        toggleNotifications();
    }
});

// Load notifications on page load and refresh every 30 seconds
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    setInterval(loadNotifications, 30000); // Refresh every 30 seconds
});
