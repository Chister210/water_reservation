# Notification System Setup Guide

## Overview
The notification system has been successfully integrated into both the user dashboard and admin panel. This system allows:
- **Admin notifications**: When a user creates a new reservation
- **User notifications**: When an admin updates the status of their reservations

## Files Created/Modified

### CSS Files
- `css/notifications.css` - Styling for notification bell, badge, and dropdown

### JavaScript Files
- `js/notifications.js` - User notification functionality
- `js/admin-notifications.js` - Admin notification functionality

### PHP Files
- `php/notifications.php` - REST API for notification CRUD operations
- `php/reservations.php` - Modified to create admin notifications on new reservations
- `php/admin_reservations.php` - Modified to create user notifications on status updates

### SQL Files
- `sql/notifications.sql` - Database schema for notifications table

### HTML Files Updated
**User Pages:**
- user/dashboard.html ✓
- user/reservation.html ✓
- user/feedback.html ✓
- user/support.html ✓

**Admin Pages:**
- admin/reservations.html ✓
- admin/users.html ✓
- admin/products.html ✓
- admin/reports.html ✓
- admin/settings.html ✓
- admin/dashboard.html ✓

## Database Setup

### Step 1: Create the Notifications Table
Run the following SQL script in your MySQL database (`water_reservation_db`):

```sql
-- Run this in phpMyAdmin or MySQL client
-- File: sql/notifications.sql

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    admin_id INT DEFAULT NULL,
    type ENUM('user', 'admin') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    reservation_id INT DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_admin_id (admin_id),
    INDEX idx_type (type),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);
```

### Option 1: Using phpMyAdmin
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select the `water_reservation_db` database
3. Click on the "SQL" tab
4. Copy and paste the SQL from `sql/notifications.sql`
5. Click "Go" to execute

### Option 2: Using MySQL Command Line
```bash
mysql -u root -p water_reservation_db < sql/notifications.sql
```

### Option 3: Using PHP
The notifications table will be automatically created when you first access the notification API if you have proper permissions.

## How It Works

### User Creates Reservation
1. User fills out reservation form on `user/reservation.html`
2. Form submits to `php/reservations.php`
3. After successful reservation creation, a notification is created for admin:
   - **Title**: "New Reservation"
   - **Message**: "New reservation {order_id} from {full_name}. Service: {service}, Quantity: {quantity}"
   - **Type**: "admin"
4. Admin sees notification bell badge with unread count
5. Admin clicks bell to view notification details

### Admin Updates Reservation Status
1. Admin clicks "Confirm" or "Done" button on reservation
2. Request goes to `php/admin_reservations.php`
3. After successful status update, a notification is created for the user:
   - **Title**: "Reservation Status Updated"
   - **Message**: "Your reservation {order_id} has been updated to: {status}"
   - **Type**: "user"
4. User sees notification bell badge with unread count
5. User clicks bell to view notification details

## Features

### Notification Bell Icon
- Located in the header of all user and admin pages
- Shows unread count badge (pulsing animation)
- Click to toggle dropdown panel

### Notification Dropdown
- Shows recent notifications (max 400px height, scrollable)
- Unread notifications have blue background
- Click notification to mark as read
- "Mark all as read" button at the top

### Auto-Refresh
- Notifications refresh automatically every 30 seconds
- Badge count updates in real-time
- No page reload required

### Mark as Read
- Click individual notification to mark as read
- Click "Mark all as read" to clear all unread notifications
- Read notifications remain visible with grey background

## API Endpoints

### GET /php/notifications.php
**Parameters:**
- `type` (required): "user" or "admin"
- `user_id` (optional): Required if type="user"

**Response:**
```json
{
    "success": true,
    "notifications": [
        {
            "id": 1,
            "title": "New Reservation",
            "message": "New reservation ORD001 from John Doe...",
            "created_at": "2024-01-15 14:30:00",
            "is_read": 0,
            "order_id": "ORD001",
            "customer_name": "John Doe"
        }
    ],
    "unread_count": 5
}
```

### POST /php/notifications.php
**Body:**
```json
{
    "user_id": 123,
    "type": "user",
    "title": "Reservation Status Updated",
    "message": "Your reservation has been confirmed",
    "reservation_id": 456
}
```

### PUT /php/notifications.php
**Mark Single as Read:**
```json
{
    "notification_id": 1
}
```

**Mark All as Read:**
```json
{
    "user_id": 123,
    "mark_all": true
}
```

### DELETE /php/notifications.php
**Body:**
```json
{
    "notification_id": 1
}
```

## Testing the System

### Test 1: User Creates Reservation
1. Login as a user
2. Go to "Make Reservation" page
3. Fill out and submit the form
4. Open admin panel in another browser/tab
5. Admin should see notification bell with badge "1"
6. Click bell to see "New reservation" notification

### Test 2: Admin Updates Status
1. Login as admin
2. Go to "Reservations Management"
3. Click "Confirm" button on a pending reservation
4. Open user dashboard in another browser/tab
5. User should see notification bell with badge "1"
6. Click bell to see "Reservation Status Updated" notification

### Test 3: Mark as Read
1. Click on any notification in the dropdown
2. Notification background should change from blue to white
3. Badge count should decrease by 1
4. Test "Mark all as read" button

### Test 4: Auto-Refresh
1. Open notification dropdown
2. Leave it open for 30+ seconds
3. Create a new reservation/update in another tab
4. Dropdown should refresh and show new notification

## Troubleshooting

### Notifications Not Showing
1. Check if notifications table exists in database
2. Check browser console for JavaScript errors
3. Verify PHP error logs for API errors
4. Ensure user is logged in (check sessionStorage/localStorage)

### Badge Count Wrong
1. Clear browser cache
2. Check database: `SELECT * FROM notifications WHERE is_read = 0`
3. Refresh page to reload count

### Database Errors
1. Verify foreign key references exist (users, admin_users, reservations tables)
2. Check MySQL error logs
3. Ensure database user has proper permissions

## Browser Compatibility
- Chrome/Edge: ✓ Fully supported
- Firefox: ✓ Fully supported
- Safari: ✓ Fully supported
- IE11: ⚠️ May need polyfills for fetch API

## Future Enhancements
- Push notifications using Service Workers
- Email notifications for important updates
- Sound alerts for new notifications
- Notification preferences/settings
- Delete individual notifications
- Notification categories and filters
