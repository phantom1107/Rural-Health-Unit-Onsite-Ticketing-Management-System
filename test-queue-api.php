<?php
/**
 * Test queue API to debug why queue data is not showing
 */

echo "<h1>Queue API Test</h1>";

// Test the API endpoint directly
echo "<h2>1. Testing Queue API Endpoint</h2>";
echo "<p>Testing: <code>/RHU%20SYSTEM/public/api/queue.php?action=today</code></p>";

$url = 'http://localhost/RHU%20SYSTEM/public/api/queue.php?action=today';
$response = file_get_contents($url);

echo "<h3>Raw Response:</h3>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

echo "<h3>JSON Decoded:</h3>";
$data = json_decode($response, true);
if ($data) {
    echo "<pre>" . print_r($data, true) . "</pre>";
} else {
    echo "<p style='color: red;'>Failed to decode JSON</p>";
}

echo "<h2>2. Testing Database Directly</h2>";

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

try {
    $db = new PDO(
        'mysql:host=' . ($_ENV['DB_HOST'] ?? 'localhost') . ';dbname=' . ($_ENV['DB_NAME'] ?? 'rhu'),
        $_ENV['DB_USER'] ?? 'root',
        $_ENV['DB_PASS'] ?? ''
    );
    
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Check if tickets table exists
    $stmt = $db->query("SHOW TABLES LIKE 'tickets'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Tickets table exists</p>";
        
        // Check total tickets
        $stmt = $db->query("SELECT COUNT(*) as total FROM tickets");
        $result = $stmt->fetch();
        echo "<p><strong>Total tickets in database:</strong> " . $result['total'] . "</p>";
        
        // Check today's tickets
        $stmt = $db->query("SELECT COUNT(*) as today FROM tickets WHERE DATE(created_at) = CURDATE()");
        $result = $stmt->fetch();
        echo "<p><strong>Today's tickets:</strong> " . $result['today'] . "</p>";
        
        // Show recent tickets
        $stmt = $db->query("SELECT * FROM tickets ORDER BY created_at DESC LIMIT 5");
        $tickets = $stmt->fetchAll();
        
        if (count($tickets) > 0) {
            echo "<h3>Recent Tickets:</h3>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Ticket No</th><th>Patient ID</th><th>Status</th><th>Created</th></tr>";
            foreach ($tickets as $ticket) {
                echo "<tr>";
                echo "<td>" . $ticket['id'] . "</td>";
                echo "<td>" . $ticket['ticket_no'] . "</td>";
                echo "<td>" . $ticket['patient_id'] . "</td>";
                echo "<td>" . $ticket['status'] . "</td>";
                echo "<td>" . $ticket['created_at'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>⚠ No tickets found in database</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Tickets table does not exist</p>";
    }
    
    // Check patients table
    $stmt = $db->query("SHOW TABLES LIKE 'patients'");
    if ($stmt->rowCount() > 0) {
        $stmt = $db->query("SELECT COUNT(*) as total FROM patients");
        $result = $stmt->fetch();
        echo "<p><strong>Total patients:</strong> " . $result['total'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Patients table does not exist</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

echo "<h2>3. Test Model Classes</h2>";

try {
    $ticketModel = new App\Models\Ticket();
    echo "<p style='color: green;'>✓ Ticket model loaded</p>";
    
    $queue = $ticketModel->getTodayQueue();
    echo "<p><strong>Today's queue (via model):</strong> " . count($queue) . " tickets</p>";
    
    if (count($queue) > 0) {
        echo "<h3>Queue Data:</h3>";
        echo "<pre>" . print_r($queue, true) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Model error: " . $e->getMessage() . "</p>";
}

echo "<h2>4. Next Steps</h2>";
echo "<ul>";
echo "<li><a href='/RHU%20SYSTEM/queue-status.php'>Go to Queue Status</a></li>";
echo "<li><a href='/RHU%20SYSTEM/simple-register.php'>Register a new patient</a></li>";
echo "<li><a href='/RHU%20SYSTEM/fix-database.php'>Fix database issues</a></li>";
echo "</ul>";
?>
