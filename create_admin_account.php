<?php
/**
 * Create Admin Account Script
 * Run this file once to create a new admin account
 */

require_once __DIR__ . '/../php/config.php';

// Admin credentials
$username = 'admin';
$name = 'Admin User';
$email = 'admin@aquapure.com';
$password = 'admin123'; // Change this to your desired password
$role = 'administrator';

try {
    $conn = getDBConnection();
    
    // Check if admin already exists
    $checkStmt = $conn->prepare("SELECT id FROM admin_users WHERE email = ? OR username = ?");
    $checkStmt->bind_param("ss", $email, $username);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Error: Admin with this email or username already exists!\n";
        echo "Use a different email/username or delete the existing admin first.\n";
        $checkStmt->close();
        $conn->close();
        exit;
    }
    $checkStmt->close();
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new admin
    $stmt = $conn->prepare("INSERT INTO admin_users (username, name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $username, $name, $email, $hashedPassword, $role);
    
    if ($stmt->execute()) {
        $adminId = $conn->insert_id;
        echo "✓ Admin account created successfully!\n\n";
        echo "Login credentials:\n";
        echo "==================\n";
        echo "Username: $username\n";
        echo "Email: $email\n";
        echo "Password: $password\n";
        echo "Role: $role\n";
        echo "ID: $adminId\n";
        echo "\n";
        echo "You can now login at: http://localhost/water_reservation/admin/login.html\n";
        echo "\n⚠️  IMPORTANT: Delete this file (create_admin_account.php) after creating the admin for security!\n";
    } else {
        echo "Error creating admin account: " . $stmt->error . "\n";
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
