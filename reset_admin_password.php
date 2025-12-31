<?php
/**
 * Reset Admin Password
 * This will update the existing admin password to: admin123
 */

require_once __DIR__ . '/php/config.php';

$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    $conn = getDBConnection();
    
    // Update the existing admin password
    $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE email = 'admin@aquapure.com'");
    $stmt->bind_param("s", $hashedPassword);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "<h2 style='color: green;'>✓ Password Reset Successful!</h2>";
            echo "<p>You can now login with:</p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> admin@aquapure.com</li>";
            echo "<li><strong>Password:</strong> admin123</li>";
            echo "</ul>";
            echo "<p><a href='admin/login.html'>Go to Admin Login</a></p>";
        } else {
            echo "<h2 style='color: orange;'>⚠️ No admin found with email: admin@aquapure.com</h2>";
            echo "<p>Creating new admin account...</p>";
            
            // Create new admin
            $insertStmt = $conn->prepare("INSERT INTO admin_users (name, email, password, role) VALUES ('Admin User', 'admin@aquapure.com', ?, 'super_admin')");
            $insertStmt->bind_param("s", $hashedPassword);
            
            if ($insertStmt->execute()) {
                echo "<h2 style='color: green;'>✓ New Admin Created!</h2>";
                echo "<p>Login credentials:</p>";
                echo "<ul>";
                echo "<li><strong>Email:</strong> admin@aquapure.com</li>";
                echo "<li><strong>Password:</strong> admin123</li>";
                echo "</ul>";
                echo "<p><a href='admin/login.html'>Go to Admin Login</a></p>";
            } else {
                echo "<h2 style='color: red;'>✗ Error creating admin: " . $insertStmt->error . "</h2>";
            }
            $insertStmt->close();
        }
    } else {
        echo "<h2 style='color: red;'>✗ Error: " . $stmt->error . "</h2>";
    }
    
    $stmt->close();
    $conn->close();
    
    echo "<br><hr><p style='color: #999;'>⚠️ Delete this file (reset_admin_password.php) after use for security!</p>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
}
?>
