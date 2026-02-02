<style>
    /* Toast Notification Styles */
    .toast-container-custom {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        pointer-events: none;
    }
    
    .toast-container-custom .toast-custom {
        pointer-events: auto;
    }
    
    .toast-custom {
        min-width: 400px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        padding: 1.5rem 2rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        animation: slideInRight 0.3s ease;
        border: 2px solid;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .toast-custom.hiding {
        animation: slideOutRight 0.3s ease;
    }
    
    .toast-icon {
        font-size: 2rem;
        flex-shrink: 0;
    }
    
    .toast-success {
        border-color: #10b981;
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
    }
    
    .toast-success .toast-icon {
        color: #10b981;
    }
    
    .toast-error {
        border-color: #ef4444;
        background: linear-gradient(135deg, #ffffff 0%, #fef2f2 100%);
    }
    
    .toast-error .toast-icon {
        color: #ef4444;
    }
    
    .toast-warning {
        border-color: #f59e0b;
        background: linear-gradient(135deg, #ffffff 0%, #fffbeb 100%);
    }
    
    .toast-warning .toast-icon {
        color: #f59e0b;
    }
    
    .toast-info {
        border-color: #3b82f6;
        background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
    }
    
    .toast-info .toast-icon {
        color: #3b82f6;
    }
    
    .toast-content {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: #1f2937;
        font-size: 1.1rem;
    }
    
    .toast-message {
        font-size: 1rem;
        color: #6b7280;
        margin: 0;
        font-weight: 500;
    }
    
    .toast-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #9ca3af;
        cursor: pointer;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    
    .toast-close:hover {
        background: #f3f4f6;
        color: #4b5563;
        transform: scale(1.1);
    }
    
    .dashboard-header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    }
    
    .dashboard-title {
        color: white;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .dashboard-title i {
        font-size: 2.5rem;
        opacity: 0.9;
    }
    
    .header-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .date-picker-wrapper {
        background: white;
        border-radius: 8px;
        padding: 0.35rem 0.75rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .date-picker-wrapper input {
        border: none;
        font-weight: 600;
        color: #3b82f6;
        font-size: 0.9rem;
        padding: 0.25rem;
    }

    /* Header Actions Slide-Out Menu Styles */
    .header-actions {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-left: auto;
        overflow: visible;
    }

    .header-visible-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .header-menu-toggle {
        background: white !important;
        color: #3b82f6 !important;
        border: 2px solid #3b82f6 !important;
        min-width: 45px !important;
        padding: 0.5rem !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .header-menu-toggle:hover {
        background: #eff6ff !important;
        transform: scale(1.05);
    }

    .header-menu-toggle.active {
        background: #3b82f6 !important;
        color: white !important;
    }

    .header-slide-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        padding: 0.75rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        min-width: 220px;
        max-width: 250px;
        transform: scaleX(0);
        opacity: 0;
        transition: transform 0.3s ease, opacity 0.3s ease;
        z-index: 1000;
        transform-origin: right top;
    }

    .header-slide-menu.active {
        transform: scaleX(1);
        opacity: 1;
    }

    .header-menu-item {
        background: transparent;
        border: none;
        padding: 0.75rem 1rem;
        text-align: left;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.2s ease;
        color: #1f2937;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        white-space: nowrap;
    }

    .header-menu-item:hover {
        background: #eff6ff;
        color: #3b82f6;
        transform: translateX(5px);
    }

    .header-menu-item i {
        font-size: 1.1rem;
        min-width: 20px;
    }

    .header-date-picker {
        background: white;
        border-radius: 8px;
        padding: 0.6rem 0.9rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .header-date-picker input {
        border: none;
        font-weight: 600;
        color: #3b82f6;
        font-size: 0.95rem;
        padding: 0.5rem 0.6rem 0.5rem 0;
        background: transparent;
        cursor: pointer;
        min-width: 140px;
        text-align: center;
        margin: 0;
    }

    .header-date-picker input::-webkit-calendar-picker-indicator {
        cursor: pointer;
        filter: invert(0.4) sepia(0.7) saturate(10) hue-rotate(200deg);
        margin: 0 0 0 0.3rem;
        padding: 0;
    }

    @media (max-width: 1024px) {
        .header-slide-menu {
            min-width: 180px;
        }
    }
    
    .btn-modern {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        font-size: 0.9rem;
    }
    
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-refresh {
        background: white;
        color: #3b82f6;
    }
    
    .btn-refresh:hover {
        background: #eff6ff;
        color: #3b82f6;
    }
    
    .btn-download {
        background: #10b981;
        color: white;
    }
    
    .btn-download:hover {
        background: #059669;
        color: white;
    }
    
    .btn-patients {
        background: #3b82f6;
        color: white;
    }
    
    .btn-patients:hover {
        background: #2563eb;
        color: white;
    }
    
    .btn-search {
        background: #6366f1;
        color: white;
    }
    
    .btn-search:hover {
        background: #4f46e5;
        color: white;
    }
    
    .btn-scan {
        background: #f59e0b;
        color: white;
    }
    
    .btn-scan:hover {
        background: #d97706;
        color: white;
    }
    
    .stat-card {
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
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
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .stat-card-total {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }
    
    .stat-card-waiting {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }
    
    .stat-card-serving {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }
    
    .stat-card-served {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        font-size: 1rem;
        font-weight: 600;
        opacity: 0.95;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .stat-icon {
        font-size: 4rem;
        opacity: 0.3;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
    }
    
    .queue-card, .actions-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .queue-card {
        max-width: 100%;
    }
    
    .card-header-modern {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border: none;
    }
    
    .card-header-modern h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .table-modern {
        margin: 0;
        font-size: 0.85rem;
        width: 100%;
        table-layout: fixed;
    }
    
    .table-modern thead th {
        background: #eff6ff;
        color: #3b82f6;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.3px;
        border: none;
        padding: 0.6rem 0.4rem;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .table-modern thead th:nth-child(1) { width: 10%; }
    .table-modern thead th:nth-child(2) { width: 16%; }
    .table-modern thead th:nth-child(3) { width: 11%; }
    .table-modern thead th:nth-child(4) { width: 9%; }
    .table-modern thead th:nth-child(5) { width: 9%; }
    .table-modern thead th:nth-child(6) { width: 9%; }
    .table-modern thead th:nth-child(7) { width: 36%; }
    
    .table-modern tbody tr {
        transition: all 0.2s ease;
        height: 50px;
    }
    
    .table-modern tbody tr:hover {
        background: #eff6ff;
    }
    
    .table-modern tbody td {
        padding: 0.5rem 0.3rem;
        vertical-align: middle;
        border-color: #e5e7eb;
        font-size: 0.8rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .table-modern tbody td:nth-child(2) {
        font-weight: 400;
        font-size: 0.9rem;
        max-width: none;
    }
    
    .table-modern tbody td:nth-child(7) {
        white-space: nowrap;
        overflow: visible;
    }
    
    .badge-modern {
        padding: 0.35rem 0.65rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .badge-ticket {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
        display: inline-block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .badge-waiting {
        background: #fbbf24;
        color: white;
        font-weight: 700;
    }
    
    .badge-called {
        background: #3b82f6;
        color: white;
        font-weight: 700;
    }
    
    .badge-serving {
        background: #06b6d4;
        color: white;
        font-weight: 700;
    }
    
    .badge-served {
        background: #10b981;
        color: white;
        font-weight: 700;
    }
    
    .badge-cancelled {
        background: #ef4444;
        color: white;
        font-weight: 700;
    }
    
    .btn-action {
        border-radius: 3px;
        padding: 0.35rem 0.65rem;
        font-weight: 600;
        font-size: 0.7rem;
        transition: all 0.2s ease;
        border: none;
        white-space: nowrap;
        line-height: 1.2;
        display: inline-block;
        text-align: center;
    }
    
    .btn-action:hover {
        opacity: 0.9;
    }
    
    .btn-group {
        display: flex;
        gap: 4px;
        flex-wrap: nowrap;
        align-items: center;
        flex-direction: row;
        width: 100%;
    }
    
    .btn-group .btn-action {
        flex: 1;
        min-width: 0;
    }
    
    .btn-call {
        background: #3b82f6;
        color: white;
    }
    
    .btn-call:hover {
        background: #2563eb;
        color: white;
    }
    
    .btn-serve {
        background: #10b981;
        color: white;
    }
    
    .btn-serve:hover {
        background: #059669;
        color: white;
    }
    
    .btn-requeue {
        background: #f59e0b;
        color: white;
    }
    
    .btn-requeue:hover {
        background: #d97706;
        color: white;
    }
    
    .btn-cancel {
        background: #ef4444;
        color: white;
    }
    
    .btn-cancel:hover {
        background: #dc2626;
        color: white;
    }
    
    .btn-complete {
        background: #10b981;
        color: white;
    }
    
    .btn-complete:hover {
        background: #059669;
        color: white;
    }
    
    .quick-action-btn {
        border-radius: 10px;
        padding: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.9rem;
    }
    
    .quick-action-btn:hover {
        transform: translateX(5px);
    }
    
    .quick-action-btn i {
        font-size: 1.1rem;
    }
    
    .search-box-modern {
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .search-box-modern:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .modal-header-modern {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        border: none;
        padding: 1.5rem;
    }
    
    .modal-header-modern .modal-title {
        font-weight: 700;
        font-size: 1.5rem;
    }
    
    .modal-header-modern .btn-close {
        filter: brightness(0) invert(1);
    }
    
    /* Modal size constraints */
    .modal-dialog-scrollable {
        max-height: 90vh;
    }
    
    .modal-dialog-scrollable .modal-body {
        max-height: calc(90vh - 200px);
        overflow-y: visible;
        overflow-x: hidden;
    }
    
    #searchPatientModal .modal-body {
        overflow: visible !important;
    }
    
    #searchPatientModal .modal-content {
        overflow: visible;
    }
    
    /* Search Dropdown */
    .search-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        max-height: 350px;
        overflow-y: auto;
        z-index: 9999;
        margin-top: 4px;
    }
    
    .position-relative {
        position: relative;
        z-index: 10;
    }
    
    .search-dropdown-item {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .search-dropdown-item:hover {
        background: #eff6ff;
    }
    
    .search-dropdown-item:last-child {
        border-bottom: none;
    }
    
    .search-dropdown-empty {
        padding: 3rem 1rem;
        text-align: center;
        color: #9ca3af;
    }
    
    .patient-name {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    
    .patient-info {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.875rem;
        color: #6b7280;
    }
    
    .patient-info-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .patient-info-item i {
        color: #3b82f6;
    }
    
    /* Improved button group spacing */
    .btn-group-sm .btn-modern {
        padding: 0.35rem 0.75rem;
        font-size: 0.85rem;
    }
    
    /* Better dropzone hover effect */
    #dropzone:hover {
        border-color: #3b82f6 !important;
        background: #eff6ff !important;
    }
    
    /* Compact table for better fit */
    .queue-card .card-body {
        padding: 0;
        overflow-x: auto;
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    @media (min-width: 1200px) {
        .table-responsive {
            overflow-x: hidden;
        }
    }
</style>

<div class="dashboard-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h1 class="dashboard-title">
            <i class="bi bi-speedometer2"></i>
            Staff Dashboard
        </h1>
        <div class="header-actions">
            <form method="GET" class="header-date-picker">
                <input type="date" name="date" id="queueDate" class="form-control" 
                       max="<?php echo date('Y-m-d'); ?>" 
                       value="<?php echo htmlspecialchars($selectedDate); ?>" 
                       onchange="this.form.submit()">
            </form>
            <div class="header-visible-actions">
                <button class="btn btn-modern btn-refresh" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                </button>
                <button class="btn btn-modern header-menu-toggle" id="headerMenuToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <div class="header-slide-menu" id="headerSlideMenu">
                <button class="header-menu-item" onclick="downloadReport(); closeHeaderMenu();">
                    <i class="bi bi-download"></i>
                    <span>Report</span>
                </button>
                <button class="header-menu-item" data-bs-toggle="modal" data-bs-target="#allPatientsModal" onclick="closeHeaderMenu();">
                    <i class="bi bi-people"></i>
                    <span>Patients</span>
                </button>
                <button class="header-menu-item" data-bs-toggle="modal" data-bs-target="#searchPatientModal" onclick="closeHeaderMenu();">
                    <i class="bi bi-search"></i>
                    <span>Search</span>
                </button>
                <button class="header-menu-item" data-bs-toggle="modal" data-bs-target="#scanDocumentModal" onclick="closeHeaderMenu(); console.log('Scan button clicked');">
                    <i class="bi bi-upc-scan"></i>
                    <span>Scan</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Header Menu Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('headerMenuToggle');
    const slideMenu = document.getElementById('headerSlideMenu');

    if (menuToggle && slideMenu) {
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            slideMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.header-actions')) {
                slideMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            }
        });
    }
});

function closeHeaderMenu() {
    const slideMenu = document.getElementById('headerSlideMenu');
    const menuToggle = document.getElementById('headerMenuToggle');
    if (slideMenu) slideMenu.classList.remove('active');
    if (menuToggle) menuToggle.classList.remove('active');
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function(){
    try {
        // Move all modals to document.body to avoid stacking/transform issues
        document.querySelectorAll('.modal').forEach(function(modalEl){
            if (modalEl && modalEl.parentNode !== document.body) {
                try {
                    document.body.appendChild(modalEl);
                    console.log(modalEl.id + ' moved to document.body');
                } catch (e) {
                    console.warn('Failed to move modal to body', modalEl.id, e);
                }
            }
        });

        // Robust show function: try Bootstrap Modal API first, fallback to manual backdrop/show
        const openModal = function(selector) {
            const me = document.querySelector(selector);
            if (!me) return console.error('Modal target not found', selector);

            if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
                try {
                    const inst = bootstrap.Modal.getOrCreateInstance(me);
                    inst.show();
                    return;
                } catch (e) {
                    console.warn('bootstrap Modal show failed', e);
                }
            }

            try {
                me.classList.add('show');
                me.style.display = 'block';
                document.body.classList.add('modal-open');
                // ensure backdrop exists
                if (!document.querySelector('.modal-backdrop')) {
                    const back = document.createElement('div');
                    back.className = 'modal-backdrop fade show';
                    document.body.appendChild(back);
                }
            } catch (e) {
                console.error('fallback show failed', e);
            }
        };

        // Special attach for the top queue button if present (it doesn't have data-bs-toggle)
        const topBtn = document.getElementById('queueTicketBtnTop');
        if (topBtn) topBtn.addEventListener('click', function(e){ e.preventDefault(); openModal('#registerModal'); });

    } catch (err) {
        console.error('Modal init failed', err);
    }
});
</script>

<?php
// Include database and models
require_once __DIR__ . '/../app/autoload.php';
use App\Models\Ticket;
use App\Models\Patient;

$ticketModel = new Ticket();
$patientModel = new Patient();

// Determine selected date (YYYY-MM-DD) and fetch queue & stats for that date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$todayLabel = $selectedDate === date('Y-m-d') ? 'Today\'s' : date('F j, Y', strtotime($selectedDate));

$todayQueue = $ticketModel->getQueueByDate($selectedDate);
$queueStats = $ticketModel->getQueueStatsByDate($selectedDate);

// Calculate stats (fallback if model stats missing)
$totalTickets = is_array($todayQueue) ? count($todayQueue) : 0;
$waitingCount = 0;
$servingCount = 0;
$servedCount = 0;

if (is_array($todayQueue)) {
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
<!-- Dashboard Stats -->
<div class="row mb-4 g-4">
    <div class="col-md-3">
        <div class="card stat-card stat-card-total">
            <div class="card-body position-relative">
                <div class="stat-number" id="totalTickets"><?php echo $totalTickets; ?></div>
                <div class="stat-label">Total Tickets</div>
                <i class="bi bi-ticket-perforated stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-card-waiting">
            <div class="card-body position-relative">
                <div class="stat-number" id="waitingTickets"><?php echo $waitingCount; ?></div>
                <div class="stat-label">Waiting</div>
                <i class="bi bi-hourglass-split stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-card-serving">
            <div class="card-body position-relative">
                <div class="stat-number" id="servingTickets"><?php echo $servingCount; ?></div>
                <div class="stat-label">Serving</div>
                <i class="bi bi-person-check-fill stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card stat-card-served">
            <div class="card-body position-relative">
                <div class="stat-number" id="servedTickets"><?php echo $servedCount; ?></div>
                <div class="stat-label">Served</div>
                <i class="bi bi-check-circle-fill stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Queue Management -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card queue-card">
            <div class="card-header card-header-modern">
                <h5>
                    <i class="bi bi-list-check"></i>
                    <?php echo htmlspecialchars($todayLabel); ?> Queue
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th>Ticket #</th>
                                <th>Patient</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Wait Time</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="queueTable">
                            <?php 
                            // Organize queue: waiting -> called -> serving -> served -> cancelled
                            $organizhedQueue = [];
                            foreach ($todayQueue as $ticket) {
                                if (!isset($organizhedQueue[$ticket['status']])) {
                                    $organizhedQueue[$ticket['status']] = [];
                                }
                                $organizhedQueue[$ticket['status']][] = $ticket;
                            }
                            
                            // Define order
                            $statusOrder = ['waiting', 'called', 'serving', 'served', 'cancelled'];
                            $sortedQueue = [];
                            foreach ($statusOrder as $status) {
                                if (isset($organizhedQueue[$status])) {
                                    $sortedQueue = array_merge($sortedQueue, $organizhedQueue[$status]);
                                }
                            }
                            
                            if (empty($sortedQueue)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox display-4 d-block mb-3 opacity-25"></i>
                                    No patients in queue
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($sortedQueue as $ticket): ?>
                                <tr>
                                    <td><span class="badge badge-modern badge-ticket"><?php echo htmlspecialchars($ticket['ticket_no']); ?></span></td>
                                    <td><?php echo htmlspecialchars(($ticket['first_name'] ?? '') . ' ' . ($ticket['last_name'] ?? '')); ?></td>
                                    <td><?php echo htmlspecialchars($ticket['service_type']); ?></td>
                                    <td>
                                        <span class="badge badge-modern badge-<?php echo $ticket['status']; ?>">
                                            <?php echo htmlspecialchars($ticket['status']); ?>
                                        </span>
                                    </td>
                                    <td data-created="<?php echo $ticket['created_at']; ?>" data-status="<?php echo $ticket['status']; ?>">
                                        <span class="text-danger fw-bold"><?php echo ($ticket['status'] === 'cancelled') ? 'Cancelled' : 'Calculating...'; ?></span>
                                    </td>
                                    <td><i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($ticket['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                        <?php if ($selectedDate === date('Y-m-d')): ?>
                                            <?php if ($ticket['status'] === 'waiting'): ?>
                                                <button class="btn btn-action btn-call" onclick="callTicket(<?php echo $ticket['id']; ?>)">Call</button>
                                                <button class="btn btn-action btn-cancel" onclick="cancelTicket(<?php echo $ticket['id']; ?>)">Cancel</button>
                                            <?php elseif ($ticket['status'] === 'called'): ?>
                                                <button class="btn btn-action btn-serve" onclick="serveTicket(<?php echo $ticket['id']; ?>)">Serve</button>
                                                <button class="btn btn-action btn-requeue" onclick="requeueTicket(<?php echo $ticket['id']; ?>)">Requeue</button>
                                                <button class="btn btn-action btn-cancel" onclick="cancelTicket(<?php echo $ticket['id']; ?>)">Cancel</button>
                                            <?php elseif ($ticket['status'] === 'serving'): ?>
                                                <button class="btn btn-action btn-complete" onclick="serveTicket(<?php echo $ticket['id']; ?>)">Complete</button>
                                                <button class="btn btn-action btn-cancel" onclick="cancelTicket(<?php echo $ticket['id']; ?>)">Cancel</button>
                                            <?php elseif ($ticket['status'] === 'cancelled'): ?>
                                                <button class="btn btn-action btn-requeue" onclick="requeueCancelledTicket(<?php echo $ticket['id']; ?>)">Requeue</button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted small">Read-only</span>
                                        <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card actions-card">
            <div class="card-header card-header-modern">
                <h5>
                    <i class="bi bi-lightning-charge-fill"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body p-3">
                <div class="d-grid gap-2">
                    <button class="btn quick-action-btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#registerModal" <?php if ($selectedDate !== date('Y-m-d')) echo 'disabled'; ?> >
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Queue Ticket</span>
                    </button>
                    <button class="btn quick-action-btn btn-outline-primary" onclick="callNextPatientDirect()" <?php if ($selectedDate !== date('Y-m-d')) echo 'disabled'; ?>>
                        <i class="bi bi-telephone-fill"></i>
                        <span>Call Next</span>
                    </button>
                    <button class="btn quick-action-btn btn-outline-success" onclick="openBulkActionModal('served')" <?php if ($selectedDate !== date('Y-m-d')) echo 'disabled'; ?>>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Mark Served</span>
                    </button>
                    <button class="btn quick-action-btn btn-outline-warning" onclick="openBulkActionModal('requeue')" <?php if ($selectedDate !== date('Y-m-d')) echo 'disabled'; ?>>
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Requeue</span>
                    </button>
                    <button class="btn quick-action-btn btn-outline-danger" onclick="openBulkActionModal('cancel')" <?php if ($selectedDate !== date('Y-m-d')) echo 'disabled'; ?>>
                        <i class="bi bi-x-circle-fill"></i>
                        <span>Cancel</span>
                    </button>
                </div>
                               
                <div id="searchResults" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Call Ticket Modal -->
<div class="modal fade" id="callTicketModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-telephone-fill me-2"></i>Call Next Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-3">Are you sure you want to call the next patient in queue?</p>
                <div id="nextPatientInfo"></div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-modern btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-modern btn-patients" onclick="confirmCallNext()">
                    <i class="bi bi-telephone-fill me-2"></i>Call Patient
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Call Next Confirmation Modal -->
<div class="modal fade" id="callNextConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; border-left: 5px solid #3b82f6;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-megaphone-fill me-2"></i>Confirm Call Next
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-5">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="font-size: 2.5rem; font-weight: 900; color: #3b82f6; margin-bottom: 0.5rem;" id="callNextTicketNo">NAG-0000000</div>
                    <p style="color: #6b7280; font-size: 0.95rem; margin: 0;">Ticket Number</p>
                </div>
                
                <div style="background: #eff6ff; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="margin-bottom: 1.25rem;">
                        <p style="color: #6b7280; font-size: 0.85rem; margin: 0; text-transform: uppercase; font-weight: 600;">Patient Name</p>
                        <p style="color: #1f2937; font-size: 1.1rem; font-weight: 700; margin: 0.5rem 0 0 0;" id="callNextPatientName">-</p>
                    </div>
                    <div style="margin-bottom: 1.25rem;">
                        <p style="color: #6b7280; font-size: 0.85rem; margin: 0; text-transform: uppercase; font-weight: 600;">Service Type</p>
                        <p style="color: #1f2937; font-size: 1rem; font-weight: 600; margin: 0.5rem 0 0 0;" id="callNextServiceType">-</p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 0.85rem; margin: 0; text-transform: uppercase; font-weight: 600;">Queue Position</p>
                        <p style="color: #1f2937; font-size: 1rem; font-weight: 600; margin: 0.5rem 0 0 0;"><span id="callNextQueuePosition">1</span>st in queue</p>
                    </div>
                </div>
                
                <div style="background: #fef2f2; border-left: 4px solid #ef4444; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
                    <p style="color: #7f1d1d; font-size: 0.9rem; margin: 0;">
                        <i class="bi bi-info-circle me-2"></i>This will call the patient and notify them
                    </p>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-modern btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-modern btn-patients" onclick="confirmCallNext()">
                    <i class="bi bi-telephone-fill me-2"></i>Call Next Patient
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Top-level Scan Document Modal (top-level so it's not nested inside any other modal) -->
<div class="modal fade" id="scanDocumentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-upc-scan me-2"></i>Document to Text Converter
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <div id="dropzone" class="border rounded p-4 text-center" style="min-height:400px; background:#f8fafc; border: 2px dashed #cbd5e1 !important; cursor: pointer;">
                            <div class="mb-3">
                                <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #3b82f6;"></i>
                                <p class="mt-2 mb-0" style="color: #64748b;">Drag & drop files here or click to choose</p>
                                <small class="text-muted">PDF, Images (JPG, PNG), DOCX</small>
                            </div>
                            
                            <input id="documentFile" type="file" accept=".pdf,.jpg,.jpeg,.png,.tif,.tiff,.docx" class="form-control d-none">
                            
                            <div class="d-grid gap-2 mb-3">
                                <button id="chooseFileBtn" class="btn btn-modern btn-patients">
                                    <i class="bi bi-folder2-open me-2"></i>Choose File
                                </button>
                                <button id="run-ocr" class="btn btn-modern btn-download">
                                    <i class="bi bi-play-fill me-2"></i>Process Document
                                </button>
                                <button id="resetBtn" class="btn btn-modern" style="background: #64748b; color: white;">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                </button>
                            </div>
                            
                            <div class="form-check form-switch text-start">
                                <input class="form-check-input" type="checkbox" id="enhancedOCRToggle">
                                <label class="form-check-label small text-muted" for="enhancedOCRToggle">Enhanced OCR</label>
                            </div>
                            
                            <div id="previewArea" class="mt-3"></div>
                            <div id="processingSpinner" class="text-center my-3 d-none">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div id="processingProgress" class="small text-muted mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label mb-0 fw-bold">Extracted Text</label>
                            <div class="btn-group btn-group-sm">
                                <button id="copy-text" type="button" class="btn btn-modern btn-patients" title="Copy to Clipboard">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                                <a id="download-text" class="btn btn-modern btn-search" href="#" download="ocr-result.txt" title="Download as Text">
                                    <i class="bi bi-download"></i>
                                </a>
                                <button id="save-server" type="button" class="btn btn-modern btn-download" title="Save to Server">
                                    <i class="bi bi-cloud-upload"></i>
                                </button>
                            </div>
                        </div>
                        <textarea id="extractedText" class="form-control" rows="20" placeholder="Extracted text will appear here..." style="font-family: monospace; font-size: 0.9rem;"></textarea>
                        <div id="save-status" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Patient Modal -->
<div class="modal fade" id="searchPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" style="max-height: 85vh;">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; height: 80vh;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-search me-2"></i>Search Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="overflow-y: auto;">
                <div class="mb-4 position-relative">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control form-control-lg border-start-0 search-box-modern" id="modalPatientSearch" placeholder="Search by name, ticket number, phone..." autocomplete="off" style="font-size: 1rem;">
                        <button class="btn btn-modern btn-search btn-lg" type="button" onclick="modalSearchPatient()">
                            Search
                        </button>
                    </div>
                    <div id="searchDropdown" class="search-dropdown" style="display: none;"></div>
                </div>
                <div id="modalSearchResults"></div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-modern btn-lg" style="background: #64748b; color: white;" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts Section -->
                <script src="https://cdn.jsdelivr.net/npm/tesseract.js@4.0.2/dist/tesseract.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js"></script>
                <!-- Mammoth.js for client-side DOCX -> text conversion -->
                <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
                <script src="/RHU%20SYSTEM/assets/js/admin-scan.js"></script>
                <script src="/RHU%20SYSTEM/assets/js/queue-dashboard.js"></script>

                <script>
                // Configure pdf.js worker
                if (window.pdfjsLib) {
                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js';
                }
                let currentQueue = <?php echo json_encode($todayQueue); ?> || [];
                // Shared tesseract worker reused across calls to reduce overhead
                // Use Tesseract.recognize directly (more compatible across builds).
                let selectedTicketId = null;

                // Helper wrapper to ensure cookies/session are sent with API requests
                function apiFetch(url, opts = {}) {
                    opts = opts || {};
                    if (!opts.credentials) opts.credentials = 'same-origin';
                    return fetch(url, opts);
                }

                // Create audio player for call notification sound (local MP3 file)
                let dashboardCallAudio = null;
                if (!document.getElementById('dashboard-call-audio')) {
                    dashboardCallAudio = document.createElement('audio');
                    dashboardCallAudio.id = 'dashboard-call-audio';
                    dashboardCallAudio.src = '/RHU%20SYSTEM/assets/audio/call-notification.mp3';
                    dashboardCallAudio.volume = 0.8;
                    document.body.appendChild(dashboardCallAudio);
                }

                function playDashboardCallSound() {
                    try {
                        const audio = document.getElementById('dashboard-call-audio');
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

                function updateDashboard(date = null) {
                    const dateParam = date ? `&date=${date}` : '';
                    apiFetch(`/RHU%20SYSTEM/public/api/queue.php?action=today${dateParam}`)
                        .then(response => response.json())
                        .then(data => {
                            console.log('Queue data:', data); // Debug log
                            if (data.success) {
                                if (!data.queue && data.tickets) {
                                    data.queue = data.tickets;
                                }
                                currentQueue = data.queue || [];

                                // Update queue table
                                const tbody = document.getElementById('queueTable');
                                if (!currentQueue.length) {
                                    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No patients in queue</td></tr>';
                                } else {
                                    tbody.innerHTML = currentQueue.map(ticket => `
                                        <tr>
                                            <td>${ticket.ticket_no}</td>
                                            <td>${ticket.first_name ? ticket.first_name + ' ' + ticket.last_name : ticket.patient_id}</td>
                                            <td>${ticket.service_type}</td>
                                            <td><span class="badge ${getStatusClass(ticket.status)}">${ticket.status}</span></td>
                                            <td class="waiting-time" data-created="${ticket.created_at}" data-status="${ticket.status}"><span class="text-danger">${ticket.status === 'cancelled' ? 'Cancelled' : formatWaitTime(ticket.created_at)}</span></td>
                                            <td>${new Date(ticket.created_at).toLocaleTimeString()}</td>
                                            <td>${getActionButtons(ticket)}</td>
                                        </tr>
                                    `).join('');
                                }

                                // Update stats
                                const stats = data.stats || {
                                    total_tickets: currentQueue.length,
                                    waiting_count: currentQueue.filter(t => t.status === 'waiting').length,
                                    serving_count: currentQueue.filter(t => t.status === 'serving').length,
                                    served_count: currentQueue.filter(t => t.status === 'served').length
                                };
                                currentQueue = data.queue;
                                updateStats(data.stats);
                                updateQueueTable(data.queue);
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching dashboard data:', error);
                        });
                }

                function updateStats(stats) {
                    document.getElementById('totalTickets').textContent = stats.total_tickets || 0;
                    document.getElementById('waitingTickets').textContent = stats.waiting_count || 0;
                    document.getElementById('servingTickets').textContent = stats.serving_count || 0;
                    document.getElementById('servedTickets').textContent = stats.served_count || 0;
                }

                function updateQueueTable(queue) {
                    const tbody = document.getElementById('queueTable');

                    if (!Array.isArray(queue) || queue.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No patients in queue</td></tr>';
                        return;
                    }

                    // Sort queue: waiting -> called -> serving -> served -> cancelled
                    const statusOrder = { 'waiting': 0, 'called': 1, 'serving': 2, 'served': 3, 'cancelled': 4 };
                    const sortedQueue = queue.sort((a, b) => {
                        return (statusOrder[a.status] || 99) - (statusOrder[b.status] || 99);
                    });

                    tbody.innerHTML = sortedQueue.map(ticket => {
                        const patientName = ticket.first_name && ticket.last_name ? 
                            `${ticket.first_name} ${ticket.last_name}` : 
                            ticket.patient_id;

                        return `
                            <tr>
                                <td><span class="badge badge-modern badge-ticket">${ticket.ticket_no}</span></td>
                                <td>${ticket.first_name || ''} ${ticket.last_name || ''}</td>
                                <td>${ticket.service_type}</td>
                                <td><span class="badge badge-modern badge-${ticket.status}">${ticket.status}</span></td>
                                <td data-created="${ticket.created_at}" data-status="${ticket.status}" data-frozen="${ticket.frozenWaitTime || ''}">
                                    <span class="text-danger fw-bold">${ticket.status === 'cancelled' ? 'Cancelled' : formatWaitTime(ticket.created_at)}</span>
                                </td>
                                <td><i class="bi bi-clock me-1"></i>${new Date(ticket.created_at).toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'})}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        ${getActionButtons(ticket)}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');
                    // Update wait times immediately for new rows
                    try { updateWaitTimes(); } catch (e) { /* ignore if function not ready */ }
                }

                // Merge or add updated ticket into currentQueue and refresh small parts of UI
                function mergeTicketToQueue(updated) {
                    if (!updated || !updated.id) return;
                    let found = false;
                    for (let i = 0; i < currentQueue.length; i++) {
                        if (currentQueue[i].id === updated.id) {
                            currentQueue[i] = Object.assign({}, currentQueue[i], updated);
                            found = true;
                            break;
                        }
                    }
                    if (!found) currentQueue.unshift(updated);
                    // re-render table and stats
                    updateQueueTable(currentQueue);
                    updateStats({
                        total_tickets: currentQueue.length,
                        waiting_count: currentQueue.filter(t => t.status === 'waiting').length,
                        serving_count: currentQueue.filter(t => t.status === 'serving').length,
                        served_count: currentQueue.filter(t => t.status === 'served').length
                    });
                }

                function getStatusClass(status) {
                    switch(status) {
                        case 'waiting': return 'bg-warning';
                        case 'called': return 'bg-info';
                        case 'serving': return 'bg-success';
                        case 'served': return 'bg-secondary';
                        case 'cancelled': return 'bg-danger';
                        default: return 'bg-light text-dark';
                    }
                }

                function getActionButtons(ticket) {
                    let buttons = '';

                    if (ticket.status === 'waiting') {
                        buttons += `<button class="btn btn-action btn-call" onclick="callTicket(${ticket.id})">Call</button>`;
                        buttons += `<button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>`;
                    } else if (ticket.status === 'called') {
                        buttons += `<button class="btn btn-action btn-serve" onclick="serveTicket(${ticket.id}, 'called')">Serve</button>`;
                        buttons += `<button class="btn btn-action btn-requeue" onclick="requeueTicket(${ticket.id})">Requeue</button>`;
                        buttons += `<button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>`;
                    } else if (ticket.status === 'serving') {
                        buttons += `<button class="btn btn-action btn-complete" onclick="serveTicket(${ticket.id}, 'serving')">Complete</button>`;
                        buttons += `<button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>`;
                    } else if (ticket.status === 'cancelled') {
                        buttons += `<button class="btn btn-action btn-requeue" onclick="requeueCancelledTicket(${ticket.id})">Requeue</button>`;
                    }

                    return buttons;
                }

                function confirmCallTicket(ticketId) {
                    callTicket(ticketId);
                }

                function callTicket(ticketId, ticketNo) {
                    console.log('callTicket() called with ticketId:', ticketId, 'ticketNo:', ticketNo);
                    
                    // Always prefer ticket_id since it's the primary key and most reliable
                    // but fallback to ticket_no if ID is not available
                    let apiPayload = {};
                    if (ticketId) {
                        apiPayload.ticket_id = ticketId;
                        console.log('Using ticket_id for API:', ticketId);
                    } else if (ticketNo) {
                        apiPayload.ticket_no = ticketNo;
                        console.log('Using ticket_no for API:', ticketNo);
                    } else {
                        console.error('No ticket identifier provided to callTicket');
                        showAlert('Error: No ticket information available', 'danger');
                        return;
                    }
                    
                    const jsonBody = JSON.stringify(apiPayload);
                    console.log('Final API payload:', jsonBody);
                    console.log('Payload length:', jsonBody.length);
                    console.log('Payload bytes:', new Blob([jsonBody]).size);
                    
                    const fetchOpts = {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: jsonBody
                    };
                    console.log('Fetch options:', JSON.stringify(fetchOpts));
                    console.log('Body from options:', fetchOpts.body);
                    console.log('Body type:', typeof fetchOpts.body);
                    
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=call', fetchOpts)
                    .then(response => response.json())
                    .then(data => {
                        console.log('API response:', data);
                        
                        // NEW: Log debug info if present
                        if (data.debug) {
                            console.log('=== API DEBUG INFO ===');
                            console.log('raw_input:', data.debug.raw_input);
                            console.log('raw_length:', data.debug.raw_length);
                            console.log('decoded:', data.debug.decoded);
                            console.log('json_error:', data.debug.json_error);
                            console.log('ticket_id extracted:', data.debug.ticket_id);
                            console.log('ticket_no extracted:', data.debug.ticket_no);
                            console.log('=== END DEBUG ===');
                        }
                        
                        if (data.success) {
                            // Get the returned ticket
                            const returnedTicket = data.ticket;
                            
                            // Calculate current wait time at the moment of calling
                            if (returnedTicket) {
                                const createdAt = new Date(returnedTicket.created_at);
                                const now = new Date();
                                const waitTimeMs = now - createdAt;
                                const waitTimeSeconds = Math.floor(waitTimeMs / 1000);
                                
                                // Format and store the frozen wait time
                                let frozenWaitTime = '';
                                if (waitTimeSeconds < 60) {
                                    frozenWaitTime = waitTimeSeconds + 's';
                                } else if (waitTimeSeconds < 3600) {
                                    const minutes = Math.floor(waitTimeSeconds / 60);
                                    const seconds = waitTimeSeconds % 60;
                                    frozenWaitTime = minutes + 'm ' + seconds + 's';
                                } else {
                                    const hours = Math.floor(waitTimeSeconds / 3600);
                                    const minutes = Math.floor((waitTimeSeconds % 3600) / 60);
                                    frozenWaitTime = hours + 'h ' + minutes + 'm';
                                }
                                
                                console.log('Frozen wait time:', frozenWaitTime);
                                
                                // Add frozen wait time to ticket for UI display
                                returnedTicket.frozenWaitTime = frozenWaitTime;
                            }
                            
                            // merge returned ticket into currentQueue so UI updates immediately
                            if (returnedTicket) mergeTicketToQueue(returnedTicket);
                            showAlert('Patient called successfully', 'success');

                            // Play notification sound using local MP3 file
                            playDashboardCallSound();
                            // Notify other tabs/windows (waiting-room) so popup can show immediately
                            try {
                                const payload = { id: returnedTicket.id, ts: Date.now() };
                                try { localStorage.setItem('rhu_ticket_called', JSON.stringify(payload)); } catch(e) {}
                                try { const bc = new BroadcastChannel('rhu_channel'); bc.postMessage(payload); bc.close(); } catch(e) {}
                            } catch (e) { /* ignore */ }
                        } else {
                            showAlert('Error: ' + data.message, 'danger');
                        }
                    })
                    .catch(err => {
                        console.error('callTicket error:', err);
                        showAlert('Error: ' + err.message, 'danger');
                    });
                }

                function serveTicket(ticketId, currentStatus) {
                    // If currentStatus is 'called' -> start serving; if 'serving' -> finish
                    const action = currentStatus === 'serving' ? 'finish' : 'serve';

                    apiFetch(`/RHU%20SYSTEM/public/api/queue.php?action=${action}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ticket_id: ticketId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const returnedTicket = data.ticket;
                            
                            // Capture and freeze the wait time when status changes to serving/served
                            if (returnedTicket) {
                                const createdAt = new Date(returnedTicket.created_at);
                                const now = new Date();
                                const waitTimeMs = now - createdAt;
                                const waitTimeSeconds = Math.floor(waitTimeMs / 1000);
                                
                                // Format and store the frozen wait time
                                let frozenWaitTime = '';
                                if (waitTimeSeconds < 60) {
                                    frozenWaitTime = waitTimeSeconds + 's';
                                } else if (waitTimeSeconds < 3600) {
                                    const minutes = Math.floor(waitTimeSeconds / 60);
                                    const seconds = waitTimeSeconds % 60;
                                    frozenWaitTime = minutes + 'm ' + seconds + 's';
                                } else {
                                    const hours = Math.floor(waitTimeSeconds / 3600);
                                    const minutes = Math.floor((waitTimeSeconds % 3600) / 60);
                                    frozenWaitTime = hours + 'h ' + minutes + 'm';
                                }
                                
                                returnedTicket.frozenWaitTime = frozenWaitTime;
                            }
                            
                            if (returnedTicket) mergeTicketToQueue(returnedTicket);
                            showAlert(currentStatus === 'serving' ? 'Patient marked as served' : 'Patient moved to serving', 'success');
                        } else {
                            showAlert('Error: ' + data.message, 'danger');
                        }
                    })
                    .catch(err => showAlert('Error: ' + err.message, 'danger'));
                }

                function requeueTicket(ticketId) {
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=requeue', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ticket_id: ticketId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateDashboard();
                            showAlert('Patient requeued successfully', 'success');
                        } else {
                            showAlert('Error: ' + data.message, 'danger');
                        }
                    });
                }

                function requeueCancelledTicket(ticketId) {
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=requeue', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ticket_id: ticketId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateDashboard();
                            showAlert('Ticket requeued successfully', 'success');
                        } else {
                            showAlert('Error: ' + (data.message || 'Unable to requeue'), 'danger');
                        }
                    })
                    .catch(err => showAlert('Error: ' + err.message, 'danger'));
                }

                function cancelTicket(ticketId) {
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=cancel', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ ticket_id: ticketId })
                        })
                        .then(response => {
                            const ct = response.headers.get('content-type') || '';
                            if (ct.indexOf('application/json') !== -1) {
                                return response.json();
                            }
                            return response.text().then(text => { throw new Error(text || 'Unexpected server response'); });
                        })
                        .then(data => {
                            if (data.success) {
                                // Update queue in real-time without full page refresh
                                if (data.ticket) {
                                    mergeTicketToQueue(data.ticket);
                                } else {
                                    // If no ticket in response, refetch to get updated ticket
                                    updateDashboard();
                                }
                                showAlert('Ticket cancelled successfully', 'success');
                            } else {
                                showAlert('Error: ' + (data.message || 'Unknown error'), 'danger');
                            }
                        })
                        .catch(err => {
                            showAlert('Error cancelling ticket: ' + err.message, 'danger');
                        });
                }

                // ===== BULK ACTION FUNCTIONS =====
                let currentBulkAction = null;
                let selectedTicketIds = new Set();

                function openBulkActionModal(action) {
                    // Get tickets based on action type
                    const todayTickets = currentQueue.filter(t => {
                        if (action === 'served') {
                            return ['called'].includes(t.status);
                        } else if (action === 'requeue') {
                            return ['called', 'cancelled'].includes(t.status);
                        } else if (action === 'cancel') {
                            return ['waiting', 'called', 'serving'].includes(t.status);
                        }
                        return false;
                    });

                    if (todayTickets.length === 0) {
                        showAlert(`No tickets available for ${action} action`, 'info');
                        return;
                    }

                    currentBulkAction = action;
                    selectedTicketIds.clear();

                    // Update modal title and button
                    const actionLabels = {
                        'served': 'Mark as Served',
                        'requeue': 'Requeue',
                        'cancel': 'Cancel'
                    };

                    const actionColors = {
                        'served': '#10b981',
                        'requeue': '#f59e0b',
                        'cancel': '#ef4444'
                    };

                    document.getElementById('bulkActionTitle').textContent = actionLabels[action];
                    document.getElementById('bulkActionButtonText').textContent = actionLabels[action];
                    const confirmBtn = document.getElementById('bulkActionConfirmBtn');
                    confirmBtn.style.background = actionColors[action];
                    confirmBtn.onclick = () => executeBulkAction(action);

                    // Populate ticket checklist
                    const container = document.getElementById('ticketChecklistContainer');
                    container.innerHTML = todayTickets.map((ticket, idx) => `
                        <div class="form-check mb-3 p-3" style="border: 2px solid #3b82f6; border-radius: 10px; background: #ffffff; transition: all 0.2s ease; display: grid; grid-template-columns: 28px 1fr; gap: 12px; align-items: start;" onmouseover="this.style.borderColor='#1d4ed8'; this.style.boxShadow='0 4px 12px rgba(59, 130, 246, 0.15)'" onmouseout="this.style.borderColor='#3b82f6'; this.style.boxShadow='none'">
                            <input 
                                class="form-check-input ticket-checkbox" 
                                type="checkbox" 
                                id="ticket_${ticket.id}" 
                                value="${ticket.id}"
                                onchange="updateSelectedCount()"
                                style="width: 28px; height: 28px; cursor: pointer; margin-top: 2px; accent-color: #3b82f6; flex-shrink: 0;"
                            >
                            <label class="form-check-label w-100 cursor-pointer" for="ticket_${ticket.id}" style="cursor: pointer; margin: 0;">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div style="flex: 1; min-width: 0;">
                                        <strong style="color: #1f2937; font-size: 1.05rem; display: block;">${ticket.ticket_no}</strong>
                                        <span style="color: #374151; font-size: 0.95rem; font-weight: 500; display: block;">${ticket.first_name || ''} ${ticket.last_name || ''}</span>
                                        <div style="color: #6b7280; font-size: 0.85rem; margin-top: 6px;">
                                            <i class="bi bi-clock me-1"></i>${ticket.service_type || 'General'} • ${new Date(ticket.created_at).toLocaleTimeString()}
                                        </div>
                                    </div>
                                    <div style="flex-shrink: 0;">
                                        <span class="badge badge-modern badge-${ticket.status}" style="font-size: 0.75rem; white-space: nowrap;">${ticket.status}</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    `).join('');

                    updateSelectedCount();

                    // Show modal
                    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('bulkActionModal'));
                    modal.show();
                }

                function updateSelectedCount() {
                    const checkboxes = document.querySelectorAll('.ticket-checkbox:checked');
                    selectedTicketIds.clear();
                    checkboxes.forEach(cb => {
                        selectedTicketIds.add(parseInt(cb.value));
                    });
                    document.getElementById('selectedCount').textContent = selectedTicketIds.size;
                }

                function selectAllTickets() {
                    document.querySelectorAll('.ticket-checkbox').forEach(cb => {
                        cb.checked = true;
                    });
                    updateSelectedCount();
                }

                function deselectAllTickets() {
                    document.querySelectorAll('.ticket-checkbox').forEach(cb => {
                        cb.checked = false;
                    });
                    updateSelectedCount();
                }

                function executeBulkAction(action) {
                    if (selectedTicketIds.size === 0) {
                        showAlert('Please select at least one ticket', 'warning');
                        return;
                    }

                    const ticketIds = Array.from(selectedTicketIds);
                    const confirmMsg = {
                        'served': `Mark ${ticketIds.length} ticket(s) as served?`,
                        'requeue': `Requeue ${ticketIds.length} ticket(s)?`,
                        'cancel': `Cancel ${ticketIds.length} ticket(s)?`
                    };

                    if (!confirm(confirmMsg[action])) return;

                    // Call bulk API endpoint
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=bulk', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            action: action,
                            ticket_ids: ticketIds
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Close modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('bulkActionModal'));
                            if (modal) modal.hide();
                            
                            // Refresh dashboard
                            updateDashboard();
                            
                            // Show success message
                            const messages = {
                                'served': 'Tickets marked as served successfully',
                                'requeue': 'Tickets requeued successfully',
                                'cancel': 'Tickets cancelled successfully'
                            };
                            showAlert(messages[action], 'success');
                        } else {
                            showAlert('Error: ' + (data.message || 'Operation failed'), 'danger');
                        }
                    })
                    .catch(err => {
                        showAlert('Error executing bulk action: ' + err.message, 'danger');
                    });
                }

                function searchPatient() {
                    const query = document.getElementById('patientSearch').value;
                    if (query.trim() === '') return;

                    apiFetch(`/RHU%20SYSTEM/public/api/queue.php?action=search&q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                displaySearchResults(data.results, 'searchResults');
                            }
                        });
                }

                function modalSearchPatient() {
                    const query = document.getElementById('modalPatientSearch').value;
                    const dropdown = document.getElementById('searchDropdown');
                    
                    if (query.trim() === '') {
                        dropdown.style.display = 'none';
                        return;
                    }

                    apiFetch(`/RHU%20SYSTEM/public/api/queue.php?action=search&q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                displaySearchDropdown(data.results);
                            }
                        })
                        .catch(err => {
                            console.error('Search error:', err);
                            dropdown.innerHTML = '<div class="search-dropdown-empty">Error searching patients</div>';
                            dropdown.style.display = 'block';
                        });
                }
                
                function displaySearchDropdown(results) {
                    const dropdown = document.getElementById('searchDropdown');
                    
                    if (!results || results.length === 0) {
                        dropdown.innerHTML = `
                            <div class="search-dropdown-empty">
                                <i class="bi bi-search fs-1 d-block mb-3 opacity-25"></i>
                                <div class="fw-bold mb-1">No results found</div>
                                <div class="small text-muted">Try searching with a different keyword</div>
                            </div>
                        `;
                        dropdown.style.display = 'block';
                        return;
                    }
                    
                    dropdown.innerHTML = results.map(ticket => `
                        <div class="search-dropdown-item" onclick="selectSearchResult(${ticket.id})">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="patient-name">
                                        <span class="badge badge-modern badge-ticket me-2">${ticket.ticket_no}</span>
                                        ${ticket.first_name} ${ticket.last_name}
                                    </div>
                                    <div class="patient-info">
                                        <div class="patient-info-item">
                                            <i class="bi bi-heart-pulse-fill"></i>
                                            <span>${ticket.service_type}</span>
                                        </div>
                                        ${ticket.phone ? `
                                            <div class="patient-info-item">
                                                <i class="bi bi-telephone-fill"></i>
                                                <span>${ticket.phone}</span>
                                            </div>
                                        ` : ''}
                                        ${ticket.created_at ? `
                                            <div class="patient-info-item">
                                                <i class="bi bi-clock-fill"></i>
                                                <span>${new Date(ticket.created_at).toLocaleString('en-US', {month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</span>
                                            </div>
                                        ` : ''}
                                    </div>
                                </div>
                                <span class="badge badge-modern badge-${ticket.status}">${ticket.status}</span>
                            </div>
                        </div>
                    `).join('');
                    
                    dropdown.style.display = 'block';
                }
                
                function selectSearchResult(ticketId) {
                    const dropdown = document.getElementById('searchDropdown');
                    dropdown.style.display = 'none';
                    
                    // Find the ticket in current queue and scroll to it
                    const ticket = currentQueue.find(t => t.id === ticketId);
                    if (ticket) {
                        showAlert(`Selected: ${ticket.first_name} ${ticket.last_name} (${ticket.ticket_no})`, 'info');
                        
                        // Highlight the row in the table
                        const rows = document.querySelectorAll('#queueTable tr');
                        rows.forEach(row => {
                            const ticketCell = row.querySelector('td:first-child');
                            if (ticketCell && ticketCell.textContent.includes(ticket.ticket_no)) {
                                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                row.style.background = '#dbeafe';
                                setTimeout(() => {
                                    row.style.background = '';
                                }, 2000);
                            }
                        });
                    }
                    
                    // Close the search modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('searchPatientModal'));
                    if (modal) modal.hide();
                }

                function displaySearchResults(results, containerId) {
                    const container = document.getElementById(containerId);
                    const isModal = containerId === 'modalSearchResults';

                    if (results.length === 0) {
                        container.innerHTML = `
                            <div class="text-center py-${isModal ? '5' : '3'}">
                                <i class="bi bi-inbox ${isModal ? 'display-4' : 'fs-3'} text-muted opacity-25"></i>
                                <p class="text-muted mt-2 ${isModal ? '' : 'small'}">No results found</p>
                            </div>
                        `;
                        return;
                    }

                    container.innerHTML = results.map(ticket => `
                        <div class="card mb-2" style="border-radius: ${isModal ? '12px' : '8px'}; border: 1px solid #e5e7eb; overflow: hidden;">
                            <div class="card-body p-${isModal ? '3' : '2'}">
                                <div class="d-flex justify-content-between align-items-start mb-${isModal ? '2' : '1'}">
                                    <div class="${isModal ? 'h6' : ''} mb-0" style="font-size: ${isModal ? '1rem' : '0.85rem'};">
                                        <span class="badge badge-modern badge-ticket me-1" style="font-size: ${isModal ? '0.75rem' : '0.65rem'};">${ticket.ticket_no}</span>
                                        <strong>${ticket.first_name} ${ticket.last_name}</strong>
                                    </div>
                                    <span class="badge badge-modern badge-${ticket.status}" style="font-size: ${isModal ? '0.75rem' : '0.65rem'};">${ticket.status}</span>
                                </div>
                                <p class="card-text mb-${isModal ? '2' : '1'}" style="font-size: ${isModal ? '0.9rem' : '0.75rem'};">
                                    <small class="text-muted">
                                        <i class="bi bi-heart-pulse me-1"></i>${ticket.service_type}
                                    </small>
                                    ${ticket.phone && isModal ? `<br><small class="text-muted"><i class="bi bi-telephone me-1"></i>${ticket.phone}</small>` : ''}
                                    ${ticket.created_at && isModal ? `<br><small class="text-muted"><i class="bi bi-clock me-1"></i>${new Date(ticket.created_at).toLocaleString()}</small>` : ''}
                                </p>
                                ${isModal ? '' : `
                                    <div class="btn-group btn-group-sm w-100" role="group">
                                        ${ticket.status === 'waiting' ? `
                                            <button class="btn btn-action btn-call" onclick="callTicket(${ticket.id})">Call</button>
                                            <button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>
                                        ` : ticket.status === 'called' ? `
                                            <button class="btn btn-action btn-serve" onclick="serveTicket(${ticket.id})">Serve</button>
                                            <button class="btn btn-action btn-requeue" onclick="requeueTicket(${ticket.id})">Requeue</button>
                                            <button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>
                                        ` : ticket.status === 'serving' ? `
                                            <button class="btn btn-action btn-complete" onclick="serveTicket(${ticket.id})">Complete</button>
                                            <button class="btn btn-action btn-cancel" onclick="cancelTicket(${ticket.id})">Cancel</button>
                                        ` : ''}
                                    </div>
                                `}
                            </div>
                        </div>
                    `).join('');
                }

                function showAlert(message, type) {
                    // Create toast container if it doesn't exist
                    let container = document.querySelector('.toast-container-custom');
                    if (!container) {
                        container = document.createElement('div');
                        container.className = 'toast-container-custom';
                        document.body.appendChild(container);
                    }

                    // Map Bootstrap alert types to toast types
                    const typeMap = {
                        'success': 'success',
                        'danger': 'error',
                        'warning': 'warning',
                        'info': 'info'
                    };
                    const toastType = typeMap[type] || 'info';

                    // Icon mapping
                    const iconMap = {
                        'success': 'bi-check-circle-fill',
                        'error': 'bi-x-circle-fill',
                        'warning': 'bi-exclamation-triangle-fill',
                        'info': 'bi-info-circle-fill'
                    };

                    // Title mapping
                    const titleMap = {
                        'success': 'Success',
                        'error': 'Error',
                        'warning': 'Warning',
                        'info': 'Information'
                    };

                    // Create toast element
                    const toast = document.createElement('div');
                    toast.className = `toast-custom toast-${toastType}`;
                    toast.innerHTML = `
                        <i class="bi ${iconMap[toastType]} toast-icon"></i>
                        <div class="toast-content">
                            <div class="toast-title">${titleMap[toastType]}</div>
                            <p class="toast-message">${message}</p>
                        </div>
                        <button class="toast-close" onclick="this.parentElement.remove()">
                            <i class="bi bi-x"></i>
                        </button>
                    `;

                    container.appendChild(toast);

                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        toast.classList.add('hiding');
                        setTimeout(() => {
                            if (toast.parentElement) {
                                toast.remove();
                            }
                        }, 300);
                    }, 5000);
                }

                // Document scanning and OCR functions (client-side using Tesseract.js, pdf.js, Mammoth.js)
                async function processDocument() {
                    console.log('processDocument() called');
                    const fileInput = document.getElementById('documentFile');
                    const processingSpinner = document.getElementById('processingSpinner');
                    const processingProgress = document.getElementById('processingProgress');
                    const extractedText = document.getElementById('extractedText');
                    const previewArea = document.getElementById('previewArea');

                    if (!fileInput.files || !fileInput.files[0]) {
                        showAlert('Please select a file first', 'warning');
                        return;
                    }

                    const file = fileInput.files[0];
                    processingSpinner.classList.remove('d-none');
                    processingProgress.textContent = '';
                    extractedText.value = '';

                    try {
                        if (file.type.startsWith('image/')) {
                            const dataURL = await readFileAsDataURL(file);
                            previewArea.innerHTML = `<img src="${dataURL}" class="img-fluid mb-2" style="max-height:600px; width:auto; display:block; margin:0 auto;">`;

                            if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
                            const res = await Tesseract.recognize(dataURL, 'eng', { logger: m => {
                                if (m && m.progress != null) processingProgress.textContent = `${m.status || ''} ${(m.progress*100).toFixed(0)}%`;
                            }});
                            const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
                            extractedText.value = formatExtractedText(text);
                        } else if (file.type === 'application/pdf') {
                            const arrayBuffer = await file.arrayBuffer();
                            const loadingTask = pdfjsLib.getDocument({ data: arrayBuffer });
                            const pdf = await loadingTask.promise;
                            let collected = '';

                            // Limit pages to avoid long processing on large PDFs
                            const maxPages = Math.min(pdf.numPages, 5);
                            previewArea.innerHTML = '';

                            // use Tesseract.recognize for OCR on rendered pages
                            for (let i = 1; i <= maxPages; i++) {
                                const page = await pdf.getPage(i);

                                // Try textContent first
                                const textContent = await page.getTextContent();
                                const pageText = textContent.items.map(it => it.str).join(' ');

                                if (pageText && pageText.trim().length > 50) {
                                    collected += pageText + '\n\n';
                                    if (i === 1) {
                                        // render first page as preview
                                        const viewport = page.getViewport({ scale: 1.5 });
                                        const canvas = document.createElement('canvas');
                                        canvas.width = viewport.width;
                                        canvas.height = viewport.height;
                                        const ctx = canvas.getContext('2d');
                                        await page.render({ canvasContext: ctx, viewport: viewport }).promise;
                                        previewArea.appendChild(canvas);
                                    }
                                } else {
                                    // Render page and OCR
                                    const viewport = page.getViewport({ scale: 2 });
                                    const canvas = document.createElement('canvas');
                                    canvas.width = viewport.width;
                                    canvas.height = viewport.height;
                                    const ctx = canvas.getContext('2d');
                                    await page.render({ canvasContext: ctx, viewport: viewport }).promise;

                                    if (i === 1) previewArea.appendChild(canvas);

                                    const dataURL = canvas.toDataURL('image/png');
                                    if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
                                    const res = await Tesseract.recognize(dataURL, 'eng', { logger: m => {
                                        if (m && m.progress != null) processingProgress.textContent = `${m.status || ''} ${(m.progress*100).toFixed(0)}%`;
                                    }});
                                    const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
                                    collected += text + '\n\n';
                                }
                            }

                            extractedText.value = formatExtractedText(collected);
                        } else if (file.name && file.name.toLowerCase().endsWith('.docx')) {
                            const arrayBuffer = await file.arrayBuffer();
                            const result = await mammoth.extractRawText({ arrayBuffer: arrayBuffer });
                            const text = result && result.value ? result.value : '';
                            extractedText.value = formatExtractedText(text);
                            previewArea.innerHTML = `
                                <div class="alert alert-info mb-2">
                                    <i class="bi bi-file-earmark-word me-2"></i>
                                    ${file.name} (${(file.size/1024/1024).toFixed(2)} MB)
                                </div>
                            `;
                        } else {
                            throw new Error('Unsupported file type. Use PDF, image, or DOCX.');
                        }

                    } catch (err) {
                        showAlert('Error: ' + err.message, 'danger');
                    } finally {
                        processingSpinner.classList.add('d-none');
                        processingProgress.textContent = '';
                    }
                }

                function readFileAsDataURL(file) {
                    return new Promise((resolve, reject) => {
                        const reader = new FileReader();
                        reader.onload = () => resolve(reader.result);
                        reader.onerror = reject;
                        reader.readAsDataURL(file);
                    });
                }

                function formatExtractedText(text) {
                    if (!text) return '';
                    // Normalize whitespace and paragraphs
                    text = text.replace(/\r/g, '\n');
                    text = text.replace(/\n\s*\n+/g, '\n\n');
                    text = text.replace(/\s+$/gm, '');
                    // Collapse excessive spaces
                    text = text.replace(/[ \t]{2,}/g, ' ');
                    return text.trim();
                }

                function copyText() {
                    const extractedText = document.getElementById('extractedText');
                    extractedText.select();
                    document.execCommand('copy');
                    showAlert('Text copied to clipboard', 'success');
                }

                function downloadText() {
                    const extractedText = document.getElementById('extractedText');
                    const blob = new Blob([extractedText.value], { type: 'text/plain' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'extracted_text_' + new Date().toISOString().slice(0,10) + '.txt';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                }

                async function saveToServer() {
                    const extractedText = document.getElementById('extractedText');

                    try {
                        const response = await apiFetch('/RHU%20SYSTEM/public/api/documents.php?action=save', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                text: extractedText.value,
                                filename: 'document_' + new Date().toISOString().slice(0,10) + '.txt'
                            })
                        });

                        const result = await response.json();

                        if (result.success) {
                            showAlert('Text saved successfully', 'success');
                        } else {
                            throw new Error(result.message || 'Save failed');
                        }
                    } catch (error) {
                        showAlert('Error: ' + error.message, 'danger');
                    }
                }

                // Quick action functions
                // DIRECT APPROACH: No modal, immediately call API
                function callNextPatientDirect() {
                    console.log('=== callNextPatientDirect START ===');
                    
                    // Filter waiting tickets
                    const waitingTickets = currentQueue.filter(t => t.status === 'waiting');
                    console.log('Waiting tickets:', waitingTickets.length);
                    
                    if (waitingTickets.length === 0) {
                        showAlert('No waiting patients in queue', 'warning');
                        return;
                    }
                    
                    // Find longest wait
                    const now = new Date();
                    let longestWait = null;
                    let maxTime = -1;
                    
                    waitingTickets.forEach(t => {
                        const wait = now - new Date(t.created_at);
                        if (wait > maxTime) {
                            maxTime = wait;
                            longestWait = t;
                        }
                    });
                    
                    console.log('Selected ticket:', longestWait);
                    
                    if (!longestWait) {
                        showAlert('Could not find longest waiting patient', 'warning');
                        return;
                    }
                    
                    // Store the ticket for confirmation
                    window.nextTicketToCall = longestWait;
                    
                    // Calculate wait time for display
                    const waitTimeSeconds = Math.floor(maxTime / 1000);
                    let waitTimeDisplay = '';
                    if (waitTimeSeconds < 60) {
                        waitTimeDisplay = waitTimeSeconds + 's';
                    } else if (waitTimeSeconds < 3600) {
                        const minutes = Math.floor(waitTimeSeconds / 60);
                        const seconds = waitTimeSeconds % 60;
                        waitTimeDisplay = minutes + 'm ' + seconds + 's';
                    } else {
                        const hours = Math.floor(waitTimeSeconds / 3600);
                        const minutes = Math.floor((waitTimeSeconds % 3600) / 60);
                        waitTimeDisplay = hours + 'h ' + minutes + 'm';
                    }
                    
                    // Populate modal with ticket info
                    document.getElementById('callNextTicketNo').textContent = longestWait.ticket_no;
                    document.getElementById('callNextPatientName').textContent = (longestWait.first_name || '') + ' ' + (longestWait.last_name || '');
                    document.getElementById('callNextServiceType').textContent = longestWait.service_type || 'General';
                    document.getElementById('callNextQueuePosition').textContent = '1'; // Since it's the longest waiting
                    
                    console.log('Showing confirmation modal for ticket:', longestWait);
                    
                    // Show modal
                    const modal = document.getElementById('callNextConfirmModal');
                    if (modal) {
                        const bsModal = bootstrap.Modal.getOrCreateInstance(modal);
                        bsModal.show();
                    } else {
                        console.error('Confirmation modal not found, calling API directly');
                        callTicketDirect(longestWait.id, longestWait.ticket_no);
                    }
                }

                // Call the API directly with ticket info
                function callTicketDirect(ticketId, ticketNo) {
                    console.log('callTicketDirect() called with ticketId:', ticketId, 'ticketNo:', ticketNo);
                    
                    const payload = {
                        ticket_id: ticketId,
                        ticket_no: ticketNo
                    };
                    
                    const jsonBody = JSON.stringify(payload);
                    console.log('Payload:', jsonBody);
                    
                    apiFetch('/RHU%20SYSTEM/public/api/queue.php?action=call', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: jsonBody,
                        credentials: 'same-origin'
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('API response:', data);
                        
                        if (data.success) {
                            showAlert('Patient called successfully!', 'success');
                            if (data.ticket) {
                                mergeTicketToQueue(data.ticket);
                            }
                            playDashboardCallSound();
                        } else {
                            showAlert('Error: ' + (data.message || 'API call failed'), 'danger');
                        }
                    })
                    .catch(err => {
                        console.error('API error:', err);
                        showAlert('Error: ' + err.message, 'danger');
                    });
                }

                function callNextPatient() {
                    // Get all waiting tickets
                    const waitingTickets = currentQueue.filter(t => t.status === 'waiting');
                    console.log('=== callNextPatient START ===');
                    console.log('currentQueue sample (first 3):', JSON.stringify(currentQueue.slice(0, 3), null, 2));
                    console.log('Waiting tickets found:', waitingTickets.length);
                    if (waitingTickets.length > 0) {
                        console.log('First waiting ticket (FULL):', JSON.stringify(waitingTickets[0], null, 2));
                    }
                    
                    if (waitingTickets.length === 0) {
                        showAlert('No waiting patients in queue', 'warning');
                        return;
                    }
                    
                    // Find the ticket with the longest wait time (created_at earliest = waiting longest)
                    const now = new Date();
                    let longestWaitTicket = null;
                    let maxWaitTime = -1;
                    
                    waitingTickets.forEach(ticket => {
                        const createdAt = new Date(ticket.created_at);
                        const waitTimeMs = now - createdAt;
                        
                        if (waitTimeMs > maxWaitTime) {
                            maxWaitTime = waitTimeMs;
                            longestWaitTicket = ticket;
                        }
                    });
                    
                    console.log('Longest wait ticket found:', JSON.stringify(longestWaitTicket, null, 2));
                    console.log('Ticket number raw:', longestWaitTicket?.ticket_no);
                    console.log('Ticket number type:', typeof longestWaitTicket?.ticket_no);
                    
                    if (!longestWaitTicket) {
                        showAlert('Could not find patient to call', 'warning');
                        return;
                    }
                    
                    // Show confirmation modal
                    const modal = document.getElementById('callNextConfirmModal');
                    if (!modal) {
                        console.error('Call next confirmation modal not found');
                        return;
                    }
                    
                    // Calculate wait time in seconds and format it
                    const waitTimeSeconds = Math.floor(maxWaitTime / 1000);
                    let waitTimeDisplay = '';
                    if (waitTimeSeconds < 60) {
                        waitTimeDisplay = waitTimeSeconds + 's';
                    } else if (waitTimeSeconds < 3600) {
                        const minutes = Math.floor(waitTimeSeconds / 60);
                        const seconds = waitTimeSeconds % 60;
                        waitTimeDisplay = minutes + 'm ' + seconds + 's';
                    } else {
                        const hours = Math.floor(waitTimeSeconds / 3600);
                        const minutes = Math.floor((waitTimeSeconds % 3600) / 60);
                        waitTimeDisplay = hours + 'h ' + minutes + 'm';
                    }
                    
                    // Populate modal with ticket info
                    document.getElementById('callNextTicketNo').textContent = longestWaitTicket.ticket_no;
                    document.getElementById('callNextPatientName').textContent = (longestWaitTicket.first_name || '') + ' ' + (longestWaitTicket.last_name || '');
                    document.getElementById('callNextServiceType').textContent = longestWaitTicket.service_type || 'General';
                    document.getElementById('callNextQueuePosition').textContent = '1'; // Since it's the longest waiting
                    
                    // Store the COMPLETE ticket object for confirmation
                    window.nextTicketToCall = longestWaitTicket;
                    console.log('Stored complete nextTicketToCall:', JSON.stringify(window.nextTicketToCall, null, 2));
                    console.log('ID:', window.nextTicketToCall.id);
                    console.log('ticket_no:', window.nextTicketToCall.ticket_no);
                    console.log('=== callNextPatient END ===');
                    
                    // Show modal
                    const bsModal = bootstrap.Modal.getOrCreateInstance(modal);
                    bsModal.show();
                }
                
                function confirmCallNext() {
                    console.log('=== confirmCallNext START ===');
                    const ticketData = window.nextTicketToCall;
                    console.log('ticketData from window:', JSON.stringify(ticketData, null, 2));
                    
                    if (!ticketData) {
                        console.error('No ticketData available');
                        showAlert('No ticket data available', 'warning');
                        return;
                    }
                    
                    const ticketId = ticketData.id;
                    const ticketNo = ticketData.ticket_no;
                    
                    console.log('Extracted ticketId:', ticketId, 'type:', typeof ticketId);
                    console.log('Extracted ticketNo:', ticketNo, 'type:', typeof ticketNo);
                    
                    if (!ticketId && !ticketNo) {
                        console.error('Neither ID nor ticket_no found:', ticketData);
                        showAlert('Error: Ticket information not found. Please try again.', 'danger');
                        return;
                    }
                    
                    // Hide modal first
                    const modal = bootstrap.Modal.getInstance(document.getElementById('callNextConfirmModal'));
                    if (modal) modal.hide();
                    
                    // Clear the stored data to prevent reuse
                    window.nextTicketToCall = null;
                    console.log('About to call callTicketDirect with ticketId:', ticketId, 'ticketNo:', ticketNo);
                    console.log('=== confirmCallNext END ===');
                    
                    // Call the ticket using the direct API approach
                    callTicketDirect(ticketId, ticketNo);
                }

                function markCurrentAsServed() {
                    const servingTicket = currentQueue.find(t => t.status === 'serving' || t.status === 'called');
                    if (servingTicket) {
                        serveTicket(servingTicket.id, servingTicket.status);
                    } else {
                        showAlert('No patient to mark as served', 'warning');
                    }
                }

                function requeueCurrentPatient() {
                    const ticket = currentQueue.find(t => t.status === 'called' || t.status === 'serving');
                    if (ticket) {
                        requeueTicket(ticket.id);
                    } else {
                        showAlert('No patient to requeue', 'warning');
                    }
                }

                function cancelCurrentTicket() {
                    const ticket = currentQueue.find(t => ['waiting', 'called', 'serving'].includes(t.status));
                    if (ticket) {
                        cancelTicket(ticket.id);
                    } else {
                        showAlert('No active ticket to cancel', 'warning');
                    }
                }

                function captureFromCamera() {
                    navigator.mediaDevices.getUserMedia({ video: true })
                        .then(function(stream) {
                            const video = document.createElement('video');
                            const canvas = document.createElement('canvas');
                            const previewArea = document.getElementById('previewArea');

                            previewArea.innerHTML = '';
                            previewArea.appendChild(video);

                            const captureBtn = document.createElement('button');
                            captureBtn.className = 'btn btn-primary mt-2';
                            captureBtn.innerHTML = '<i class="bi bi-camera"></i> Capture';
                            previewArea.appendChild(captureBtn);

                            video.srcObject = stream;
                            video.play();

                            captureBtn.onclick = function() {/* capture handler omitted */};
                        })
                        .catch(function(err) {
                            showAlert('Camera access error: ' + err.message, 'danger');
                        });
                }

                // Date handling is now done via form submit

                function downloadReport() {
                    const currentDate = document.getElementById('queueDate').value || new Date().toISOString().slice(0,10);
                    const formattedDate = new Date(currentDate).toLocaleDateString();

                    // lazy-load libraries if needed
                    function loadScript(src) {
                        return new Promise((resolve, reject) => {
                            if (document.querySelector(`script[src="${src}"]`)) return resolve();
                            const s = document.createElement('script');
                            s.src = src;
                            s.onload = resolve;
                            s.onerror = reject;
                            document.head.appendChild(s);
                        });
                    }

                    const ensureLibs = async () => {
                        if (!window.html2canvas) {
                            await loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
                        }
                        if (!window.jspdf && !window.jsPDF) {
                            await loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
                        }
                    };

                    (async function(){
                        try {
                            await ensureLibs();

                            const stats = {
                                total: document.getElementById('totalTickets') ? document.getElementById('totalTickets').textContent : '0',
                                waiting: document.getElementById('waitingTickets') ? document.getElementById('waitingTickets').textContent : '0',
                                serving: document.getElementById('servingTickets') ? document.getElementById('servingTickets').textContent : '0',
                                served: document.getElementById('servedTickets') ? document.getElementById('servedTickets').textContent : '0'
                            };

                            // Build an HTML report matching site theme
                            const tableRows = (currentQueue || []).map(t => `
                                <tr>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${t.ticket_no}</td>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${(t.first_name||'')+' '+(t.last_name||'')}</td>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${t.service_type||''}</td>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${t.status}</td>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${t.estimate_wait_minutes ? t.estimate_wait_minutes + ' min' : ''}</td>
                                    <td style="padding:8px;border:1px solid #e9ecef;">${new Date(t.created_at).toLocaleTimeString()}</td>
                                </tr>
                            `).join('');

                            const html = `
                                <div style="font-family:Arial,Helvetica,sans-serif; color:#212529; padding:20px; width:100%">
                                    <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:4px solid #0d6efd;padding-bottom:12px;margin-bottom:12px;">
                                        <div>
                                            <h2 style="color:#0d6efd; margin:0">RHU Nagcarlan</h2>
                                            <div style="color:#6c757d">Queue Report — ${formattedDate}</div>
                                        </div>
                                        <div style="text-align:right">
                                            <div style="background:#0d6efd;color:#fff;padding:8px 12px;border-radius:6px; display:inline-block">Total: ${stats.total}</div>
                                            <div style="margin-top:6px;color:#6c757d">Generated: ${new Date().toLocaleString()}</div>
                                        </div>
                                    </div>

                                    <div style="display:flex;gap:12px;margin-bottom:12px;">
                                        <div style="flex:1;padding:12px;border-radius:6px;background:#f8f9fa;border:1px solid #e9ecef">
                                            <div style="font-size:12px;color:#6c757d">Waiting</div>
                                            <div style="font-weight:700;color:#ffc107">${stats.waiting}</div>
                                        </div>
                                        <div style="flex:1;padding:12px;border-radius:6px;background:#f8f9fa;border:1px solid #e9ecef">
                                            <div style="font-size:12px;color:#6c757d">Serving</div>
                                            <div style="font-weight:700;color:#0dcaf0">${stats.serving}</div>
                                        </div>
                                        <div style="flex:1;padding:12px;border-radius:6px;background:#f8f9fa;border:1px solid #e9ecef">
                                            <div style="font-size:12px;color:#6c757d">Served</div>
                                            <div style="font-weight:700;color:#198754">${stats.served}</div>
                                        </div>
                                    </div>

                                    <table style="width:100%;border-collapse:collapse;font-size:12px;">
                                        <thead>
                                            <tr>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Ticket #</th>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Patient</th>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Service</th>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Status</th>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Wait</th>
                                                <th style="text-align:left;padding:8px;border-bottom:2px solid #dee2e6;background:#f1f5f9">Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${tableRows || '<tr><td colspan="6" style="padding:8px;border:1px solid #e9ecef;">No tickets</td></tr>'}
                                        </tbody>
                                    </table>
                                    <div style="margin-top:24px;display:flex;justify-content:space-between;gap:20px;">
                                        <div style="width:48%;text-align:center;">
                                            <div style="border-top:1px solid #000;height:2px;margin-top:40px;margin-bottom:6px;"></div>
                                            <div style="font-size:12px;color:#212529">Admin/Staff</div>
                                        </div>
                                        <div style="width:48%;text-align:center;">
                                            <div style="border-top:1px solid #000;height:2px;margin-top:40px;margin-bottom:6px;"></div>
                                            <div style="font-size:12px;color:#212529">Doctor</div>
                                        </div>
                                    </div>
                                    <div style="margin-top:12px;color:#6c757d;font-size:11px">Generated by RHU Nagcarlan — Online Patient Registration & Queuing System</div>
                                </div>
                            `;

                            // create container and render
                            const container = document.createElement('div');
                            container.style.width = '1200px';
                            container.style.padding = '10px';
                            container.style.background = '#fff';
                            container.id = 'pdfExportContainer';
                            container.innerHTML = html;
                            document.body.appendChild(container);

                            // render to canvas
                            const canvas = await window.html2canvas(container, { scale: 2, useCORS: true });

                            // create PDF with multi-page slicing so long content (including signatures) is not cropped
                            const imgData = canvas.toDataURL('image/png');
                            const { jsPDF } = window.jspdf || window.jspdf ? window.jspdf : window;
                            const doc = new (jsPDF || window.jsPDF)('p', 'mm', 'a4');
                            const pageWidth = doc.internal.pageSize.getWidth();
                            const pageHeight = doc.internal.pageSize.getHeight();

                            const margin = 10; // mm
                            const pdfWidth = pageWidth - margin * 2; // printable width in mm

                            // calculate scale: px per mm on the rendered canvas
                            const pxPerMm = canvas.width / pdfWidth; // pixels representing 1 mm in PDF when fitted to width
                            const totalPdfHeightMm = canvas.height / pxPerMm; // total height in mm when fitted to pdfWidth
                            const printableHeight = pageHeight - margin * 2; // mm per page
                            const pages = Math.ceil(totalPdfHeightMm / printableHeight);

                            // slice canvas into page-sized chunks and add to PDF
                            for (let i = 0; i < pages; i++) {
                                const yMm = i * printableHeight;
                                const yPx = Math.floor(yMm * pxPerMm);
                                const sliceHeightPx = Math.min(Math.floor(printableHeight * pxPerMm), canvas.height - yPx);

                                const pageCanvas = document.createElement('canvas');
                                pageCanvas.width = canvas.width;
                                pageCanvas.height = sliceHeightPx;
                                const ctx = pageCanvas.getContext('2d');
                                ctx.fillStyle = '#fff';
                                ctx.fillRect(0,0,pageCanvas.width,pageCanvas.height);
                                ctx.drawImage(canvas, 0, yPx, canvas.width, sliceHeightPx, 0, 0, canvas.width, sliceHeightPx);

                                const pageData = pageCanvas.toDataURL('image/png');
                                const pagePdfHeightMm = sliceHeightPx / pxPerMm;
                                doc.addImage(pageData, 'PNG', margin, margin, pdfWidth, pagePdfHeightMm);

                                if (i < pages - 1) doc.addPage();
                            }

                            // add small footer text on the last page
                            doc.setFontSize(10);
                            const footerText = 'RHU Nagcarlan — Queue Report';
                            doc.text(footerText, margin, pageHeight - 8);

                            doc.save(`queue_report_${currentDate}.pdf`);

                            // cleanup
                            setTimeout(() => { try { document.body.removeChild(container); } catch(e){} }, 500);

                        } catch (err) {
                            console.error('PDF generation failed', err);
                            alert('Failed to generate PDF: ' + err.message);
                        }
                    })();
                }

                document.addEventListener('DOMContentLoaded', function() {
                    const datePicker = document.getElementById('queueDate');
                    if (datePicker) {
                        datePicker.max = new Date().toISOString().split('T')[0];
                    }

                    const queueDateInput = document.getElementById('queueDate');
                    if (queueDateInput) {
                        try { queueDateInput.value = '<?php echo $selectedDate; ?>'; } catch(e) { /* ignore */ }
                    }
                    
                    // Search patient input with real-time search
                    const searchInput = document.getElementById('modalPatientSearch');
                    const searchDropdown = document.getElementById('searchDropdown');
                    
                    if (searchInput) {
                        // Search on input
                        searchInput.addEventListener('input', function() {
                            const query = this.value.trim();
                            if (query.length >= 2) {
                                modalSearchPatient();
                            } else if (query.length === 0) {
                                searchDropdown.style.display = 'none';
                            }
                        });
                        
                        // Search on Enter key
                        searchInput.addEventListener('keypress', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                modalSearchPatient();
                            }
                        });
                    }
                    
                    // Close dropdown when clicking outside
                    document.addEventListener('click', function(e) {
                        if (searchDropdown && searchInput) {
                            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                                searchDropdown.style.display = 'none';
                            }
                        }
                    });

                    const uploadForm = document.getElementById('documentUploadForm');
                    if (uploadForm) {
                        uploadForm.addEventListener('submit', function(event) {
                            if (!uploadForm.checkValidity()) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            uploadForm.classList.add('was-validated');
                        });
                    }

                    const fileInput = document.getElementById('documentFile');
                    if (fileInput) {
                        fileInput.addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            const previewArea = document.getElementById('previewArea');

                            if (file) {
                                if (file.type.startsWith('image/')) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        previewArea.innerHTML = `<img src="${e.target.result}" class="img-fluid mb-2" style="max-height:600px; width:auto; display:block; margin:0 auto;">`;
                                    }
                                    reader.readAsDataURL(file);
                                } else {
                                    previewArea.innerHTML = `
                                        <div class="alert alert-info">
                                            <i class="bi bi-file-earmark me-2"></i>
                                            ${file.name} (${(file.size/1024/1024).toFixed(2)} MB)
                                        </div>
                                    `;
                                }
                            }
                        });
                    }

                    const previewArea = document.getElementById('previewArea');
                    if (previewArea) {
                        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
                            previewArea.addEventListener(evt, function(e){ e.preventDefault(); e.stopPropagation(); }, false);
                        });

                        ['dragenter', 'dragover'].forEach(evt => {
                            previewArea.addEventListener(evt, function(){ previewArea.classList.add('border-primary', 'bg-light'); }, false);
                        });
                        ['dragleave', 'drop'].forEach(evt => {
                            previewArea.addEventListener(evt, function(){ previewArea.classList.remove('border-primary', 'bg-light'); }, false);
                        });

                        previewArea.addEventListener('drop', function(e){
                            const dt = e.dataTransfer;
                            if (!dt || !dt.files || dt.files.length === 0) return;
                            const files = dt.files;
                            try {
                                const docInput = document.getElementById('documentFile');
                                if (docInput) {
                                    const dataTransfer = new DataTransfer();
                                    for (let i=0;i<files.length;i++) dataTransfer.items.add(files[i]);
                                    docInput.files = dataTransfer.files;
                                    const ev = new Event('change');
                                    docInput.dispatchEvent(ev);
                                }
                            } catch (err) {
                                console.error('Error assigning dropped files to input:', err);
                            }
                        }, false);

                        previewArea.style.cursor = 'pointer';
                        previewArea.addEventListener('click', function(){
                            const docInput = document.getElementById('documentFile');
                            if (docInput) docInput.click();
                        });
                    }

                    // Process button (support both older 'processBtn' and 'run-ocr')
                    const processBtn = document.getElementById('processBtn') || document.getElementById('run-ocr');
                    if (processBtn) {
                        processBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            console.log('process clicked');
                            processDocument();
                        });
                    }

                    // Choose file button
                    const chooseBtn = document.getElementById('chooseFileBtn');
                    const docInput = document.getElementById('documentFile');
                    if (chooseBtn && docInput) {
                        chooseBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            docInput.click();
                        });
                    }

                    // Copy / Download / Save buttons
                    const copyBtn = document.getElementById('copy-text');
                    if (copyBtn) copyBtn.addEventListener('click', copyText);
                    const downloadAnchor = document.getElementById('download-text');
                    if (downloadAnchor) downloadAnchor.addEventListener('click', function(e){ e.preventDefault(); downloadText(); });
                    const saveBtn = document.getElementById('save-server');
                    if (saveBtn) saveBtn.addEventListener('click', saveToServer);
                });

                // Real-time wait time tracking
                let waitTimeInterval;

                // Format elapsed time since ticket creation
                function parseCreatedAt(createdAt) {
                    if (!createdAt) return null;
                    if (createdAt instanceof Date) return createdAt;

                    let d = new Date(createdAt);
                    if (!isNaN(d.getTime())) return d;

                    try {
                        const t = createdAt.replace(' ', 'T');
                        d = new Date(t);
                        if (!isNaN(d.getTime())) return d;
                    } catch (e) {}

                    if (/^\d+$/.test(createdAt)) {
                        const n = parseInt(createdAt, 10);
                        if (n < 1e12) return new Date(n * 1000);
                        return new Date(n);
                    }

                    return null;
                }

                function formatWaitTime(createdAt) {
                    const now = new Date();
                    const created = parseCreatedAt(createdAt);
                    if (!created) return 'n/a';
                    let diffInSeconds = Math.floor((now - created) / 1000);

                    // Cap at 45 minutes (2700 seconds)
                    const MAX_WAIT_SECONDS = 45 * 60; // 2700 seconds
                    if (diffInSeconds > MAX_WAIT_SECONDS) {
                        return '45+ mins';
                    }

                    if (diffInSeconds < 60) {
                        return `${diffInSeconds} sec${diffInSeconds !== 1 ? 's' : ''}`;
                    } else if (diffInSeconds < 3600) {
                        const minutes = Math.floor(diffInSeconds / 60);
                        const seconds = diffInSeconds % 60;
                        return `${minutes}m ${seconds}s`;
                    } else {
                        const hours = Math.floor(diffInSeconds / 3600);
                        const minutes = Math.floor((diffInSeconds % 3600) / 60);
                        return `${hours}h ${minutes}m`;
                    }
                }

                // Update wait times for all tickets. Skip cancelled tickets.
                function updateWaitTimes() {
                    document.querySelectorAll('[data-created]').forEach(element => {
                        const createdAt = (element.getAttribute('data-created') || '').trim();
                        const status = (element.getAttribute('data-status') || '').trim();
                        let frozen = (element.getAttribute('data-frozen') || '').trim();
                        
                        if (!createdAt) return;

                        if (status === 'cancelled') {
                            element.innerHTML = `<span class="text-muted">Cancelled</span>`;
                            return;
                        }

                        // If status is called, serving, or served - freeze the wait time
                        if (status === 'called' || status === 'serving' || status === 'served') {
                            // If we don't have a frozen time yet, calculate and store it now
                            if (!frozen) {
                                frozen = formatWaitTime(createdAt);
                                element.setAttribute('data-frozen', frozen);
                            }
                            element.innerHTML = `<span class="text-danger">${frozen}</span>`;
                            return;
                        }

                        // If status is waiting and we have a frozen time, clear it to resume counting
                        if (status === 'waiting' && frozen) {
                            element.removeAttribute('data-frozen');
                        }

                        // For waiting tickets, show live wait time
                        const text = formatWaitTime(createdAt);
                        element.innerHTML = `<span class="text-danger">${text}</span>`;
                    });
                }

                // Start real-time updates
                updateWaitTimes();
                waitTimeInterval = setInterval(updateWaitTimes, 1000);
                
                // Auto-refresh dashboard every 10 seconds for live updates
                setInterval(function() {
                    console.log('Dashboard: Auto-refreshing...');
                    updateDashboard();
                }, 10000);
                
                console.log('Dashboard: Auto-refresh initialized successfully');

                // Clean up when page is unloaded
                window.addEventListener('beforeunload', function() {
                    if (waitTimeInterval) {
                        clearInterval(waitTimeInterval);
                    }
                });
                </script>

<!-- Register Modal: loads the registration view inline so staff can register on the dashboard -->
<!-- All Patients Modal -->
<?php
    // Fetch patients for the modal (server-side rendered table)
    $allPatients = [];
    try {
        $allPatients = $patientModel->getAll();
    } catch (
        Exception $e) {
        $allPatients = [];
    }
?>
<div class="modal fade" id="allPatientsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-people-fill me-2"></i>All Patients Registry
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8f9fa;">
                <div class="mb-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search text-primary"></i>
                                </span>
                                <input id="allPatientsSearch" class="form-control form-control-lg" placeholder="Search by name, phone, email..." style="border-left: none;">
                                <button id="clearAllPatientsSearch" class="btn btn-lg" style="background: #ef4444; color: white; font-weight: 600;">
                                    <i class="bi bi-x-circle-fill me-2"></i>Clear
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="filterByColumn" class="form-label fw-600 text-primary">Filter by:</label>
                            <select id="filterByColumn" class="form-select form-select-lg" style="border-radius: 8px; border: 2px solid #3b82f6;">
                                <option value="">-- No Filter --</option>
                                <option value="name">Name</option>
                                <option value="gender">Gender</option>
                                <option value="birthdate">Birthdate</option>
                                <option value="phone">Phone</option>
                                <option value="email">Email</option>
                                <option value="address">Address</option>
                                <option value="municipality">Municipality</option>
                                <option value="barangay">Barangay</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row g-3" id="filterValuesContainer" style="display: none; margin-bottom: 1rem;">
                    <div class="col-12">
                        <label for="filterValues" class="form-label fw-600 text-primary">Select Values (hold Ctrl/Cmd for multiple):</label>
                        <select id="filterValues" class="form-select form-select-lg" style="border-radius: 8px; border: 2px solid #10b981;" multiple size="5">
                            <option value="">-- Select --</option>
                        </select>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Selected: <strong id="selectedFiltersCount">0</strong>
                        </small>
                    </div>
                </div>
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="allPatientsTable" style="font-size: 0.9rem;">
                            <thead style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white;">
                                <tr>
                                    <th class="py-3">Patient ID</th>
                                    <th class="py-3">Name</th>
                                    <th class="py-3">Gender</th>
                                    <th class="py-3">Birthdate</th>
                                    <th class="py-3">Phone</th>
                                    <th class="py-3">Email</th>
                                    <th class="py-3">Address</th>
                                    <th class="py-3">Municipality</th>
                                    <th class="py-3">Barangay</th>
                                    <th class="py-3">Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($allPatients)): foreach ($allPatients as $p): ?>
                                    <tr style="transition: all 0.2s; cursor: pointer;" class="patient-row clickable-row" data-patient-id="<?php echo htmlspecialchars($p['id'] ?? ''); ?>" onclick="viewPatientDetails(this)">
                                        <td class="py-3"><span class="badge" style="background: #3b82f6; color: white; font-size: 0.75rem; cursor: pointer;"><?php echo htmlspecialchars($p['patient_id'] ?? ''); ?></span></td>
                                        <td class="py-3 fw-semibold"><?php echo htmlspecialchars(trim(($p['first_name'] ?? '') . ' ' . ($p['middle_name'] ?? '') . ' ' . ($p['last_name'] ?? ''))); ?></td>
                                        <td class="py-3">
                                            <?php if (($p['gender'] ?? '') === 'male'): ?>
                                                <span class="badge" style="background: #06b6d4; color: white;"><i class="bi bi-gender-male me-1"></i>Male</span>
                                            <?php else: ?>
                                                <span class="badge" style="background: #ec4899; color: white;"><i class="bi bi-gender-female me-1"></i>Female</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3"><?php echo !empty($p['birthdate']) ? date('M d, Y', strtotime($p['birthdate'])) : ''; ?></td>
                                        <td class="py-3"><i class="bi bi-telephone-fill text-primary me-1"></i><?php echo htmlspecialchars($p['phone'] ?? ''); ?></td>
                                        <td class="py-3"><i class="bi bi-envelope-fill text-primary me-1"></i><?php echo htmlspecialchars($p['email'] ?? ''); ?></td>
                                        <td class="py-3"><?php echo htmlspecialchars($p['address'] ?? ''); ?></td>
                                        <td class="py-3"><?php echo htmlspecialchars($p['municipality'] ?? ''); ?></td>
                                        <td class="py-3"><?php echo htmlspecialchars($p['barangay'] ?? ''); ?></td>
                                        <td class="py-3"><small class="text-muted"><?php echo !empty($p['created_at']) ? date('M d, Y', strtotime($p['created_at'])) : ''; ?></small></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="10" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox display-4 d-block mb-3 opacity-25"></i>
                                        No patients found.
                                    </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4" style="background: #f8f9fa;">
                <button type="button" class="btn btn-lg" style="background: #64748b; color: white; font-weight: 600;" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Advanced filtering for All Patients modal with multi-select dynamic dropdowns
document.addEventListener('DOMContentLoaded', function(){
    const searchInput = document.getElementById('allPatientsSearch');
    const filterByColumn = document.getElementById('filterByColumn');
    const filterValues = document.getElementById('filterValues');
    const filterValuesContainer = document.getElementById('filterValuesContainer');
    const selectedFiltersCount = document.getElementById('selectedFiltersCount');
    const table = document.getElementById('allPatientsTable');
    const clearBtn = document.getElementById('clearAllPatientsSearch');
    
    if (!searchInput || !table) return;

    // Store all patients data
    const allRows = Array.from(table.tBodies[0].rows);
    
    // Extract unique values from a specific column
    function getUniqueValues(columnIndex) {
        const values = new Set();
        allRows.forEach(row => {
            const cell = row.cells[columnIndex];
            if (!cell) return;
            
            let cellText = '';
            // For gender column (2), extract just Male or Female from badge
            if (columnIndex === 2) {
                const badge = cell.querySelector('.badge');
                if (badge) {
                    cellText = badge.textContent.trim();
                    if (cellText.includes('Male')) cellText = 'Male';
                    else if (cellText.includes('Female')) cellText = 'Female';
                }
            } else {
                // For other columns, just get text content
                cellText = cell.textContent.trim();
            }
            
            if (cellText) values.add(cellText);
        });
        return Array.from(values).sort();
    }

    // Column mapping with proper indices
    const columnMap = {
        'name': 1,
        'gender': 2,
        'birthdate': 3,
        'phone': 4,
        'email': 5,
        'address': 6,
        'municipality': 7,
        'barangay': 8
    };

    // Handle filter column selection
    filterByColumn?.addEventListener('change', function() {
        filterValues.value = '';
        selectedFiltersCount.textContent = '0';
        
        if (this.value === '') {
            filterValuesContainer.style.display = 'none';
            filterTable();
        } else {
            filterValuesContainer.style.display = 'block';
            const colIndex = columnMap[this.value];
            const uniqueValues = getUniqueValues(colIndex);
            
            filterValues.innerHTML = '';
            uniqueValues.forEach(value => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                filterValues.appendChild(option);
            });
        }
    });

    // Handle filter value selection (multi-select)
    filterValues?.addEventListener('change', function() {
        const selectedOptions = Array.from(filterValues.selectedOptions).length;
        selectedFiltersCount.textContent = selectedOptions;
        filterTable();
    });

    // Search functionality
    function filterTable() {
        const searchQuery = searchInput.value.toLowerCase().trim();
        const selectedColumn = filterByColumn?.value || '';
        const selectedValues = Array.from(filterValues?.selectedOptions || []).map(opt => opt.value);

        allRows.forEach(row => {
            let shouldDisplay = true;

            // Apply column filter (dropdown multi-select)
            if (selectedColumn && selectedValues.length > 0) {
                const colIndex = columnMap[selectedColumn];
                const cell = row.cells[colIndex];
                
                if (colIndex === 2) {
                    // Gender column - check badge text
                    const badge = cell?.querySelector('.badge');
                    const cellText = badge ? badge.textContent.trim() : '';
                    let cellGender = '';
                    if (cellText.includes('Male')) cellGender = 'Male';
                    else if (cellText.includes('Female')) cellGender = 'Female';
                    shouldDisplay = selectedValues.includes(cellGender);
                } else {
                    // Other columns - check if any value matches
                    const cellText = cell?.textContent.trim() || '';
                    shouldDisplay = selectedValues.some(val => cellText.toLowerCase().includes(val.toLowerCase()));
                }
            }

            // Apply search filter
            if (shouldDisplay && searchQuery) {
                const rowText = row.textContent.toLowerCase();
                shouldDisplay = rowText.includes(searchQuery);
            }

            row.style.display = shouldDisplay ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    clearBtn?.addEventListener('click', function() {
        searchInput.value = '';
        filterByColumn.value = '';
        filterValues.value = '';
        selectedFiltersCount.textContent = '0';
        filterValuesContainer.style.display = 'none';
        filterTable();
        searchInput.focus();
    });
});
</script>

<!-- Patient Details Modal -->
<div class="modal fade" id="patientDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-person-card me-2"></i>Patient Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8f9fa;">
                <div id="patientDetailsContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4" style="background: #f8f9fa;">
                <button type="button" class="btn btn-lg" style="background: #64748b; color: white; font-weight: 600;" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .patient-row:hover {
        background-color: #eff6ff !important;
        cursor: pointer;
    }
    
    .patient-details-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border-left: 4px solid #3b82f6;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .patient-details-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #3b82f6;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }
    
    .patient-details-value {
        font-size: 1rem;
        color: #1f2937;
        font-weight: 500;
    }
    
    .patient-header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }
    
    .patient-name-header {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .patient-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }
</style>

<script>
// View patient details
function viewPatientDetails(rowElement) {
    const patientId = rowElement.getAttribute('data-patient-id');
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('patientDetailsModal'));
    const contentDiv = document.getElementById('patientDetailsContent');
    
    // Show loading spinner
    contentDiv.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    modal.show();
    
    // Fetch patient details from the table row
    const cells = rowElement.querySelectorAll('td');
    const patientInfo = {
        patient_id: cells[0].textContent.trim(),
        name: cells[1].textContent.trim(),
        gender: cells[2].textContent.trim(),
        birthdate: cells[3].textContent.trim(),
        phone: cells[4].textContent.trim(),
        email: cells[5].textContent.trim(),
        address: cells[6].textContent.trim(),
        municipality: cells[7].textContent.trim(),
        barangay: cells[8].textContent.trim(),
        registered: cells[9].textContent.trim()
    };
    
    // Display patient details
    setTimeout(() => {
        contentDiv.innerHTML = `
            <div class="patient-header">
                <div class="patient-name-header">${patientInfo.name}</div>
                <div style="opacity: 0.9; font-size: 0.95rem;">ID: <strong>${patientInfo.patient_id}</strong></div>
            </div>
            
            <div class="patient-info-grid">
                <div class="patient-details-card">
                    <div class="patient-details-label">Gender</div>
                    <div class="patient-details-value">${patientInfo.gender}</div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Birthdate</div>
                    <div class="patient-details-value">${patientInfo.birthdate || 'N/A'}</div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Phone</div>
                    <div class="patient-details-value">
                        <a href="tel:${patientInfo.phone}" style="color: #3b82f6; text-decoration: none;">
                            <i class="bi bi-telephone-fill me-2"></i>${patientInfo.phone || 'N/A'}
                        </a>
                    </div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Email</div>
                    <div class="patient-details-value">
                        <a href="mailto:${patientInfo.email}" style="color: #3b82f6; text-decoration: none;">
                            <i class="bi bi-envelope-fill me-2"></i>${patientInfo.email || 'N/A'}
                        </a>
                    </div>
                </div>
                
                <div class="patient-details-card" style="grid-column: 1 / -1;">
                    <div class="patient-details-label">Address</div>
                    <div class="patient-details-value">${patientInfo.address || 'N/A'}</div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Municipality</div>
                    <div class="patient-details-value">${patientInfo.municipality || 'N/A'}</div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Barangay</div>
                    <div class="patient-details-value">${patientInfo.barangay || 'N/A'}</div>
                </div>
                
                <div class="patient-details-card">
                    <div class="patient-details-label">Registered</div>
                    <div class="patient-details-value">${patientInfo.registered || 'N/A'}</div>
                </div>
            </div>
        `;
    }, 300);
}
</script>


<!-- Bulk Action Modal -->
<div class="modal fade" id="bulkActionModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-checkbox2-checked me-2"></i><span id="bulkActionTitle">Select Tickets</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="selectAllTickets()">
                        <i class="bi bi-check-all me-1"></i>Select All
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="deselectAllTickets()">
                        <i class="bi bi-x-circle me-1"></i>Deselect All
                    </button>
                    <span class="ms-auto align-self-center text-muted">
                        <strong id="selectedCount">0</strong> selected
                    </span>
                </div>
                <div id="ticketChecklistContainer" style="max-height: 450px; overflow-y: auto;">
                    <!-- Ticket checkboxes will be populated here -->
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-lg btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-lg" id="bulkActionConfirmBtn" style="background: #10b981; color: white; font-weight: 600;">
                    <i class="bi bi-check-circle me-2"></i><span id="bulkActionButtonText">Execute</span>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden;">
            <div class="modal-header modal-header-modern">
                <h5 class="modal-title">
                    <i class="bi bi-ticket-perforated-fill me-2"></i>Generate Queue Ticket
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <?php
                // Include the queue ticket registration form view directly so its markup and scripts are available inside the modal
                $queueTicketView = __DIR__ . '/queue-ticket.php';
                if (file_exists($queueTicketView)) {
                    include $queueTicketView;
                } else {
                    echo '<div class="alert alert-danger">Queue ticket form not found.</div>';
                }
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

