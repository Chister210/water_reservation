<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/config.php';

$response = [
    'phpVersion' => phpversion(),
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'dbConnected' => false,
    'tablesExist' => false,
    'tableCount' => 0,
    'adminExists' => false,
    'errors' => []
];

// Check database connection
try {
    $conn = getDBConnection();
    $response['dbConnected'] = true;

    // Check if required tables exist
    $requiredTables = ['users', 'admin_users', 'reservations', 'notifications', 'feedback', 'products'];
    $existingTables = [];

    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_array()) {
        $existingTables[] = $row[0];
    }

    $response['tableCount'] = count($existingTables);
    
    // Check if all required tables exist
    $missingTables = array_diff($requiredTables, $existingTables);
    $response['tablesExist'] = empty($missingTables);
    
    if (count($missingTables) > 0) {
        $response['errors'][] = 'Missing tables: ' . implode(', ', $missingTables);
    }

    // Check if admin account exists
    $adminCheck = $conn->query("SELECT COUNT(*) as count FROM admin_users");
    if ($adminCheck) {
        $adminRow = $adminCheck->fetch_assoc();
        $response['adminExists'] = $adminRow['count'] > 0;
        
        if ($adminRow['count'] == 0) {
            $response['errors'][] = 'No admin account found. Please import the database.';
        }
    }

    $conn->close();

} catch (Exception $e) {
    $response['errors'][] = 'Database error: ' . $e->getMessage();
}

// PHP version check
if (version_compare(phpversion(), '7.4.0', '<')) {
    $response['errors'][] = 'PHP version should be 7.4 or higher';
}

echo json_encode($response);
?>
