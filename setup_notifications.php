<!--
    Run this file directly in your browser to create the notifications table
    URL: http://localhost/water_reservation/setup_notifications.php
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification System Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .setup-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 800px;
            width: 100%;
            padding: 3rem;
        }
        h1 {
            color: #1E293B;
            margin-bottom: 0.5rem;
        }
        .subtitle {
            color: #64748B;
            margin-bottom: 2rem;
        }
        .status {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .status.success {
            background: #D1FAE5;
            color: #065F46;
            border-left: 4px solid #10B981;
        }
        .status.error {
            background: #FEE2E2;
            color: #991B1B;
            border-left: 4px solid #EF4444;
        }
        .status.info {
            background: #DBEAFE;
            color: #1E40AF;
            border-left: 4px solid #3B82F6;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .code-block {
            background: #F1F5F9;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin: 1rem 0;
            overflow-x: auto;
        }
        ul {
            line-height: 1.8;
        }
        .feature-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }
        .feature-card {
            background: #F8FAFC;
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid #3B82F6;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>🔔 Notification System Setup</h1>
        <p class="subtitle">Initialize the database for real-time notifications</p>

        <?php
        // Database connection
        $host = 'localhost';
        $dbname = 'water_reservation_db';
        $username = 'root';
        $password = '';

        try {
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check if table already exists
            $stmt = $conn->query("SHOW TABLES LIKE 'notifications'");
            $tableExists = $stmt->rowCount() > 0;

            if ($tableExists) {
                echo '<div class="status info">';
                echo '<strong>ℹ️ Table Already Exists</strong><br>';
                echo 'The notifications table is already set up in your database.';
                echo '</div>';

                // Show table info
                $stmt = $conn->query("SELECT COUNT(*) as count FROM notifications");
                $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                echo '<div class="status success">';
                echo "<strong>✓ Database Connected</strong><br>";
                echo "Current notifications in database: <strong>$count</strong>";
                echo '</div>';
            } else {
                // Create the table
                $sql = "CREATE TABLE IF NOT EXISTS notifications (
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
                )";

                $conn->exec($sql);

                echo '<div class="status success">';
                echo '<strong>✓ Success!</strong><br>';
                echo 'The notifications table has been created successfully.';
                echo '</div>';
            }

            echo '<div class="feature-list">';
            echo '<div class="feature-card">';
            echo '<strong>👤 For Users</strong><br>';
            echo 'Get notified when admins update your reservation status';
            echo '</div>';
            echo '<div class="feature-card">';
            echo '<strong>👨‍💼 For Admins</strong><br>';
            echo 'Get notified when users create new reservations';
            echo '</div>';
            echo '<div class="feature-card">';
            echo '<strong>⚡ Real-time</strong><br>';
            echo 'Auto-refresh every 30 seconds';
            echo '</div>';
            echo '<div class="feature-card">';
            echo '<strong>📱 Badge Count</strong><br>';
            echo 'Visual indicator for unread notifications';
            echo '</div>';
            echo '</div>';

            echo '<h3 style="margin-top: 2rem;">What happens next?</h3>';
            echo '<ul>';
            echo '<li><strong>User creates reservation</strong> → Admin gets notified 📬</li>';
            echo '<li><strong>Admin clicks Confirm/Done</strong> → User gets notified 📬</li>';
            echo '<li><strong>Click notification bell</strong> → View all notifications 🔔</li>';
            echo '<li><strong>Click notification</strong> → Mark as read ✓</li>';
            echo '</ul>';

            echo '<h3 style="margin-top: 2rem;">Test the System</h3>';
            echo '<ol>';
            echo '<li>Login as a user and create a reservation</li>';
            echo '<li>Login as admin and check the notification bell</li>';
            echo '<li>Update reservation status (Confirm/Done)</li>';
            echo '<li>Go back to user dashboard and check notifications</li>';
            echo '</ol>';

            echo '<div style="text-align: center; margin-top: 2rem;">';
            echo '<a href="user/dashboard.html" class="btn" style="text-decoration: none; display: inline-block; margin: 0.5rem;">Go to User Dashboard</a>';
            echo '<a href="admin/login.html" class="btn" style="text-decoration: none; display: inline-block; margin: 0.5rem;">Go to Admin Login</a>';
            echo '</div>';

        } catch(PDOException $e) {
            echo '<div class="status error">';
            echo '<strong>❌ Error</strong><br>';
            echo 'Failed to setup notifications table: ' . $e->getMessage();
            echo '</div>';

            echo '<div class="status info">';
            echo '<strong>Possible Solutions:</strong><ul>';
            echo '<li>Make sure XAMPP MySQL is running</li>';
            echo '<li>Verify database name is "water_reservation_db"</li>';
            echo '<li>Check if users, admin_users, and reservations tables exist</li>';
            echo '<li>Update database credentials in this file if needed</li>';
            echo '</ul></div>';

            echo '<div class="code-block">';
            echo 'Database Config:<br>';
            echo "Host: $host<br>";
            echo "Database: $dbname<br>";
            echo "Username: $username<br>";
            echo '</div>';
        }
        ?>

        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #E2E8F0; color: #64748B; font-size: 0.9rem;">
            <strong>📚 Documentation:</strong> See NOTIFICATION_SETUP.md for detailed information
        </div>
    </div>
</body>
</html>
