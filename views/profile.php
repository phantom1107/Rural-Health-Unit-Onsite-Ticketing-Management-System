<?php
require_once __DIR__ . '/../app/autoload.php';
use App\Auth;
use App\Models\User;
use App\Models\Patient;

$auth = new Auth();
$auth->requireAuth();

$currentUser = $auth->user();
$userModel = new User();
$patientModel = new Patient();

// Fetch full user details
$userDetails = $userModel->findById($currentUser['id']);

// For patients, try to find associated patient record
$patientInfo = null;
if ($auth->isPatient()) {
    $patientInfo = $patientModel->findByEmail($userDetails['email']);
}

// Get patient visit history if patient
$visitHistory = [];
if ($patientInfo) {
    $visitHistory = $patientModel->getRecentVisits($patientInfo['id'], 5);
}
?>

<div class="container-fluid py-5">
    <div class="row">
        <div class="col-lg-3">
            <!-- Profile Card -->
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        <div class="avatar-circle" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 48px; color: white;">
                                <i class="bi bi-person"></i>
                            </span>
                        </div>
                    </div>
                    
                    <h4 class="card-title"><?php echo htmlspecialchars($userDetails['name']); ?></h4>
                    
                    <p class="text-muted mb-3">
                        <span class="badge bg-<?php 
                            $roleColors = [
                                'superadmin' => 'danger',
                                'admin' => 'danger',
                                'clerk' => 'info',
                                'nurse' => 'primary',
                                'doctor' => 'success',
                                'patient' => 'secondary'
                            ];
                            echo $roleColors[$currentUser['role']] ?? 'light';
                        ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $currentUser['role'])); ?>
                        </span>
                    </p>

                    <hr>

                    <div class="text-start small">
                        <p class="mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            <strong>Email:</strong><br>
                            <span class="text-muted"><?php echo htmlspecialchars($userDetails['email']); ?></span>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-telephone me-2"></i>
                            <strong>Phone:</strong><br>
                            <span class="text-muted"><?php echo $userDetails['phone'] ?? 'Not provided'; ?></span>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-calendar me-2"></i>
                            <strong>Member Since:</strong><br>
                            <span class="text-muted"><?php echo date('F j, Y', strtotime($userDetails['created_at'])); ?></span>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-clock-history me-2"></i>
                            <strong>Last Login:</strong><br>
                            <span class="text-muted">
                                <?php 
                                if ($userDetails['last_login']) {
                                    echo date('F j, Y g:i A', strtotime($userDetails['last_login']));
                                } else {
                                    echo 'Never';
                                }
                                ?>
                            </span>
                        </p>
                    </div>

                    <hr>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil-square me-1"></i>Edit Profile
                        </button>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="bi bi-key me-1"></i>Change Password
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <!-- Patient Profile Section (only if patient) -->
            <?php if ($auth->isPatient() && $patientInfo): ?>
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-hospital me-2"></i>Medical Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Patient ID</small>
                            <h6><?php echo htmlspecialchars($patientInfo['patient_id']); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Full Name</small>
                            <h6><?php echo htmlspecialchars($patientInfo['first_name'] . ' ' . ($patientInfo['middle_name'] ? $patientInfo['middle_name'] . ' ' : '') . $patientInfo['last_name']); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Date of Birth</small>
                            <h6><?php echo date('F j, Y', strtotime($patientInfo['birthdate'])); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Age</small>
                            <h6><?php echo (new DateTime($patientInfo['birthdate']))->diff(new DateTime())->y; ?> years old</h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Gender</small>
                            <h6><?php echo ucfirst($patientInfo['gender']); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Phone</small>
                            <h6><?php echo htmlspecialchars($patientInfo['phone'] ?? 'Not provided'); ?></h6>
                        </div>
                        <div class="col-md-12 mb-3">
                            <small class="text-muted d-block mb-1">Address</small>
                            <h6><?php echo htmlspecialchars(($patientInfo['address'] ? $patientInfo['address'] . ', ' : '') . ($patientInfo['barangay'] ? $patientInfo['barangay'] . ', ' : '') . $patientInfo['municipality']); ?></h6>
                        </div>
                        <?php if ($patientInfo['notes']): ?>
                        <div class="col-md-12 mb-3">
                            <small class="text-muted d-block mb-1">Medical Notes</small>
                            <p><?php echo htmlspecialchars($patientInfo['notes']); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Visit History -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>Recent Visit History
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($visitHistory)): ?>
                    <p class="text-muted">No visit history yet</p>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Ticket #</th>
                                    <th>Provider</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($visitHistory as $visit): ?>
                                <tr>
                                    <td><?php echo date('M j, Y g:i A', strtotime($visit['created_at'])); ?></td>
                                    <td><span class="badge bg-primary"><?php echo htmlspecialchars($visit['ticket_no']); ?></span></td>
                                    <td><?php echo htmlspecialchars($visit['provider_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars(substr($visit['notes'] ?? '', 0, 40)) . (strlen($visit['notes'] ?? '') > 40 ? '...' : ''); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php elseif ($auth->isStaff()): ?>
            <!-- Staff Profile Section -->
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-briefcase me-2"></i>Professional Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Staff Role</small>
                            <h6><?php echo ucfirst(str_replace('_', ' ', $currentUser['role'])); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Status</small>
                            <h6>
                                <span class="badge bg-success">Active</span>
                            </h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Employee Since</small>
                            <h6><?php echo date('F j, Y', strtotime($userDetails['created_at'])); ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Last Updated</small>
                            <h6><?php echo date('F j, Y g:i A', strtotime($userDetails['updated_at'] ?? $userDetails['created_at'])); ?></h6>
                        </div>
                    </div>

                    <hr>

                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Account Information:</strong>
                        <p class="mb-0 mt-2">You have access to staff functions based on your role: <strong><?php echo ucfirst(str_replace('_', ' ', $currentUser['role'])); ?></strong></p>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                            <h6 class="mt-3 mb-0">Account Status</h6>
                            <p class="text-muted mb-0">
                                <span class="badge bg-success">Active</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <i class="bi bi-shield-check text-primary" style="font-size: 2rem;"></i>
                            <h6 class="mt-3 mb-0">2FA Status</h6>
                            <p class="text-muted mb-0">
                                <span class="badge bg-warning">Not Enabled</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <i class="bi bi-exclamation-circle text-info" style="font-size: 2rem;"></i>
                            <h6 class="mt-3 mb-0">Verified Email</h6>
                            <p class="text-muted mb-0">
                                <span class="badge bg-<?php echo $userDetails['email_verified_at'] ? 'success' : 'warning'; ?>">
                                    <?php echo $userDetails['email_verified_at'] ? 'Verified' : 'Not Verified'; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProfileForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="nameInput" value="<?php echo htmlspecialchars($userDetails['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailInput" value="<?php echo htmlspecialchars($userDetails['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phoneInput" value="<?php echo htmlspecialchars($userDetails['phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="changePasswordForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPasswordInput" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPasswordInput" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPasswordInput" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Edit Profile Form Submission
    document.getElementById('editProfileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = {
            name: document.getElementById('nameInput').value,
            email: document.getElementById('emailInput').value,
            phone: document.getElementById('phoneInput').value
        };

        fetch('/RHU%20SYSTEM/public/api/profile.php?action=update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Profile updated successfully', 'success');
                document.getElementById('editProfileModal').close();
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert('Error: ' + (data.message || 'Failed to update profile'), 'danger');
            }
        })
        .catch(error => {
            showAlert('Error: ' + error.message, 'danger');
        });
    });

    // Change Password Form Submission
    document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const newPass = document.getElementById('newPasswordInput').value;
        const confirmPass = document.getElementById('confirmPasswordInput').value;

        if (newPass !== confirmPass) {
            showAlert('Passwords do not match', 'warning');
            return;
        }

        if (newPass.length < 6) {
            showAlert('Password must be at least 6 characters', 'warning');
            return;
        }

        const formData = {
            current_password: document.getElementById('currentPasswordInput').value,
            new_password: newPass
        };

        fetch('/RHU%20SYSTEM/public/api/profile.php?action=change_password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Password changed successfully', 'success');
                document.getElementById('changePasswordForm').reset();
                const modal = bootstrap.Modal.getInstance(document.getElementById('changePasswordModal'));
                modal.hide();
            } else {
                showAlert('Error: ' + (data.message || 'Failed to change password'), 'danger');
            }
        })
        .catch(error => {
            showAlert('Error: ' + error.message, 'danger');
        });
    });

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
</script>
