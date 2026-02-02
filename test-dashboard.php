<?php
/**
 * Test dashboard access
 */

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

// Start session
App\Security::startSecureSession();

$auth = new App\Auth();

echo "<h1>Dashboard Access Test</h1>";

if ($auth->check()) {
    $user = $auth->user();
    echo "<p style='color: green;'>✓ User is logged in</p>";
    echo "<p><strong>Name:</strong> " . $user['name'] . "</p>";
    echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
    echo "<p><strong>Role:</strong> " . $user['role'] . "</p>";
    
    if (in_array($user['role'], ['superadmin', 'admin', 'clerk', 'nurse', 'doctor'])) {
        echo "<p style='color: green;'>✓ User has staff access</p>";
        echo "<p><a href='/RHU%20SYSTEM/dashboard.php' class='btn btn-primary'>Go to Staff Dashboard</a></p>";
    } else {
        echo "<p style='color: blue;'>ℹ User has patient access</p>";
        echo "<p><a href='/RHU%20SYSTEM/patient-dashboard.php' class='btn btn-primary'>Go to Patient Dashboard</a></p>";
    }
} else {
    echo "<p style='color: red;'>✗ User is not logged in</p>";
    echo "<p><a href='/RHU%20SYSTEM/direct-login.php' class='btn btn-primary'>Login</a></p>";
}

echo "<h2>Session Information</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Quick Actions</h2>";
echo "<ul>";
echo "<li><a href='/RHU%20SYSTEM/direct-login.php'>Direct Login</a></li>";
echo "<li><a href='/RHU%20SYSTEM/test-login.php'>Test Login</a></li>";
echo "<li><a href='/RHU%20SYSTEM/fix-database.php'>Fix Database</a></li>";
echo "<li><a href='/RHU%20SYSTEM/debug-login.php'>Debug Login</a></li>";
echo "</ul>";
?>
