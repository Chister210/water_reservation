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

// Create settings table if it doesn't exist
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS system_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
} catch(PDOException $e) {
    // Table might already exist
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    if ($action === 'get') {
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM system_settings");
            $settings = [];
            
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            
            echo json_encode(['success' => true, 'settings' => $settings]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    
    try {
        switch($action) {
            case 'save_business':
                saveSetting($pdo, 'business_name', $input['business_name']);
                saveSetting($pdo, 'business_email', $input['business_email']);
                saveSetting($pdo, 'business_phone', $input['business_phone']);
                saveSetting($pdo, 'business_hours', $input['business_hours']);
                saveSetting($pdo, 'business_address', $input['business_address']);
                echo json_encode(['success' => true, 'message' => 'Business information saved']);
                break;
                
            case 'save_service':
                saveSetting($pdo, 'express_service', $input['express_service']);
                saveSetting($pdo, 'subscription_service', $input['subscription_service']);
                saveSetting($pdo, 'walkin_service', $input['walkin_service']);
                saveSetting($pdo, 'min_order', $input['min_order']);
                saveSetting($pdo, 'delivery_radius', $input['delivery_radius']);
                echo json_encode(['success' => true, 'message' => 'Service settings saved']);
                break;
                
            case 'save_payment':
                saveSetting($pdo, 'gcash_enabled', $input['gcash_enabled']);
                saveSetting($pdo, 'paymaya_enabled', $input['paymaya_enabled']);
                saveSetting($pdo, 'cod_enabled', $input['cod_enabled']);
                saveSetting($pdo, 'gcash_number', $input['gcash_number']);
                saveSetting($pdo, 'paymaya_number', $input['paymaya_number']);
                echo json_encode(['success' => true, 'message' => 'Payment settings saved']);
                break;
                
            case 'save_notifications':
                saveSetting($pdo, 'email_notifications', $input['email_notifications']);
                saveSetting($pdo, 'sms_notifications', $input['sms_notifications']);
                saveSetting($pdo, 'order_notifications', $input['order_notifications']);
                echo json_encode(['success' => true, 'message' => 'Notification settings saved']);
                break;
                
            case 'save_system':
                saveSetting($pdo, 'theme_color', $input['theme_color']);
                saveSetting($pdo, 'date_format', $input['date_format']);
                saveSetting($pdo, 'time_format', $input['time_format']);
                saveSetting($pdo, 'currency', $input['currency']);
                echo json_encode(['success' => true, 'message' => 'System preferences saved']);
                break;
                
            case 'reset':
                $pdo->exec("DELETE FROM system_settings");
                
                // Set default values
                $defaults = [
                    'business_name' => 'AquaPure Water Station',
                    'business_email' => 'info@aquapure.com',
                    'business_phone' => '+63 912 345 6789',
                    'business_hours' => '8:00 AM - 6:00 PM',
                    'business_address' => '123 Water Street, Manila, Philippines',
                    'express_service' => '1',
                    'subscription_service' => '1',
                    'walkin_service' => '1',
                    'min_order' => '100',
                    'delivery_radius' => '10',
                    'gcash_enabled' => '1',
                    'paymaya_enabled' => '1',
                    'cod_enabled' => '1',
                    'gcash_number' => '09123456789',
                    'paymaya_number' => '09123456789',
                    'email_notifications' => '1',
                    'sms_notifications' => '0',
                    'order_notifications' => '1',
                    'theme_color' => '#3B82F6',
                    'date_format' => 'MM/DD/YYYY',
                    'time_format' => '12',
                    'currency' => '₱'
                ];
                
                foreach($defaults as $key => $value) {
                    saveSetting($pdo, $key, $value);
                }
                
                echo json_encode(['success' => true, 'message' => 'Settings reset to defaults']);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
                break;
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function saveSetting($pdo, $key, $value) {
    $stmt = $pdo->prepare("
        INSERT INTO system_settings (setting_key, setting_value) 
        VALUES (?, ?) 
        ON DUPLICATE KEY UPDATE setting_value = ?
    ");
    $stmt->execute([$key, $value, $value]);
}
?>
