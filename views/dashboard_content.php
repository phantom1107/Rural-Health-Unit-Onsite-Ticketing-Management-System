<?php
require_once __DIR__ . '/../app/autoload.php';
use App\Models\Ticket;
use App\Models\Patient;

$ticketModel = new Ticket();
$patientModel = new Patient();

// Get today's queue and stats
$todayQueue = $ticketModel->getTodayQueue();

// Calculate stats
$totalTickets = count($todayQueue);
$waitingCount = 0;
$servingCount = 0;
$servedCount = 0;

foreach ($todayQueue as $ticket) {
    switch ($ticket['status']) {
        case 'waiting':
            $waitingCount++;
            break;
        case 'serving':
            $servingCount++;
            break;
        case 'served':
            $servedCount++;
            break;
    }
}
?>

<!-- Stats Counters -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Tickets</h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?php echo $totalTickets; ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Waiting</h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?php echo $waitingCount; ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Now Serving</h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?php echo $servingCount; ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Served Today</h5>
                <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="ps-3">
                        <h6><?php echo $servedCount; ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Queue Table -->
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Ticket #</th>
                <th>Patient</th>
                <th>Service</th>
                <th>Status</th>
                <th>Wait Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($todayQueue)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">No patients in queue</td>
            </tr>
            <?php else: ?>
                <?php foreach ($todayQueue as $ticket): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ticket['ticket_no']); ?></td>
                    <td><?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($ticket['service_type']); ?></td>
                    <td><span class="badge <?php echo getStatusClass($ticket['status']); ?>"><?php echo htmlspecialchars($ticket['status']); ?></span></td>
                    <td><?php echo $ticket['estimate_wait_minutes'] ?? 0; ?> mins</td>
                    <td>
                        <?php if ($ticket['status'] === 'waiting'): ?>
                            <button class="btn btn-sm btn-outline-primary" onclick="callTicket(<?php echo $ticket['id']; ?>)">Call</button>
                        <?php elseif ($ticket['status'] === 'called'): ?>
                            <button class="btn btn-sm btn-outline-success" onclick="serveTicket(<?php echo $ticket['id']; ?>)">Serve</button>
                            <button class="btn btn-sm btn-outline-warning" onclick="requeueTicket(<?php echo $ticket['id']; ?>)">Requeue</button>
                        <?php elseif ($ticket['status'] === 'serving'): ?>
                            <button class="btn btn-sm btn-outline-success" onclick="serveTicket(<?php echo $ticket['id']; ?>)">Complete</button>
                        <?php endif; ?>
                        
                        <?php if (!in_array($ticket['status'], ['served', 'cancelled'])): ?>
                            <button class="btn btn-sm btn-outline-danger" onclick="cancelTicket(<?php echo $ticket['id']; ?>)">Cancel</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
// Refresh page every 30 seconds
setInterval(function() {
    window.location.reload();
}, 30000);
</script>