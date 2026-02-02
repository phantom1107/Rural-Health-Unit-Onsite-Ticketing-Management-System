<?php

// Try to load Composer autoloader, fallback to simple autoloader
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../../app/autoload.php';
}

use App\Auth;
use App\Models\Ticket;
use App\Models\Patient;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$auth = null;
// Start session for API endpoints so Auth can read session data
if (class_exists('\App\Security')) {
    \App\Security::startSecureSession();
}
$auth = new Auth();
$ticketModel = new Ticket();
$patientModel = new Patient();

// Helper to require roles for API endpoints (returns JSON error instead of redirect)
function requireApiRoles($auth, array $roles)
{
    if (!$auth->check()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    if (!$auth->hasAnyRole($roles)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'register':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validate required fields
            $required = ['first_name', 'last_name', 'birthdate', 'gender', 'phone'];
            foreach ($required as $field) {
                if (empty($input[$field])) {
                    throw new Exception("Field $field is required", 400);
                }
            }
            
            // Check if patient already exists by phone
            $existingPatient = $patientModel->findByPhone($input['phone']);

            // Default: create a new patient record
            $shouldCreateNew = true;

            if ($existingPatient) {
                // If the existing record's name matches the incoming name (case-insensitive), reuse it.
                $existingFirst = strtolower(trim($existingPatient['first_name'] ?? ''));
                $existingLast = strtolower(trim($existingPatient['last_name'] ?? ''));
                $incomingFirst = strtolower(trim($input['first_name']));
                $incomingLast = strtolower(trim($input['last_name']));

                if ($existingFirst === $incomingFirst && $existingLast === $incomingLast) {
                    $shouldCreateNew = false;
                    $patientId = $existingPatient['id'];
                }
            }

            if ($shouldCreateNew) {
                // Create new patient
                $patientId = $patientModel->create([
                    'first_name' => $input['first_name'],
                    'last_name' => $input['last_name'],
                    'middle_name' => $input['middle_name'] ?? null,
                    'birthdate' => $input['birthdate'],
                    'gender' => $input['gender'],
                    'phone' => $input['phone'],
                    'email' => $input['email'] ?? null,
                    'address' => $input['address'] ?? null,
                    'barangay' => $input['barangay'] ?? null,
                    'patient_id' => $patientModel->generatePatientId()
                ]);
            }
            
            // Generate ticket
            $ticketNo = $ticketModel->generateTicketNo();
            $waitTime = $ticketModel->calculateWaitTime($patientId);
            
            $ticketId = $ticketModel->create([
                'ticket_no' => $ticketNo,
                'patient_id' => $patientId,
                'service_type' => $input['service_type'] ?? 'general',
                'priority' => $input['priority'] ?? 1,
                'estimate_wait_minutes' => $waitTime
            ]);
            
            // Fetch the patient record to include readable details in the response
            $patient = $patientModel->findById($patientId);

            echo json_encode([
                'success' => true,
                'message' => 'Registration successful',
                'ticket' => [
                    'id' => $ticketId,
                    'ticket_no' => $ticketNo,
                    'estimated_wait' => $waitTime,
                    'patient_id' => $patientId
                ],
                'patient' => [
                    'id' => $patient['id'] ?? $patientId,
                    'first_name' => $patient['first_name'] ?? ($input['first_name'] ?? ''),
                    'last_name' => $patient['last_name'] ?? ($input['last_name'] ?? ''),
                    'patient_number' => $patient['patient_id'] ?? null
                ]
            ]);
            break;
            
        case 'today':
            if ($method !== 'GET') {
                throw new Exception('Method not allowed', 405);
            }
            
            // Optional date parameter: YYYY-MM-DD
            $date = $_GET['date'] ?? null;
            
            // Validate date format if provided
            if ($date) {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) {
                    throw new Exception('Invalid date format. Use YYYY-MM-DD', 400);
                }
                $queue = $ticketModel->getQueueByDate($date);
                $stats = $ticketModel->getQueueStatsByDate($date);
            } else {
                $queue = $ticketModel->getTodayQueue();
                $stats = $ticketModel->getQueueStats();
            }
            
            echo json_encode([
                'success' => true,
                'queue' => $queue,
                'stats' => $stats
            ]);
            break;
            
        case 'call':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            requireApiRoles($auth, ['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);
            
            // ===== AGGRESSIVE DEBUGGING =====
            $rawInput = file_get_contents('php://input');
            $debug = [];
            $debug['raw_input'] = $rawInput;
            $debug['raw_length'] = strlen($rawInput);
            
            $input = json_decode($rawInput, true);
            $debug['decoded'] = $input;
            $debug['json_error'] = json_last_error_msg();
            // ===== END DEBUG =====
            
            $ticketId = $input['ticket_id'] ?? null;
            $ticketNo = $input['ticket_no'] ?? null;
            
            $debug['ticket_id'] = $ticketId;
            $debug['ticket_no'] = $ticketNo;
            
            // Try to get ticket ID from ticket_no if ticket_id not provided
            if (!$ticketId && $ticketNo) {
                $ticket = $ticketModel->findByTicketNo($ticketNo);
                if ($ticket) {
                    $ticketId = $ticket['id'];
                }
            }
            
            if (!$ticketId) {
                // Return debug info with the error
                echo json_encode([
                    'success' => false,
                    'message' => 'Ticket ID or Ticket Number is required',
                    'debug' => $debug
                ]);
                exit;
            }
            // update status to called, set called_at and record actual wait time
            $ticketModel->updateStatus($ticketId, 'called', $auth->getId());

            // return updated ticket for immediate UI use
            $ticket = $ticketModel->findById($ticketId);

            echo json_encode([
                'success' => true,
                'message' => 'Ticket called successfully',
                'ticket' => $ticket,
                'debug' => $debug
            ]);
            break;
            
        case 'serve':
            // Start serving: move ticket from 'called' to 'serving'
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }

            requireApiRoles($auth, ['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);

            $input = json_decode(file_get_contents('php://input'), true);
            $ticketId = $input['ticket_id'] ?? null;

            if (!$ticketId) {
                throw new Exception('Ticket ID is required', 400);
            }

            $ticketModel->updateStatus($ticketId, 'serving', $auth->getId());
            $ticket = $ticketModel->findById($ticketId);

            echo json_encode([
                'success' => true,
                'message' => 'Ticket marked as serving',
                'ticket' => $ticket
            ]);
            break;

        case 'finish':
            // Finish serving: move ticket to 'served' and set served_at
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }

            requireApiRoles($auth, ['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);

            $input = json_decode(file_get_contents('php://input'), true);
            $ticketId = $input['ticket_id'] ?? null;

            if (!$ticketId) {
                throw new Exception('Ticket ID is required', 400);
            }

            $ticketModel->updateStatus($ticketId, 'served', $auth->getId());
            $ticket = $ticketModel->findById($ticketId);

            echo json_encode([
                'success' => true,
                'message' => 'Ticket marked as served',
                'ticket' => $ticket
            ]);
            break;
            
        case 'requeue':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            requireApiRoles($auth, ['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);
            
            $input = json_decode(file_get_contents('php://input'), true);
            $ticketId = $input['ticket_id'] ?? null;
            
            if (!$ticketId) {
                throw new Exception('Ticket ID is required', 400);
            }
            
            $ticketModel->updateStatus($ticketId, 'waiting');
            
            echo json_encode([
                'success' => true,
                'message' => 'Ticket requeued successfully'
            ]);
            break;
            
        case 'cancel':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }

            // Only staff may cancel tickets
            $auth->requireAnyRole(['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);

            $input = json_decode(file_get_contents('php://input'), true);
            $ticketId = $input['ticket_id'] ?? null;

            if (!$ticketId) {
                throw new Exception('Ticket ID is required', 400);
            }

            $ticketModel->updateStatus($ticketId, 'cancelled', $auth->getId());

            echo json_encode([
                'success' => true,
                'message' => 'Ticket cancelled successfully'
            ]);
            break;
            
        case 'bulk':
            // Bulk action for multiple tickets
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            requireApiRoles($auth, ['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);
            
            $input = json_decode(file_get_contents('php://input'), true);
            $action = $input['action'] ?? null;
            $ticketIds = $input['ticket_ids'] ?? [];
            
            if (!$action || empty($ticketIds) || !is_array($ticketIds)) {
                throw new Exception('Action and ticket_ids array are required', 400);
            }
            
            if (!in_array($action, ['served', 'requeue', 'cancel'])) {
                throw new Exception('Invalid bulk action', 400);
            }
            
            // Process each ticket
            $successCount = 0;
            $failureCount = 0;
            $updatedTickets = [];
            
            foreach ($ticketIds as $ticketId) {
                try {
                    $ticketId = intval($ticketId);
                    
                    if ($action === 'served') {
                        $ticketModel->updateStatus($ticketId, 'served', $auth->getId());
                    } elseif ($action === 'requeue') {
                        $ticketModel->updateStatus($ticketId, 'waiting');
                    } elseif ($action === 'cancel') {
                        $ticketModel->updateStatus($ticketId, 'cancelled', $auth->getId());
                    }
                    
                    $updatedTicket = $ticketModel->findById($ticketId);
                    if ($updatedTicket) {
                        $updatedTickets[] = $updatedTicket;
                    }
                    
                    $successCount++;
                } catch (Exception $e) {
                    $failureCount++;
                    error_log('Error processing ticket ' . $ticketId . ' in bulk action: ' . $e->getMessage());
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => "Successfully processed $successCount ticket(s)" . ($failureCount > 0 ? ", $failureCount failed" : ""),
                'processed' => $successCount,
                'failed' => $failureCount,
                'tickets' => $updatedTickets
            ]);
            break;
            
        case 'search':
            if ($method !== 'GET') {
                throw new Exception('Method not allowed', 405);
            }
            
            $query = $_GET['q'] ?? '';
            if (empty($query)) {
                throw new Exception('Search query is required', 400);
            }
            
            $results = $ticketModel->search($query);
            
            echo json_encode([
                'success' => true,
                'results' => $results
            ]);
            break;
            
        default:
            throw new Exception('Invalid action', 400);
    }
    
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
