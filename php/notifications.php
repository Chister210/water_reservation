<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/config.php';

$conn = getDBConnection();

// GET - Fetch notifications
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = intval($_GET['user_id'] ?? 0);
    $adminId = intval($_GET['admin_id'] ?? 0);
    $type = $_GET['type'] ?? '';
    
    if ($type === 'user' && $userId > 0) {
        $stmt = $conn->prepare("
            SELECT n.*, r.order_id 
            FROM notifications n
            LEFT JOIN reservations r ON n.reservation_id = r.id
            WHERE n.user_id = ? AND n.type = 'user'
            ORDER BY n.created_at DESC
            LIMIT 50
        ");
        $stmt->bind_param("i", $userId);
    } elseif ($type === 'admin') {
        $stmt = $conn->prepare("
            SELECT n.*, r.order_id, u.full_name as customer_name
            FROM notifications n
            LEFT JOIN reservations r ON n.reservation_id = r.id
            LEFT JOIN users u ON n.user_id = u.id
            WHERE n.type = 'admin'
            ORDER BY n.created_at DESC
            LIMIT 50
        ");
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        exit;
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    
    // Get unread count
    if ($type === 'user' && $userId > 0) {
        $countStmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = ? AND type = 'user' AND is_read = 0");
        $countStmt->bind_param("i", $userId);
    } else {
        $countStmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE type = 'admin' AND is_read = 0");
    }
    
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $unreadCount = $countResult->fetch_assoc()['unread_count'];
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications,
        'unread_count' => $unreadCount
    ]);
    
    $stmt->close();
    $countStmt->close();
}

// POST - Create notification
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $userId = intval($data['user_id'] ?? 0);
    $adminId = intval($data['admin_id'] ?? 0);
    $type = $data['type'] ?? '';
    $title = trim($data['title'] ?? '');
    $message = trim($data['message'] ?? '');
    $reservationId = intval($data['reservation_id'] ?? 0);
    
    if (empty($type) || empty($title) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, admin_id, type, title, message, reservation_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssi", $userId, $adminId, $type, $title, $message, $reservationId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Notification created']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create notification']);
    }
    
    $stmt->close();
}

// PUT - Mark as read
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $notificationId = intval($data['notification_id'] ?? 0);
    $markAll = $data['mark_all'] ?? false;
    $userId = intval($data['user_id'] ?? 0);
    $type = $data['type'] ?? '';
    
    if ($markAll) {
        if ($type === 'user' && $userId > 0) {
            $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND type = 'user'");
            $stmt->bind_param("i", $userId);
        } elseif ($type === 'admin') {
            $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE type = 'admin'");
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            exit;
        }
    } else {
        if ($notificationId === 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
            exit;
        }
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $stmt->bind_param("i", $notificationId);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Notification(s) marked as read']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update notification']);
    }
    
    $stmt->close();
}

// DELETE - Delete notification
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $notificationId = intval($_GET['id'] ?? 0);
    
    if ($notificationId === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ?");
    $stmt->bind_param("i", $notificationId);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Notification deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete notification']);
    }
    
    $stmt->close();
}

$conn->close();
?>
