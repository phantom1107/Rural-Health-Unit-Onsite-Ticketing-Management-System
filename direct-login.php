<?php
/**
 * Direct login handler - bypasses API issues
 */

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

// Start session
App\Security::startSecureSession();

// Handle login
if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    try {
        $auth = new App\Auth();
        $user = $auth->login($email, $password);
        
        if ($user) {
            // Redirect based on role
            if (in_array($user['role'], ['superadmin', 'admin', 'clerk', 'nurse', 'doctor'])) {
                header('Location: /RHU%20SYSTEM/dashboard.php');
            } else {
                header('Location: /RHU%20SYSTEM/patient-dashboard.php');
            }
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    } catch (Exception $e) {
        $error = 'Login error: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RHU Nagcarlan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-hospital text-primary display-4 mb-3"></i>
                            <h3 class="fw-bold">RHU Nagcarlan</h3>
                            <p class="text-muted">Sign in to your account</p>
                        </div>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control" id="email" name="email" value="admin@rhu-nagcarlan.com" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" id="password" name="password" value="admin123" required>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">
                                    Remember me
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="mb-2">
                                <a href="#" class="text-decoration-none">Forgot your password?</a>
                            </p>
                            <p class="mb-0">
                                Don't have an account? 
                                <a href="/RHU%20SYSTEM/register.php" class="text-decoration-none fw-bold">Register here</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Demo Accounts -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bi bi-info-circle me-2"></i>
                            Demo Accounts
                        </h6>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Admin:</small><br>
                                <small>admin@rhu-nagcarlan.com</small><br>
                                <small class="text-muted">Password: admin123</small>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Doctor:</small><br>
                                <small>dr.santos@rhu-nagcarlan.com</small><br>
                                <small class="text-muted">Password: admin123</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
