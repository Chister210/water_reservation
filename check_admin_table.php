<?php
require_once __DIR__ . '/php/config.php';

echo "<h2>Admin Users Table Check</h2>";

try {
    $conn = getDBConnection();
    
    // Check table structure
    echo "<h3>Table Structure:</h3>";
    $result = $conn->query("DESCRIBE admin_users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "<td>{$row['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Try to insert admin
    echo "<h3>Attempting to Insert Admin...</h3>";
    
    $username = 'admin';
    $name = 'Admin User';
    $email = 'admin@aquapure.com';
    $password = '$2y$10$B9WJJx357/bH3IcEAEUKBuM7kJUmf3eY.Uk/FMyriwE.4mqgEN/a2';
    $role = 'administrator';
    
    // Check if already exists
    $checkStmt = $conn->prepare("SELECT id, username, email FROM admin_users WHERE username = ? OR email = ?");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        echo "<p style='color: orange;'>⚠️ Admin already exists:</p>";
        while ($existing = $checkResult->fetch_assoc()) {
            echo "<pre>";
            print_r($existing);
            echo "</pre>";
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO admin_users (username, name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $username, $name, $email, $password, $role);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✓ Admin created successfully! ID: " . $conn->insert_id . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
    $checkStmt->close();
    
    // Show all admins
    echo "<h3>Current Admin Users:</h3>";
    $result = $conn->query("SELECT id, username, name, email, role, created_at FROM admin_users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['role']}</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
