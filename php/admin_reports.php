<?php
require_once __DIR__ . '/config.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$action = $_GET['action'] ?? '';
$startDate = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
$endDate = $_GET['end'] ?? date('Y-m-d');

switch($action) {
    case 'stats':
        try {
            // Total Revenue
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_price), 0) as total_revenue FROM reservations WHERE DATE(created_at) BETWEEN ? AND ?");
            $stmt->execute([$startDate, $endDate]);
            $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];
            
            // Total Orders
            $stmt = $pdo->prepare("SELECT COUNT(*) as total_orders FROM reservations WHERE DATE(created_at) BETWEEN ? AND ?");
            $stmt->execute([$startDate, $endDate]);
            $totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];
            
            // Average Order Value
            $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
            
            // Pending Orders
            $stmt = $pdo->prepare("SELECT COUNT(*) as pending_orders FROM reservations WHERE status = 'pending' AND DATE(created_at) BETWEEN ? AND ?");
            $stmt->execute([$startDate, $endDate]);
            $pendingOrders = $stmt->fetch(PDO::FETCH_ASSOC)['pending_orders'];
            
            echo json_encode([
                'success' => true,
                'totalRevenue' => number_format($totalRevenue, 2, '.', ''),
                'totalOrders' => $totalOrders,
                'avgOrderValue' => number_format($avgOrderValue, 2, '.', ''),
                'pendingOrders' => $pendingOrders
            ]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'sales':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as orders,
                    SUM(total_price) as revenue,
                    AVG(total_price) as avg_order
                FROM reservations 
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY DATE(created_at)
                ORDER BY date DESC
            ");
            $stmt->execute([$startDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'customer':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    u.full_name,
                    u.email,
                    COUNT(r.id) as total_orders,
                    COALESCE(SUM(r.total_price), 0) as total_spent,
                    MAX(r.created_at) as last_order
                FROM users u
                LEFT JOIN reservations r ON u.id = r.user_id AND DATE(r.created_at) BETWEEN ? AND ?
                GROUP BY u.id
                HAVING total_orders > 0
                ORDER BY total_spent DESC
                LIMIT 50
            ");
            $stmt->execute([$startDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'product':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    service as service_type,
                    SUM(quantity) as total_quantity,
                    SUM(total_price) as revenue,
                    COUNT(*) as orders
                FROM reservations 
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY service
                ORDER BY revenue DESC
            ");
            $stmt->execute([$startDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'payment':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    'Cash on Delivery' as payment_method,
                    COUNT(*) as transactions,
                    SUM(total_price) as total_amount
                FROM reservations 
                WHERE DATE(created_at) BETWEEN ? AND ?
            ");
            $stmt->execute([$startDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'delivery':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    service as service_type,
                    COUNT(*) as total_deliveries,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    ROUND((SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as success_rate
                FROM reservations 
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY service
                ORDER BY total_deliveries DESC
            ");
            $stmt->execute([$startDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    case 'growth':
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as month,
                    COUNT(*) as orders,
                    SUM(total_price) as revenue
                FROM reservations 
                WHERE DATE(created_at) BETWEEN DATE_SUB(?, INTERVAL 6 MONTH) AND ?
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month DESC
                LIMIT 6
            ");
            $stmt->execute([$endDate, $endDate]);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format month names
            foreach($data as &$row) {
                $row['month'] = date('F Y', strtotime($row['month'] . '-01'));
            }
            
            echo json_encode(['success' => true, 'data' => $data]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
