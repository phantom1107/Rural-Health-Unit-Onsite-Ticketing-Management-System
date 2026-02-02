<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-person-circle me-2"></i>
                My Dashboard
            </h2>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRegistrationModal">
                    <i class="bi bi-plus-circle me-2"></i>New Registration
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Patient Info Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person me-2"></i>
                    Patient Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> <span id="patientName">-</span></p>
                        <p><strong>Patient ID:</strong> <span id="patientId">-</span></p>
                        <p><strong>Phone:</strong> <span id="patientPhone">-</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <span id="patientEmail">-</span></p>
                        <p><strong>Address:</strong> <span id="patientAddress">-</span></p>
                        <p><strong>Barangay:</strong> <span id="patientBarangay">-</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Tickets -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-ticket me-2"></i>
                    My Current Tickets
                </h5>
            </div>
            <div class="card-body">
                <div id="currentTickets">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visit History -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Visit History
                </h5>
            </div>
            <div class="card-body">
                <div id="visitHistory">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Registration Modal -->
<div class="modal fade" id="newRegistrationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Registration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="newRegistrationForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="service_type" class="form-label">Service Type *</label>
                                <select class="form-select" id="service_type" name="service_type" required>
                                    <option value="">Select Service</option>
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
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitNewRegistration()">Register</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentPatient = null;

function loadPatientData() {
    // This would normally fetch from API, but for demo we\'ll use mock data
    currentPatient = {
        name: \'Juan Santos\',
        patient_id: \'NAG-2024-001\',
        phone: \'+639171234001\',
        email: \'juan.santos@email.com\',
        address: \'123 Main Street\',
        barangay: \'Poblacion\'
    };
    
    document.getElementById(\'patientName\').textContent = currentPatient.name;
    document.getElementById(\'patientId\').textContent = currentPatient.patient_id;
    document.getElementById(\'patientPhone\').textContent = currentPatient.phone;
    document.getElementById(\'patientEmail\').textContent = currentPatient.email;
    document.getElementById(\'patientAddress\').textContent = currentPatient.address;
    document.getElementById(\'patientBarangay\').textContent = currentPatient.barangay;
}

function loadCurrentTickets() {
    // Mock data for demonstration
    const tickets = [
        {
            id: 1,
            ticket_no: \'NAG-20241201-001\',
            service_type: \'consultation\',
            status: \'waiting\',
            estimate_wait_minutes: 15,
            created_at: \'2024-12-01 08:30:00\'
        }
    ];
    
    const container = document.getElementById(\'currentTickets\');
    
    if (tickets.length === 0) {
        container.innerHTML = \'<p class="text-muted text-center">No active tickets</p>\';
        return;
    }
    
    container.innerHTML = tickets.map(ticket => `
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h6 class="mb-1">${ticket.ticket_no}</h6>
                        <small class="text-muted">${ticket.service_type}</small>
                    </div>
                    <div class="col-md-3">
                        <span class="badge ${getStatusClass(ticket.status)}">${ticket.status}</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Wait Time:</small><br>
                        <strong>${ticket.estimate_wait_minutes} minutes</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Registered:</small><br>
                        <strong>${new Date(ticket.created_at).toLocaleTimeString()}</strong>
                    </div>
                </div>
            </div>
        </div>
    `).join(\'\');
}

function loadVisitHistory() {
    // Mock data for demonstration
    const visits = [
        {
            id: 1,
            ticket_no: \'NAG-20241130-005\',
            provider_name: \'Dr. Maria Santos\',
            diagnosis: \'Common cold\',
            created_at: \'2024-11-30 14:30:00\'
        },
        {
            id: 2,
            ticket_no: \'NAG-20241129-003\',
            provider_name: \'Nurse Juan Dela Cruz\',
            diagnosis: \'Blood pressure check\',
            created_at: \'2024-11-29 10:15:00\'
        }
    ];
    
    const container = document.getElementById(\'visitHistory\');
    
    if (visits.length === 0) {
        container.innerHTML = \'<p class="text-muted text-center">No visit history</p>\';
        return;
    }
    
    container.innerHTML = visits.map(visit => `
        <div class="card mb-2">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h6 class="mb-1">${visit.ticket_no}</h6>
                        <small class="text-muted">${new Date(visit.created_at).toLocaleDateString()}</small>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Provider:</small><br>
                        <strong>${visit.provider_name}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Diagnosis:</small><br>
                        <strong>${visit.diagnosis}</strong>
                    </div>
                </div>
            </div>
        </div>
    `).join(\'\');
}

function getStatusClass(status) {
    switch(status) {
        case \'waiting\': return \'bg-warning\';
        case \'called\': return \'bg-info\';
        case \'serving\': return \'bg-success\';
        case \'served\': return \'bg-secondary\';
        case \'cancelled\': return \'bg-danger\';
        default: return \'bg-light text-dark\';
    }
}

function submitNewRegistration() {
    const form = document.getElementById(\'newRegistrationForm\');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Add patient ID to the data
    data.patient_id = currentPatient.patient_id;
    
    fetch(\'/RHU%20SYSTEM/public/api/queue.php?action=register\', {
        method: \'POST\',
        headers: { \'Content-Type\': \'application/json\' },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(\'Registration successful! Ticket: \' + data.ticket.ticket_no, \'success\');
            bootstrap.Modal.getInstance(document.getElementById(\'newRegistrationModal\')).hide();
            loadCurrentTickets();
        } else {
            showAlert(\'Registration failed: \' + data.message, \'danger\');
        }
    })
    .catch(error => {
        showAlert(\'An error occurred: \' + error.message, \'danger\');
    });
}

function showAlert(message, type) {
    const alertDiv = document.createElement(\'div\');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector(\'.container-fluid\').insertBefore(alertDiv, document.querySelector(\'.row\'));
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Initialize dashboard
document.addEventListener(\'DOMContentLoaded\', function() {
    loadPatientData();
    loadCurrentTickets();
    loadVisitHistory();
    
    // Auto-refresh current tickets every 30 seconds
    setInterval(loadCurrentTickets, 30000);
});
</script>

