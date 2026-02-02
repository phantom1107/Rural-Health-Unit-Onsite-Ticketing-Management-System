<?php
/**
 * Simple queue display - bypasses API issues
 */

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

// Start session
App\Security::startSecureSession();

try {
    $ticketModel = new App\Models\Ticket();
    $queue = $ticketModel->getTodayQueue();
    $stats = $ticketModel->getQueueStats();
} catch (Exception $e) {
    $queue = [];
    $stats = [
        'total_tickets' => 0,
        'waiting_count' => 0,
        'called_count' => 0,
        'serving_count' => 0,
        'served_count' => 0,
        'avg_wait_time' => 0
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Status - RHU Nagcarlan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/RHU%20SYSTEM/">
                <i class="bi bi-hospital me-2"></i>
                RHU Nagcarlan
            </a>
            
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/RHU%20SYSTEM/">
                    <i class="bi bi-house me-1"></i>Home
                </a>
                <a class="nav-link" href="/RHU%20SYSTEM/simple-register.php">
                    <i class="bi bi-person-plus me-1"></i>Register
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-list-ul me-2"></i>
                            Live Queue Status
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <!-- Queue Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-clock display-4 mb-2"></i>
                                        <h5><?= $stats['waiting_count'] ?></h5>
                                        <p class="mb-0">Waiting</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-telephone display-4 mb-2"></i>
                                        <h5><?= $stats['called_count'] ?></h5>
                                        <p class="mb-0">Called</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-person-check display-4 mb-2"></i>
                                        <h5><?= $stats['serving_count'] ?></h5>
                                        <p class="mb-0">Serving</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-check-circle display-4 mb-2"></i>
                                        <h5><?= $stats['served_count'] ?></h5>
                                        <p class="mb-0">Served</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Queue -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">
                                    <i class="bi bi-list-ol me-2"></i>
                                    Current Queue (<?= count($queue) ?> tickets)
                                </h5>
                                
                                <?php if (count($queue) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Ticket #</th>
                                                    <th>Patient Name</th>
                                                    <th>Service</th>
                                                    <th>Status</th>
                                                    <th>Wait Time</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($queue as $ticket): ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-primary"><?= htmlspecialchars($ticket['ticket_no']) ?></span>
                                                        </td>
                                                        <td><?= htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']) ?></td>
                                                        <td><?= ucfirst($ticket['service_type']) ?></td>
                                                        <td>
                                                            <?php
                                                            $statusClass = match($ticket['status']) {
                                                                'waiting' => 'bg-warning',
                                                                'called' => 'bg-info',
                                                                'serving' => 'bg-success',
                                                                'served' => 'bg-secondary',
                                                                'cancelled' => 'bg-danger',
                                                                default => 'bg-light text-dark'
                                                            };
                                                            ?>
                                                            <span class="badge <?= $statusClass ?>"><?= ucfirst($ticket['status']) ?></span>
                                                        </td>
                                                        <td><?= $ticket['estimate_wait_minutes'] ?> min</td>
                                                        <td><?= date('H:i', strtotime($ticket['created_at'])) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                                        <h5 class="text-muted">No patients in queue</h5>
                                        <p class="text-muted">Register a patient to see them in the queue</p>
                                        <a href="/RHU%20SYSTEM/simple-register.php" class="btn btn-primary">
                                            <i class="bi bi-person-plus me-2"></i>Register Patient
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Auto-refresh info -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <small class="text-muted">
                                    <i class="bi bi-arrow-clockwise me-1"></i>
                                    Page refreshes every 30 seconds
                                </small>
                                <br>
                                <a href="/RHU%20SYSTEM/simple-queue.php" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto-refresh script -->
    <script>
        // Auto-refresh every 30 seconds
        setTimeout(function() {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>
