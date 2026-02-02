<?php
/**
 * Simple test login page to debug the redirect issue
 */

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

// Start session
App\Security::startSecureSession();

// Handle login form submission
if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>Login Attempt</h2>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Password:</strong> " . str_repeat('*', strlen($password)) . "</p>";
    
    try {
        $auth = new App\Auth();
        $user = $auth->login($email, $password);
        
        if ($user) {
            echo "<p style='color: green;'>✓ Login successful!</p>";
            echo "<p><strong>User:</strong> " . $user['name'] . "</p>";
            echo "<p><strong>Role:</strong> " . $user['role'] . "</p>";
            
            // Redirect based on role
            if (in_array($user['role'], ['superadmin', 'admin', 'clerk', 'nurse', 'doctor'])) {
                echo "<p>Redirecting to staff dashboard...</p>";
                echo "<script>setTimeout(function() { window.location.href = '/RHU%20SYSTEM/dashboard.php'; }, 2000);</script>";
            } else {
                echo "<p>Redirecting to patient dashboard...</p>";
                echo "<script>setTimeout(function() { window.location.href = '/RHU%20SYSTEM/patient-dashboard.php'; }, 2000);</script>";
            }
        } else {
            echo "<p style='color: red;'>✗ Login failed - invalid credentials</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Login error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login - RHU Nagcarlan</title>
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
                            <p class="text-muted">Test Login Page</p>
                        </div>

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

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Test Login
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="mb-2">
                                <a href="/RHU%20SYSTEM/public/" class="text-decoration-none">Back to Main App</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Debug Info -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="card-title">Debug Information</h6>
                        <p><strong>Session ID:</strong> <?= session_id() ?></p>
                        <p><strong>Session Status:</strong> <?= session_status() ?></p>
                        <p><strong>Current User:</strong> <?= isset($_SESSION['user_id']) ? $_SESSION['user_name'] : 'Not logged in' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
