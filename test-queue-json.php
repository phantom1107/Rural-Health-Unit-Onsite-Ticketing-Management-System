<?php
require_once 'app/autoload.php';

use App\Models\Ticket;

$ticketModel = new Ticket();

// Get today's queue
$todayQueue = $ticketModel->getQueueByDate(date('Y-m-d'));

echo "<h1>JSON Output Test</h1>";
echo "<h2>PHP Array Structure:</h2>";
echo "<pre>";
print_r($todayQueue);
echo "</pre>";

echo "<h2>JSON Encoded Output:</h2>";
$json = json_encode($todayQueue);
echo "<pre>" . htmlspecialchars($json) . "</pre>";

echo "<h2>Individual Item Check:</h2>";
if (is_array($todayQueue) && count($todayQueue) > 0) {
    $first = $todayQueue[0];
    echo "First item array: <pre>";
    print_r($first);
    echo "</pre>";
    
    echo "Keys in first item: " . implode(", ", array_keys((array)$first));
    echo "<br>";
    echo "Has 'id' key? " . (isset($first['id']) || isset($first->id) ? 'YES' : 'NO');
    echo "<br>";
    echo "ID value: " . ($first['id'] ?? $first->id ?? 'MISSING');
}
?>
