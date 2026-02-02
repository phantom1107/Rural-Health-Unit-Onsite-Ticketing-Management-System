<?php
require_once __DIR__ . '/../app/autoload.php';
use App\Models\Ticket;

$ticketModel = new Ticket();
$queue = $ticketModel->getQueueByDate(date('Y-m-d'));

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
<style>
    .queue-header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }
    
    .queue-title {
        color: white;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .queue-title i {
        font-size: 2.5rem;
    }
    
    .stat-card-queue {
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card-queue::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }
    
    .stat-card-queue:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .stat-card-waiting {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }
    
    .stat-card-called {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }
    
    .stat-card-serving {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    
    .stat-card-served {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }
    
    .stat-number-queue {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    
    .stat-label-queue {
        font-size: 1rem;
        font-weight: 600;
        opacity: 0.95;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .stat-icon-queue {
        font-size: 4rem;
        opacity: 0.3;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .section-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .section-header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 1rem 1.5rem;
        border: none;
        font-weight: 700;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .table-queue {
        margin: 0;
        font-size: 0.9rem;
    }
    
    .table-queue thead th {
        background: #eff6ff;
        color: #3b82f6;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border: none;
        padding: 1rem;
    }
    
    .table-queue tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-queue tbody tr:hover {
        background: #eff6ff;
    }
    
    .table-queue tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #e5e7eb;
    }
    
    .ticket-card {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 1rem 1.25rem;
        margin-bottom: 0.75rem;
        transition: all 0.2s;
        background: white;
    }
    
    .ticket-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateX(5px);
    }

    /* Horizontal Layout Container */
    .queue-main-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
        margin-top: 2rem;
    }

    .queue-active-section {
        min-width: 0;
    }

    .queue-sidebar {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .sidebar-section {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: fit-content;
        max-height: calc(100vh - 400px);
        overflow-y: auto;
    }

    .sidebar-section-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 1rem 1.5rem;
        border: none;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .sidebar-section-header.cancelled {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .sidebar-section-body {
        padding: 1rem;
        overflow-y: auto;
        flex: 1;
    }

    .sidebar-section-body .ticket-card {
        font-size: 0.85rem;
        padding: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .sidebar-section-body .ticket-card strong {
        font-size: 0.9rem;
    }

    @media (max-width: 1200px) {
        .queue-main-container {
            grid-template-columns: 1fr;
        }

        .queue-sidebar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .sidebar-section {
            max-height: 400px;
        }
    }

    @media (max-width: 768px) {
        .queue-main-container {
            grid-template-columns: 1fr;
        }

        .queue-sidebar {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
</style>

<div class="queue-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h1 class="queue-title">
            <i class="bi bi-list-check"></i>
            Current Queue Status
        </h1>
        <button type="button" class="btn btn-modern" style="background: white; color: #3b82f6; font-weight: 600;" onclick="refreshQueue()">
            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
        </button>
    </div>
</div>

<!-- Queue Statistics -->
<div class="row mb-4 g-4">
    <div class="col-md-3">
        <div class="card stat-card-queue stat-card-waiting">
            <div class="card-body position-relative">
                <div class="stat-number-queue" id="waitingCount"><?php echo $waitingCount; ?></div>
                <div class="stat-label-queue">Waiting</div>
                <i class="bi bi-hourglass-split stat-icon-queue"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-queue stat-card-called">
            <div class="card-body position-relative">
                <div class="stat-number-queue" id="calledCount"><?php echo $calledCount; ?></div>
                <div class="stat-label-queue">Called</div>
                <i class="bi bi-telephone-fill stat-icon-queue"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-queue stat-card-serving">
            <div class="card-body position-relative">
                <div class="stat-number-queue" id="servingCount"><?php echo $servingCount; ?></div>
                <div class="stat-label-queue">Serving</div>
                <i class="bi bi-person-check-fill stat-icon-queue"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-queue stat-card-served">
            <div class="card-body position-relative">
                <div class="stat-number-queue" id="servedCount"><?php echo $servedCount; ?></div>
                <div class="stat-label-queue">Served</div>
                <i class="bi bi-check-circle-fill stat-icon-queue"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Container: Active Queue (Left) + Served/Cancelled (Right) -->
<div class="queue-main-container">
    <!-- LEFT: Active Queue -->
    <div class="queue-active-section">
        <div class="section-card">
            <div class="section-header">
                <i class="bi bi-list-ul"></i>
                Active Queue
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-queue mb-0">
                        <thead>
                            <tr>
                                <th>Ticket #</th>
                                <th>Patient</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Wait Time</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody id="queueTable">
                            <?php 
                            $activeQueue = array_filter($queue, function($t) {
                                return !in_array($t['status'], ['served', 'cancelled']);
                            });
                            
                            if (empty($activeQueue)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox display-4 d-block mb-3 opacity-25"></i>
                                    No active patients in queue
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($activeQueue as $ticket): ?>
                                <tr>
                                    <td><span class="badge badge-modern badge-ticket"><?php echo htmlspecialchars($ticket['ticket_no']); ?></span></td>
                                    <td class="fw-semibold"><?php echo htmlspecialchars(($ticket['first_name'] ?? '') . ' ' . ($ticket['last_name'] ?? '')); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['service_type']); ?></td>
                                    <td><span class="badge badge-modern badge-<?php echo $ticket['status']; ?>"><?php echo htmlspecialchars($ticket['status']); ?></span></td>
                                    <td class="waiting-time" data-created="<?php echo $ticket['created_at']; ?>" data-status="<?php echo $ticket['status']; ?>" data-estimate="<?php echo isset($ticket['estimate_wait_minutes']) ? (int)$ticket['estimate_wait_minutes'] : ''; ?>">
                                        <span class="text-danger fw-bold"><?php echo (($ticket['status'] === 'called' && !empty($ticket['estimate_wait_minutes'])) ? ((int)$ticket['estimate_wait_minutes'] . 'm') : 'Calculating...'); ?></span>
                                    </td>
                                    <td><i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($ticket['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Served and Cancelled Sidebar -->
    <div class="queue-sidebar">
        <!-- Served Tickets -->
        <div class="sidebar-section">
            <div class="sidebar-section-header">
                <i class="bi bi-check-circle-fill"></i>
                Served
            </div>
            <div class="sidebar-section-body" id="finishedSection">
                <?php 
                $servedTickets = array_filter($queue, function($t) {
                    return $t['status'] === 'served';
                });
                
                if (empty($servedTickets)): ?>
                    <p class="text-muted text-center py-3">
                        <i class="bi bi-inbox fs-3 d-block mb-2 opacity-25"></i>
                        <small>No served</small>
                    </p>
                <?php else: ?>
                    <?php foreach ($servedTickets as $ticket): ?>
                    <div class="ticket-card">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge badge-modern badge-ticket me-1" style="font-size: 0.7rem;"><?php echo htmlspecialchars($ticket['ticket_no']); ?></span>
                                <div><strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']); ?></strong></div>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($ticket['served_at'] ?? $ticket['created_at'])); ?>
                        </small>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cancelled Tickets -->
        <div class="sidebar-section">
            <div class="sidebar-section-header cancelled">
                <i class="bi bi-x-circle-fill"></i>
                Cancelled
            </div>
            <div class="sidebar-section-body" id="canceledSection">
                <?php 
                $cancelledTickets = array_filter($queue, function($t) {
                    return $t['status'] === 'cancelled';
                });
                
                if (empty($cancelledTickets)): ?>
                    <p class="text-muted text-center py-3">
                        <i class="bi bi-inbox fs-3 d-block mb-2 opacity-25"></i>
                        <small>No cancelled</small>
                    </p>
                <?php else: ?>
                    <?php foreach ($cancelledTickets as $ticket): ?>
                    <div class="ticket-card">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge badge-modern badge-ticket me-1" style="font-size: 0.7rem;"><?php echo htmlspecialchars($ticket['ticket_no']); ?></span>
                                <div><strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($ticket['first_name'] . ' ' . $ticket['last_name']); ?></strong></div>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($ticket['cancelled_at'] ?? $ticket['created_at'])); ?>
                        </small>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
// Update wait times
// Helper to include credentials with fetch requests
function apiFetch(url, opts = {}) {
    opts = opts || {};
    if (!opts.credentials) opts.credentials = 'same-origin';
    return fetch(url, opts);
}


function parseCreatedAt(created) {
    if (!created) return null;
    // If already a Date
    if (created instanceof Date) return created;
    // Try native parse first
    let d = new Date(created);
    if (!isNaN(d.getTime())) return d;
    // Replace space with T for 'YYYY-MM-DD HH:MM:SS' style
    try {
        const t = String(created).trim().replace(' ', 'T');
        d = new Date(t);
        if (!isNaN(d.getTime())) return d;
    } catch (e) {}
    // Unix timestamp seconds
    if (/^\d+$/.test(created)) {
        const n = parseInt(created, 10);
        if (n < 1e12) return new Date(n * 1000);
        return new Date(n);
    }
    return null;
}

function formatWaitTimeText(seconds) {
    let text;
    if (seconds < 60) {
        text = `${seconds} sec${seconds !== 1 ? 's' : ''}`;
    } else if (seconds < 3600) {
        const minutes = Math.floor(seconds / 60);
        const secs = seconds % 60;
        text = `${minutes}m ${secs}s`;
    } else {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        text = `${hours}h ${minutes}m`;
    }
    return text;
}

function updateWaitTimes() {
    const waitingElements = document.querySelectorAll('.waiting-time');
    const now = new Date();
    const MAX_WAIT_SECONDS = 45 * 60; // 45 minutes in seconds

    waitingElements.forEach(element => {
        const status = (element.dataset.status || '').trim();
        if (status === 'cancelled') {
            element.innerHTML = '<span class="text-muted">Cancelled</span>';
            return;
        }

        const createdAt = parseCreatedAt(element.dataset.created);
        if (!createdAt) {
            element.innerHTML = '<span class="text-muted">n/a</span>';
            return;
        }

        const diffInSeconds = Math.floor((now - createdAt) / 1000);

        // Check if frozen wait time is stored for called/serving/served status
        const frozenWaitTime = (element.getAttribute('data-frozen-wait') || '').trim();
        
        // If called, serving, or served status, show frozen wait time and don't update anymore
        if (['called', 'serving', 'served'].includes(status)) {
            if (frozenWaitTime) {
                // Already frozen, display it
                element.innerHTML = `<span class="text-danger">${frozenWaitTime}</span>`;
                return;
            } else {
                // First time seeing this status, freeze the current wait time
                const waitTimeToFreeze = Math.min(diffInSeconds, MAX_WAIT_SECONDS);
                const frozenText = formatWaitTimeText(waitTimeToFreeze);
                element.setAttribute('data-frozen-wait', frozenText);
                element.innerHTML = `<span class="text-danger">${frozenText}</span>`;
                return;
            }
        }

        // For waiting status, continue counting up to 45 minutes max
        const waitTimeToDisplay = Math.min(diffInSeconds, MAX_WAIT_SECONDS);
        const waitTimeText = formatWaitTimeText(waitTimeToDisplay);
        element.innerHTML = `<span class="text-danger">${waitTimeText}</span>`;
    });
}

// Refresh entire queue
function refreshQueue() {
    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=today')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update statistics
                document.getElementById('waitingCount').textContent = data.stats.waiting_count || 0;
                document.getElementById('calledCount').textContent = data.stats.called_count || 0;
                document.getElementById('servingCount').textContent = data.stats.serving_count || 0;
                document.getElementById('servedCount').textContent = data.stats.served_count || 0;


                // Update queue table: active (not served/cancelled) in main table; served/cancelled in their sections
                const tbody = document.getElementById('queueTable');
                const queueArr = Array.isArray(data.queue) ? data.queue : [];
                
                // Sort queue: waiting, called, serving first
                const active = queueArr.filter(t => t.status !== 'served' && t.status !== 'cancelled')
                    .sort((a, b) => {
                        const statusOrder = { 'waiting': 0, 'called': 1, 'serving': 2 };
                        return (statusOrder[a.status] || 99) - (statusOrder[b.status] || 99);
                    });

                if (!active || active.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No active patients in queue</td></tr>';
                } else {
                    tbody.innerHTML = active.map(ticket => `
                        <tr>
                            <td><span class="badge bg-primary">${ticket.ticket_no}</span></td>
                            <td>${ticket.first_name || ''} ${ticket.last_name || ''}</td>
                            <td>${ticket.service_type}</td>
                            <td><span class="badge ${getStatusClass(ticket.status)}">${ticket.status}</span></td>
                            <td class="waiting-time" data-created="${ticket.created_at}" data-status="${ticket.status}" data-estimate="${ticket.estimate_wait_minutes || ''}">${ticket.status === 'called' && ticket.estimate_wait_minutes ? ticket.estimate_wait_minutes + 'm' : 'Calculating...'}</td>
                            <td>${new Date(ticket.created_at).toLocaleTimeString()}</td>
                        </tr>
                    `).join('');
                }

                // render served section
                const finishedEl = document.getElementById('finishedSection');
                const finished = queueArr.filter(t => t.status === 'served');
                if (finished.length === 0) {
                    finishedEl.innerHTML = '<p class="text-muted">No served tickets</p>';
                } else {
                    finishedEl.innerHTML = finished.map(t => `
                        <div class="card mb-2">
                            <div class="card-body">
                                <strong>${t.ticket_no}</strong>
                                &nbsp; ${t.first_name || ''} ${t.last_name || ''}
                                <span class="text-muted float-end">${new Date(t.served_at || t.created_at).toLocaleTimeString()}</span>
                            </div>
                        </div>
                    `).join('');
                }

                // render canceled section
                const canceledEl = document.getElementById('canceledSection');
                const canceled = queueArr.filter(t => t.status === 'cancelled');
                if (canceledEl) {
                    if (canceled.length === 0) {
                        canceledEl.innerHTML = '<p class="text-muted">No cancelled tickets</p>';
                    } else {
                        canceledEl.innerHTML = canceled.map(t => `
                            <div class="card mb-2">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>${t.ticket_no}</strong>
                                        &nbsp; ${t.first_name || ''} ${t.last_name || ''}
                                    </div>
                                    <div>
                                        <small class="text-muted me-2">${new Date(t.cancelled_at || t.created_at).toLocaleTimeString()}</small>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    }
                }

                // Update wait times immediately after refreshing
                updateWaitTimes();
            }
        })
        .catch(error => console.error('Error refreshing queue:', error));
}

// Popup handling for called tickets
let shownCallIds = new Set();
function checkForCalls() {
    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=today')
        .then(r => r.json())
        .then(data => {
            if (!data.success || !Array.isArray(data.queue)) return;
            const now = new Date();
            data.queue.forEach(ticket => {
                if (ticket.status === 'called' && ticket.called_at) {
                    const calledAt = new Date(ticket.called_at);
                    const diff = (now - calledAt) / 1000; // seconds
                    if (diff <= 15 && !shownCallIds.has(ticket.id)) {
                        shownCallIds.add(ticket.id);
                        showCallPopup(ticket);
                    }
                }
            });
        }).catch(err => console.error('call-check err', err));
}

// create a prominent popup overlay and attempt to play sound (YouTube iframe player + WebAudio fallback)
// Insert styles for popup (simple ticket design with dashed border) once
if (!document.getElementById('call-popup-styles')) {
    const s = document.createElement('style');
    s.id = 'call-popup-styles';
    s.innerHTML = `
        #callPopupOverlay { 
            position: fixed; 
            inset: 0; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: rgba(0,0,0,0.7); 
            z-index: 2000;
            backdrop-filter: blur(5px);
        }
        #callPopupCard { 
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 24px; 
            padding: 0;
            width: min(900px, 92vw);
            max-width: 900px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.35), 0 0 40px rgba(59, 130, 246, 0.15);
            position: relative;
            animation: ticketPop 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid #e0e7ff;
            overflow: hidden;
            display: flex;
            min-height: 280px;
        }
        @keyframes ticketPop {
            0% { transform: scale(0.2) rotate(-15deg); opacity: 0; }
            100% { transform: scale(1) rotate(0deg); opacity: 1; }
        }
        .ticket-left-section {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            padding: 2.5rem 2rem;
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            gap: 0.5rem;
        }
        .ticket-left-section::after {
            content: '';
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #f8fafc;
            border-radius: 50%;
        }
        .calling-badge {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 50px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.3rem;
            animation: pulse 2s ease-in-out infinite;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 1; }
        }
        .calling-badge i {
            font-size: 0.75rem;
        }
        .ticket-header-label {
            color: rgba(255,255,255,0.8);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.3rem;
        }
        .ticket-number-display {
            font-size: 2.8rem;
            font-weight: 900;
            color: white;
            letter-spacing: 0px;
            line-height: 1.1;
            text-shadow: 0 4px 12px rgba(0,0,0,0.15);
            word-break: break-word;
            text-align: center;
        }
        .ticket-right-section {
            padding: 2.5rem 3rem;
            width: 60%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1rem;
            position: relative;
        }
        .ticket-patient-name {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }
        .ticket-service-info {
            font-size: 1.05rem;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .ticket-service-info i {
            color: #3b82f6;
            font-size: 1.3rem;
            min-width: 24px;
        }
        .close-btn-ticket { 
            position: absolute; 
            right: 20px; 
            top: 20px; 
            background: rgba(255,255,255,0.9);
            border: none;
            font-size: 1.8rem;
            color: #64748b;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 10;
            line-height: 1;
            padding: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .close-btn-ticket:hover {
            background: white;
            color: #1f2937;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        @media (max-width: 768px) { 
            #callPopupCard { 
                flex-direction: column; 
                width: min(95vw, 480px);
                min-height: auto;
            }
            .ticket-left-section { 
                width: 100%; 
                padding: 2rem;
                border-bottom: 2px solid #e0e7ff;
            }
            .ticket-left-section::after { 
                display: none; 
            }
            .ticket-right-section { 
                width: 100%; 
                padding: 2rem;
                gap: 0.8rem;
            }
            .ticket-number-display { 
                font-size: 2.2rem; 
            }
            .ticket-patient-name { 
                font-size: 1.6rem; 
            }
            .ticket-service-info {
                font-size: 0.95rem;
            }
            .close-btn-ticket {
                right: 15px;
                top: 15px;
            }
        }
    `;
    document.head.appendChild(s);
}

// Create audio player for call notification sound (local MP3 file)
let callAudio = null;
if (!document.getElementById('call-notification-audio')) {
    callAudio = document.createElement('audio');
    callAudio.id = 'call-notification-audio';
    callAudio.src = '/RHU%20SYSTEM/assets/audio/call-notification.mp3';
    callAudio.volume = 0.8;
    document.body.appendChild(callAudio);
}

function playCallSound() {
    try {
        const audio = document.getElementById('call-notification-audio');
        if (audio) {
            audio.currentTime = 0;
            audio.play().catch(err => {
                console.warn('Audio play failed (may require user gesture):', err);
                playBeepFallback();
            });
            return true;
        }
    } catch (e) {
        console.warn('Call sound play error:', e);
        playBeepFallback();
    }
    return false;
}

// small WebAudio fallback to produce an audible beep pattern
function playBeepFallback() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const now = ctx.currentTime;
        const o = ctx.createOscillator();
        const g = ctx.createGain();
        o.type = 'sine';
        o.frequency.setValueAtTime(880, now);
        g.gain.setValueAtTime(0, now);
        g.gain.linearRampToValueAtTime(0.25, now + 0.01);
        g.gain.exponentialRampToValueAtTime(0.0001, now + 1.0);
        o.connect(g); g.connect(ctx.destination); o.start(now); o.stop(now + 1.0);
    } catch (e) { console.warn('Audio fallback failed', e); }
}

function showCallPopup(ticket) {
    // remove existing
    const existing = document.getElementById('callPopupOverlay');
    if (existing) existing.remove();

    const overlay = document.createElement('div');
    overlay.id = 'callPopupOverlay';
    overlay.setAttribute('role','alert');
    overlay.setAttribute('aria-live','assertive');

    overlay.innerHTML = `
        <div id="callPopupCard">
            <button class="close-btn-ticket" aria-label="Close popup">×</button>
            
            <div class="ticket-left-section">
                <div class="calling-badge">
                    <i class="bi bi-megaphone-fill me-2"></i>NOW CALLING
                </div>
                <div class="ticket-header-label">TICKET NUMBER</div>
                <div class="ticket-number-display">${ticket.ticket_no}</div>
            </div>
            
            <div class="ticket-right-section">
                <div class="ticket-patient-name">${(ticket.first_name || '') + ' ' + (ticket.last_name || '')}</div>
                <div class="ticket-service-info">
                    <i class="bi bi-heart-pulse-fill"></i>
                    <span>${ticket.service_type || 'General Consultation'}</span>
                </div>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);
    const closeBtn = overlay.querySelector('.close-btn-ticket');
    const removePopup = () => { 
        overlay.style.opacity = '0';
        overlay.style.transition = 'opacity 0.3s ease';
        setTimeout(() => overlay.remove(), 300);
    };
    closeBtn.addEventListener('click', removePopup);
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) removePopup();
    });

    // try to play call sound; fallback to beep
    playCallSound();

    // auto remove after 15s
    setTimeout(removePopup, 15000);
}



// Listen for storage events (other tabs/windows) to show popup immediately when call happens
window.addEventListener('storage', function(e) {
    try {
        if (!e.key) return;
        if (e.key === 'rhu_ticket_called') {
            const payload = JSON.parse(e.newValue || '{}');
            if (payload && payload.id) {
                // Attempt to show popup for this ticket id by fetching its latest data
                apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=today')
                    .then(r => r.json())
                    .then(data => {
                        if (!data.success || !Array.isArray(data.queue)) return;
                        const t = data.queue.find(q => q.id === payload.id);
                        if (t) showCallPopup(t);
                    }).catch(() => {});
            }
        }
    } catch (err) { /* ignore */ }
});

// BroadcastChannel fallback for same-origin messaging
try {
    const bc = new BroadcastChannel('rhu_channel');
    bc.onmessage = function(ev) {
        try {
            const payload = ev.data || {};
            if (payload && payload.id) {
                apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=today')
                    .then(r => r.json())
                    .then(data => {
                        if (!data.success || !Array.isArray(data.queue)) return;
                        const t = data.queue.find(q => q.id === payload.id);
                        if (t) showCallPopup(t);
                    }).catch(() => {});
            }
        } catch (err) {}
    };
} catch (e) {
    // BroadcastChannel not supported
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '16px';
    alertDiv.style.right = '16px';
    alertDiv.style.zIndex = 3000;
    alertDiv.innerHTML = `${message} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 5000);
}

function getStatusClass(status) {
    const classes = {
        'waiting': 'bg-warning',
        'called': 'bg-info',
        'serving': 'bg-success',
        'served': 'bg-secondary',
        'cancelled': 'bg-danger'
    };
    return classes[status] || 'bg-light text-dark';
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Queue Status: Initializing auto-refresh...');
    
    // Start wait time updates immediately
    updateWaitTimes();
    setInterval(updateWaitTimes, 1000);
    
    // Auto-refresh queue every 1 second
    setInterval(function() {
        console.log('Queue Status: Auto-refreshing...');
        refreshQueue();
    }, 1000);
    
    // Check for calls every 3 seconds
    setInterval(checkForCalls, 3000);
    
    console.log('Queue Status: Auto-refresh initialized successfully');
});

</script>

