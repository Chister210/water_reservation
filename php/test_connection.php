<?php
// Test database connection and signup
require_once __DIR__ . '/config.php';

$conn = getDBConnection();

if ($conn->connect_error) {
    echo json_encode([
        'success' => false, 
        'message' => 'Connection failed: ' . $conn->connect_error
    ]);
    exit;
}

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Users table does not exist. Please run setup_database.php first'
    ]);
    exit;
}

// Check table structure
$result = $conn->query("DESCRIBE users");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

echo json_encode([
    'success' => true,
    'message' => 'Database connected successfully',
    'database' => 'water_reservation_db',
    'table' => 'users',
    'columns' => $columns
]);

$conn->close();
?>
