<?php
require_once 'app/autoload.php';

use App\Models\Ticket;

$ticketModel = new Ticket();

// Check what dates have data
$dates = $ticketModel->db->fetchAll('SELECT DISTINCT DATE(created_at) as date FROM tickets ORDER BY created_at DESC LIMIT 5');

echo "Available ticket dates:\n";
print_r($dates);

echo "\nToday's date: " . date('Y-m-d') . "\n";

// Try different dates
if (is_array($dates) && count($dates) > 0) {
    $testDate = $dates[0]['date'];
    echo "\nGetting queue for: $testDate\n";
    $queue = $ticketModel->getQueueByDate($testDate);
    echo "Queue count: " . count($queue) . "\n";
    if (count($queue) > 0) {
        echo "First item: " . json_encode($queue[0]) . "\n";
    }
}
?>
