<?php
/**
 * Test script to verify autoloader is working
 */

echo "<h1>RHU Nagcarlan Autoloader Test</h1>";

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

echo "<h2>Testing Class Loading</h2>";

// Test Security class
try {
    if (class_exists('App\Security')) {
        echo "<p style='color: green;'>✓ App\Security class loaded successfully</p>";
        
        // Test a method
        $token = App\Security::generateToken();
        echo "<p>Generated token: " . substr($token, 0, 10) . "...</p>";
    } else {
        echo "<p style='color: red;'>✗ App\Security class not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error loading App\Security: " . $e->getMessage() . "</p>";
}

// Test Database class
try {
    if (class_exists('App\Database')) {
        echo "<p style='color: green;'>✓ App\Database class loaded successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ App\Database class not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error loading App\Database: " . $e->getMessage() . "</p>";
}

// Test Auth class
try {
    if (class_exists('App\Auth')) {
        echo "<p style='color: green;'>✓ App\Auth class loaded successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ App\Auth class not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error loading App\Auth: " . $e->getMessage() . "</p>";
}

echo "<h2>Environment Variables</h2>";
if (isset($_ENV['DB_HOST'])) {
    echo "<p>DB_HOST: " . $_ENV['DB_HOST'] . "</p>";
} else {
    echo "<p style='color: orange;'>⚠ No environment variables loaded</p>";
}

echo "<h2>File Structure Check</h2>";
$files = [
    'app/Security.php',
    'app/Database.php', 
    'app/Auth.php',
    'app/Models/User.php',
    'app/Models/Patient.php',
    'app/Models/Ticket.php'
];

foreach ($files as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file missing</p>";
    }
}

echo "<h2>Next Steps</h2>";
echo "<p>If all classes loaded successfully, you can:</p>";
echo "<ul>";
echo "<li><a href='setup.php'>Run setup script</a></li>";
echo "<li><a href='install.php'>Run installation</a></li>";
echo "<li><a href='public/'>Access application</a></li>";
echo "</ul>";
?>
