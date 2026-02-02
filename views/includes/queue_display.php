<?php
// This file should be included after setting $selectedDate variable
if (!isset($selectedDate)) {
    $selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
}

require_once __DIR__ . '/../../app/autoload.php';
use App\Models\Ticket;

$ticketModel = new Ticket();
$queue = $ticketModel->getQueueByDate($selectedDate);
$stats = $ticketModel->getQueueStatsByDate($selectedDate);

// Calculate stats
$waitingCount = 0;
$calledCount = 0;
$servingCount = 0;
$servedCount = 0;

foreach ($queue as $ticket) {
    switch ($ticket['status']) {
        case 'waiting': $waitingCount++; break;
        case 'called': $calledCount++; break;
        case 'serving': $servingCount++; break;
        case 'served': $servedCount++; break;
    }
}

function getStatusClass($status) {
    switch($status) {
        case 'waiting': return 'bg-warning';
        case 'called': return 'bg-info';
        case 'serving': return 'bg-success';
        case 'served': return 'bg-secondary';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-light text-dark';
    }
}
?>