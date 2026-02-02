<?php
require_once 'app/autoload.php';

use App\Models\Ticket;

$ticketModel = new Ticket();

echo "Today's date: " . date('Y-m-d') . "\n\n";

$todayQueue = $ticketModel->getQueueByDate(date('Y-m-d'));

echo "Queue count: " . count($todayQueue) . "\n";

if (count($todayQueue) > 0) {
    foreach ($todayQueue as $idx => $ticket) {
        echo "\n=== Ticket " . ($idx + 1) . " ===\n";
        echo "ID: " . $ticket['id'] . "\n";
        echo "Ticket No: " . $ticket['ticket_no'] . "\n";
        echo "Status: " . $ticket['status'] . "\n";
        echo "Name: " . $ticket['first_name'] . " " . $ticket['last_name'] . "\n";
        echo "Created At: " . $ticket['created_at'] . "\n";
        
        // Calculate wait time
        $created = new DateTime($ticket['created_at']);
        $now = new DateTime();
        $interval = $now->diff($created);
        echo "Wait Time: " . $interval->format('%i minutes %s seconds') . "\n";
    }
} else {
    echo "\nNO TICKETS FOR TODAY!\n";
}

// Also check if there are ANY tickets in the database
echo "\n\n=== ALL TICKETS IN DATABASE ===\n";
echo "This would require database access. Check phpMyAdmin instead.\n";
?>
