<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = intval($data['userId'] ?? 0);
    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $rating = intval($data['rating'] ?? 0);
    $category = trim($data['category'] ?? '');
    $message = trim($data['message'] ?? '');
    
    // Validation
    if (empty($user_id) || empty($name) || empty($email) || empty($rating) || empty($category) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5']);
        exit;
    }
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, name, email, rating, category, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississ", $user_id, $name, $email, $rating, $category, $message);
    
    if ($stmt->execute()) {
        $feedback_id = $conn->insert_id;
        
        // Create notification for admin
        $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, type, title, message) VALUES (?, 'admin', ?, ?)");
        $notifTitle = "New Feedback Received";
        $ratingStars = str_repeat("⭐", $rating);
        $notifMessage = "New {$category} feedback from {$name}. Rating: {$ratingStars} ({$rating}/5)";
        $notifStmt->bind_param("iss", $user_id, $notifTitle, $notifMessage);
        $notifStmt->execute();
        $notifStmt->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Feedback submitted successfully'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit feedback']);
    }
    
    $stmt->close();
    $conn->close();
}

// GET feedback (Admin)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $conn = getDBConnection();
    
    $sql = "SELECT f.*, u.full_name as user_name FROM feedback f 
            LEFT JOIN users u ON f.user_id = u.id 
            ORDER BY f.created_at DESC";
    
    $result = $conn->query($sql);
    
    $feedback = [];
    while ($row = $result->fetch_assoc()) {
        $feedback[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'feedback' => $feedback
    ]);
    
    $conn->close();
}
?>
