<?php
// Create test user with proper password hash
$password = 'test123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: test123\n";
echo "Hash: $hash\n\n";

// Now insert into database
$conn = new mysqli('localhost', 'root', '', 'water_reservation_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, status) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE password = ?");
$full_name = 'Demo User';
$email = 'demo@test.com';
$phone = '0987654321';
$status = 'active';

$stmt->bind_param("ssssss", $full_name, $email, $phone, $hash, $status, $hash);

if ($stmt->execute()) {
    echo "Test user created/updated successfully!\n";
    echo "Email: demo@test.com\n";
    echo "Password: test123\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
