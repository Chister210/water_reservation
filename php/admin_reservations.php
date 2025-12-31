<?php
require_once __DIR__ . '/config.php';

// GET all reservations (Admin)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $conn = getDBConnection();
    
    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');
    
    $sql = "SELECT r.*, u.full_name as user_name 
            FROM reservations r 
            LEFT JOIN users u ON r.user_id = u.id";
    
    $conditions = [];
    $params = [];
    $types = '';
    
    if ($status !== 'all') {
        $conditions[] = "r.status = ?";
        $params[] = $status;
        $types .= 's';
    }
    
    if (!empty($search)) {
        $conditions[] = "(r.order_id LIKE ? OR r.full_name LIKE ? OR r.phone LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $types .= 'sss';
    }
    
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY r.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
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

// PUT - Update reservation status
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $reservation_id = intval($data['reservationId'] ?? 0);
    $status = trim($data['status'] ?? '');
    
    if ($reservation_id === 0 || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Get reservation details first
    $getStmt = $conn->prepare("SELECT user_id, order_id, full_name FROM reservations WHERE id = ?");
    $getStmt->bind_param("i", $reservation_id);
    $getStmt->execute();
    $result = $getStmt->get_result();
    $reservation = $result->fetch_assoc();
    $getStmt->close();
    
    if (!$reservation) {
        echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $reservation_id);
    
    if ($stmt->execute()) {
        // Create notification for user
        $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, type, title, message, reservation_id) VALUES (?, 'user', ?, ?, ?)");
        $notifTitle = "Reservation Status Updated";
        $statusText = ucfirst($status);
        $notifMessage = "Your reservation {$reservation['order_id']} has been updated to: {$statusText}";
        $notifStmt->bind_param("issi", $reservation['user_id'], $notifTitle, $notifMessage, $reservation_id);
        $notifStmt->execute();
        $notifStmt->close();
        
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
    
    $stmt->close();
    $conn->close();
}

// DELETE reservation
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $reservation_id = intval($_GET['id'] ?? 0);
    
    if ($reservation_id === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
        exit;
    }
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Reservation deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete reservation']);
    }
    
    $stmt->close();
    $conn->close();
}
?>
