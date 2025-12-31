<?php
require_once __DIR__ . '/config.php';

// GET dashboard statistics
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $conn = getDBConnection();
    
    // Total reservations
    $total_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count'];
    
    // Pending reservations
    $pending_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'")->fetch_assoc()['count'];
    
    // Completed reservations
    $completed_reservations = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'completed'")->fetch_assoc()['count'];
    
    // Total users
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    
    // Total revenue - Fixed: use total_price instead of total_amount
    $total_revenue = $conn->query("SELECT SUM(total_price) as total FROM reservations WHERE status IN ('completed', 'delivered')")->fetch_assoc()['total'] ?? 0;
    
    // Recent reservations
    $recent_reservations = $conn->query("SELECT r.*, u.full_name as user_name FROM reservations r 
                                        LEFT JOIN users u ON r.user_id = u.id 
                                        ORDER BY r.created_at DESC LIMIT 5");
    $recent = [];
    while ($row = $recent_reservations->fetch_assoc()) {
        $recent[] = $row;
    }
    
    // Monthly revenue (last 6 months)
    $monthly_revenue = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $result = $conn->query("SELECT SUM(total_price) as total FROM reservations 
                                WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month' 
                                AND status IN ('completed', 'delivered')")->fetch_assoc();
        $monthly_revenue[] = [
            'month' => date('M Y', strtotime("-$i months")),
            'revenue' => floatval($result['total'] ?? 0)
        ];
    }
    
    // Status breakdown
    $status_breakdown = [];
    $status_query = $conn->query("SELECT status, COUNT(*) as count FROM reservations GROUP BY status");
    while ($row = $status_query->fetch_assoc()) {
        $status_breakdown[$row['status']] = intval($row['count']);
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_reservations' => $total_reservations,
            'pending_reservations' => $pending_reservations,
            'completed_reservations' => $completed_reservations,
            'total_users' => $total_users,
            'total_revenue' => floatval($total_revenue),
            'recent_reservations' => $recent,
            'monthly_revenue' => $monthly_revenue,
            'status_breakdown' => $status_breakdown
        ]
    ]);
    
    $conn->close();
}
?>
