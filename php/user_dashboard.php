<?php
require_once __DIR__ . '/config.php';

// GET user dashboard statistics
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = intval($_GET['userId'] ?? 0);
    
    if ($userId === 0) {
        echo json_encode(['success' => false, 'message' => 'User ID required']);
        exit;
    }
    
    $conn = getDBConnection();
    
    // Total orders
    $total_orders = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE user_id = $userId")->fetch_assoc()['count'];
    
    // Pending orders
    $pending_orders = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE user_id = $userId AND status = 'pending'")->fetch_assoc()['count'];
    
    // Completed orders
    $completed_orders = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE user_id = $userId AND status = 'completed'")->fetch_assoc()['count'];
    
    // Total spent
    $total_spent = $conn->query("SELECT COALESCE(SUM(total_price), 0) as total FROM reservations WHERE user_id = $userId")->fetch_assoc()['total'];
    
    // Recent orders
    $recent_query = $conn->query("SELECT * FROM reservations WHERE user_id = $userId ORDER BY created_at DESC LIMIT 5");
    $recent_orders = [];
    while ($row = $recent_query->fetch_assoc()) {
        $recent_orders[] = $row;
    }
    
    // Order history by month (last 6 months)
    $monthly_orders = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $result = $conn->query("SELECT COUNT(*) as count FROM reservations 
                                WHERE user_id = $userId 
                                AND DATE_FORMAT(created_at, '%Y-%m') = '$month'")->fetch_assoc();
        $monthly_orders[] = [
            'month' => date('M Y', strtotime("-$i months")),
            'orders' => intval($result['count'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_orders' => $total_orders,
            'pending_orders' => $pending_orders,
            'completed_orders' => $completed_orders,
            'total_spent' => floatval($total_spent),
            'recent_orders' => $recent_orders,
            'monthly_orders' => $monthly_orders
        ]
    ]);
    
    $conn->close();
}
?>
