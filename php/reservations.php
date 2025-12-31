<?php
require_once __DIR__ . '/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = intval($data['userId'] ?? 0);
    $full_name = trim($data['fullName'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $address = trim($data['address'] ?? '');
    $service = trim($data['service'] ?? '');
    $quantity = intval($data['quantity'] ?? 0);
    $date = trim($data['date'] ?? '');
    $time = trim($data['time'] ?? '');
    $payment = trim($data['payment'] ?? '');
    $total = floatval($data['totalAmount'] ?? 0);
    $notes = trim($data['notes'] ?? '');
    
    // Validation
    if (empty($user_id) || empty($full_name) || empty($phone) || empty($email) || 
        empty($address) || empty($service) || empty($date) || empty($time) || empty($payment)) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Generate unique order ID
    $order_id = 'RES-' . time() . rand(100, 999);
    
    // Insert reservation - Fixed column names to match actual database table
    $stmt = $conn->prepare("INSERT INTO reservations 
        (user_id, order_id, full_name, phone, email, address, service, 
         quantity, delivery_date, delivery_time, total_price, notes) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("issssssisdds", 
        $user_id, $order_id, $full_name, $phone, $email, $address, 
        $service, $quantity, $date, $time, $total, $notes
    );
    
    if ($stmt->execute()) {
        $reservation_id = $conn->insert_id;
        
        // Create notification for admin
        $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, type, title, message, reservation_id) VALUES (?, 'admin', ?, ?, ?)");
        $notifTitle = "New Reservation Received";
        $notifMessage = "New reservation {$order_id} from {$full_name}. Service: " . ucfirst($service) . ", Quantity: {$quantity}";
        $notifStmt->bind_param("issi", $user_id, $notifTitle, $notifMessage, $reservation_id);
        $notifStmt->execute();
        $notifStmt->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Reservation created successfully',
            'reservation' => [
                'id' => $reservation_id,
                'orderId' => $order_id,
                'status' => 'pending'
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create reservation']);
    }
    
    $stmt->close();
    $conn->close();
}

// GET request - Fetch user reservations
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = intval($_GET['userId'] ?? 0);
    
    if ($user_id === 0) {
        echo json_encode(['success' => false, 'message' => 'User ID required']);
        exit;
    }
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'reservations' => $reservations
    ]);
    
    $stmt->close();
    $conn->close();
}
?>
