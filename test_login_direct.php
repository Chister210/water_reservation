<?php
// Direct login test script
echo "Testing Admin Login...\n\n";

// Test data
$email = 'admin@aquapure.com';
$password = 'admin123';

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['CONTENT_TYPE'] = 'application/json';

// Set POST data
$postData = json_encode([
    'email' => $email,
    'password' => $password
]);

// Temporarily override php://input
$GLOBALS['test_input'] = $postData;

// Capture output
ob_start();
include 'admin_login.php';
$output = ob_get_clean();

echo "Response:\n";
echo $output . "\n";

// Test user login too
echo "\n\nTesting User Login...\n\n";
$email = 'test@gmail.com';
$password = 'test123'; // You may need to know the actual password

$postData = json_encode([
    'email' => $email,
    'password' => $password
]);

$GLOBALS['test_input'] = $postData;

ob_start();
include 'login.php';
$output = ob_get_clean();

echo "Response:\n";
echo $output . "\n";
?>
