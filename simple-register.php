<?php
/**
 * Simple registration handler - bypasses API issues
 */

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

// Start session
App\Security::startSecureSession();

$success = false;
$error = '';
$ticketInfo = null;

// Handle registration
if ($_POST) {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $service_type = $_POST['service_type'] ?? 'general';
    $priority = $_POST['priority'] ?? 1;
    
    try {
        // Create patient
        $patientModel = new App\Models\Patient();
        $patientId = $patientModel->create([
            'first_name' => $first_name,
            'last_name' => $last_name,
            'middle_name' => $middle_name,
            'birthdate' => $birthdate,
            'gender' => $gender,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'barangay' => $barangay,
            'patient_id' => $patientModel->generatePatientId()
        ]);
        
        // Create ticket
        $ticketModel = new App\Models\Ticket();
        $ticketNo = $ticketModel->generateTicketNo();
        $waitTime = $ticketModel->calculateWaitTime($patientId);
        
        $ticketId = $ticketModel->create([
            'ticket_no' => $ticketNo,
            'patient_id' => $patientId,
            'service_type' => $service_type,
            'priority' => $priority,
            'estimate_wait_minutes' => $waitTime
        ]);
        
        $success = true;
        $ticketInfo = [
            'ticket_no' => $ticketNo,
            'estimated_wait' => $waitTime,
            'patient_id' => $patientId,
            'service_type' => $service_type
        ];
        
    } catch (Exception $e) {
        $error = 'Registration failed: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Registration - RHU Nagcarlan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-person-plus me-2"></i>
                            Simple Patient Registration
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($success && $ticketInfo): ?>
                            <!-- Success Display -->
                            <div class="text-center">
                                <div class="alert alert-success mb-4">
                                    <h4><i class="bi bi-check-circle me-2"></i>Registration Successful!</h4>
                                    <p class="mb-0">Your queue ticket has been generated successfully.</p>
                                </div>
                                
                                <div class="card border-primary mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="bi bi-ticket me-2"></i>Your Queue Ticket</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="display-4 text-primary fw-bold mb-3"><?= htmlspecialchars($ticketInfo['ticket_no']) ?></div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <i class="bi bi-clock text-warning display-6 mb-2"></i>
                                                        <h6>Estimated Wait</h6>
                                                        <h4 class="text-warning"><?= $ticketInfo['estimated_wait'] ?> min</h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <i class="bi bi-person text-info display-6 mb-2"></i>
                                                        <h6>Patient ID</h6>
                                                        <h5 class="text-info"><?= htmlspecialchars($ticketInfo['patient_id']) ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <i class="bi bi-list-ul text-success display-6 mb-2"></i>
                                                        <h6>Service</h6>
                                                        <h6 class="text-success"><?= ucfirst($ticketInfo['service_type']) ?></h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-info-circle me-2"></i>Important Instructions:</h6>
                                    <ul class="text-start">
                                        <li>Please arrive at the clinic <strong>15 minutes before</strong> your estimated time</li>
                                        <li>Bring a valid ID for verification</li>
                                        <li>Your ticket number is: <strong><?= htmlspecialchars($ticketInfo['ticket_no']) ?></strong></li>
                                        <li>You can check your queue status anytime using the links below</li>
                                    </ul>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <a href="/RHU%20SYSTEM/queue-status.php" class="btn btn-primary btn-lg">
                                        <i class="bi bi-list-ul me-2"></i>Check Queue Status
                                    </a>
                                    <a href="/RHU%20SYSTEM/" class="btn btn-outline-primary btn-lg">
                                        <i class="bi bi-house me-2"></i>Back to Home
                                    </a>
                                </div>
                                
                                <div class="mt-4">
                                    <small class="text-muted">
                                        <i class="bi bi-phone me-1"></i>
                                        For inquiries, call (049) 123-4567
                                    </small>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Registration Form -->
                            <?php if ($error): ?>
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-primary mb-3">
                                            <i class="bi bi-person me-2"></i>Personal Information
                                        </h6>
                                        
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">First Name *</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="last_name" class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="middle_name" class="form-label">Middle Name</label>
                                            <input type="text" class="form-control" id="middle_name" name="middle_name">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="birthdate" class="form-label">Birth Date *</label>
                                            <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="gender" class="form-label">Gender *</label>
                                            <select class="form-select" id="gender" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <h6 class="text-primary mb-3">
                                            <i class="bi bi-telephone me-2"></i>Contact Information
                                        </h6>
                                        
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number *</label>
                                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="+639171234567" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="email" name="email">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="barangay" class="form-label">Barangay</label>
                                            <select class="form-select" id="barangay" name="barangay">
                                                <option value="">Select Barangay</option>
                                                <option value="Poblacion">Poblacion</option>
                                                <option value="San Francisco">San Francisco</option>
                                                <option value="San Isidro">San Isidro</option>
                                                <option value="San Roque">San Roque</option>
                                                <option value="San Antonio">San Antonio</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="text-primary mb-3">
                                            <i class="bi bi-clipboard-check me-2"></i>Service Information
                                        </h6>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="service_type" class="form-label">Service Type</label>
                                                    <select class="form-select" id="service_type" name="service_type">
                                                        <option value="general">General Consultation</option>
                                                        <option value="prenatal">Prenatal Care</option>
                                                        <option value="vaccination">Vaccination</option>
                                                        <option value="dental">Dental</option>
                                                        <option value="emergency">Emergency</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="priority" class="form-label">Priority Level</label>
                                                    <select class="form-select" id="priority" name="priority">
                                                        <option value="1">Normal</option>
                                                        <option value="2">Senior Citizen</option>
                                                        <option value="3">PWD</option>
                                                        <option value="4">Emergency</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Register & Get Queue Ticket
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
