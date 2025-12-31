<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = intval($data['userId'] ?? 0);
    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $subject = trim($data['subject'] ?? '');
    $message = trim($data['message'] ?? '');
    
    // Validation
    if (empty($user_id) || empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Generate unique ticket ID
    $ticket_id = 'TKT-' . time() . rand(100, 999);
    
    $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, ticket_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $user_id, $ticket_id, $name, $email, $subject, $message);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Support ticket created successfully',
            'ticketId' => $ticket_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create support ticket']);
    }
    
    $stmt->close();
    $conn->close();
}

// GET support tickets
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = intval($_GET['userId'] ?? 0);
    
    $conn = getDBConnection();
    
    if ($user_id > 0) {
        // Get tickets for specific user
        $stmt = $conn->prepare("SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        // Get all tickets (Admin)
        $sql = "SELECT st.*, u.full_name as user_name FROM support_tickets st 
                LEFT JOIN users u ON st.user_id = u.id 
                ORDER BY st.created_at DESC";
        $result = $conn->query($sql);
    }
    
    $tickets = [];
    while ($row = $result->fetch_assoc()) {
        $tickets[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'tickets' => $tickets
    ]);
    
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>
