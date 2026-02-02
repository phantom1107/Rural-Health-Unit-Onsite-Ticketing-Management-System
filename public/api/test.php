<?php
/**
 * Test API endpoint to debug JSON issues
 */

// Try to load Composer autoloader, fallback to simple autoloader
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../../app/autoload.php';
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    // Test basic functionality
    $testData = [
        'success' => true,
        'message' => 'API is working',
        'timestamp' => date('Y-m-d H:i:s'),
        'method' => $_SERVER['REQUEST_METHOD'],
        'action' => $_GET['action'] ?? 'test'
    ];
    
    // Test database connection
    try {
        $db = new PDO(
            'mysql:host=' . ($_ENV['DB_HOST'] ?? 'localhost') . ';dbname=' . ($_ENV['DB_NAME'] ?? 'rhu'),
            $_ENV['DB_USER'] ?? 'root',
            $_ENV['DB_PASS'] ?? ''
        );
        $testData['database'] = 'connected';
    } catch (Exception $e) {
        $testData['database'] = 'error: ' . $e->getMessage();
    }
    
    // Test class loading
    try {
        if (class_exists('App\Models\Patient')) {
            $testData['patient_model'] = 'loaded';
        } else {
            $testData['patient_model'] = 'not found';
        }
        
        if (class_exists('App\Models\Ticket')) {
            $testData['ticket_model'] = 'loaded';
        } else {
            $testData['ticket_model'] = 'not found';
        }
    } catch (Exception $e) {
        $testData['class_loading'] = 'error: ' . $e->getMessage();
    }
    
    echo json_encode($testData);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
?>
