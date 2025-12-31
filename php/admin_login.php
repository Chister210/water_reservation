<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    
    // Validation
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Get admin by email - Fixed column names to match actual database
    $stmt = $conn->prepare("SELECT id, username, name, email, password, role FROM admin_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
        $stmt->close();
        $conn->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    
    // Verify password
    if (password_verify($password, $admin['password'])) {
        echo json_encode([
            'success' => true,
            'message' => 'Admin login successful',
            'admin' => [
                'id' => $admin['id'],
                'name' => $admin['name'] ?? $admin['username'], // Use name if available, fallback to username
                'email' => $admin['email'],
                'role' => $admin['role'] ?? 'admin' // Use role if available, fallback to 'admin'
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
    }
    
    $stmt->close();
    $conn->close();
}
?>
