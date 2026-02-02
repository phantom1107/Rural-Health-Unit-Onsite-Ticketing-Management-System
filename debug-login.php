<?php
/**
 * Debug script to check login issues
 */

echo "<h1>RHU Nagcarlan Login Debug</h1>";

// Load our autoloader
require_once __DIR__ . '/app/autoload.php';

echo "<h2>1. Database Connection Test</h2>";
try {
    $db = new PDO(
        'mysql:host=' . ($_ENV['DB_HOST'] ?? 'localhost') . ';dbname=' . ($_ENV['DB_NAME'] ?? 'rhu'),
        $_ENV['DB_USER'] ?? 'root',
        $_ENV['DB_PASS'] ?? ''
    );
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

echo "<h2>2. Check if Users Table Exists</h2>";
try {
    $stmt = $db->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Users table exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Users table does not exist</p>";
        echo "<p>You need to run the installation script first: <a href='install.php'>install.php</a></p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error checking tables: " . $e->getMessage() . "</p>";
    exit;
}

echo "<h2>3. Check Admin User</h2>";
try {
    $stmt = $db->prepare("SELECT id, name, email, role, is_active, created_at FROM users WHERE email = ?");
    $stmt->execute(['admin@rhu-nagcarlan.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p style='color: green;'>✓ Admin user found</p>";
        echo "<p><strong>ID:</strong> " . $user['id'] . "</p>";
        echo "<p><strong>Name:</strong> " . $user['name'] . "</p>";
        echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
        echo "<p><strong>Role:</strong> " . $user['role'] . "</p>";
        echo "<p><strong>Active:</strong> " . ($user['is_active'] ? 'Yes' : 'No') . "</p>";
        echo "<p><strong>Created:</strong> " . $user['created_at'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Admin user not found</p>";
        echo "<p>You need to run the installation script: <a href='install.php'>install.php</a></p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error checking admin user: " . $e->getMessage() . "</p>";
    exit;
}

echo "<h2>4. Test Password Verification</h2>";
try {
    $stmt = $db->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->execute(['admin@rhu-nagcarlan.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $storedHash = $user['password'];
        $testPassword = 'admin123';
        
        echo "<p><strong>Stored Hash:</strong> " . substr($storedHash, 0, 20) . "...</p>";
        
        if (App\Security::verifyPassword($testPassword, $storedHash)) {
            echo "<p style='color: green;'>✓ Password verification successful</p>";
        } else {
            echo "<p style='color: red;'>✗ Password verification failed</p>";
            echo "<p>Let's reset the admin password...</p>";
            
            // Reset the password
            $newHash = App\Security::hashPassword($testPassword);
            $updateStmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
            $updateStmt->execute([$newHash, 'admin@rhu-nagcarlan.com']);
            
            echo "<p style='color: green;'>✓ Admin password reset successfully</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error testing password: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Test Login API</h2>";
echo "<p>Testing login API endpoint...</p>";

// Simulate a login request
$_POST = [
    'email' => 'admin@rhu-nagcarlan.com',
    'password' => 'admin123'
];

// Capture output
ob_start();
try {
    // Include the auth API
    $_GET['action'] = 'login';
    $_SERVER['REQUEST_METHOD'] = 'POST';
    
    // Mock the JSON input
    $jsonInput = json_encode($_POST);
    $tempFile = tmpfile();
    fwrite($tempFile, $jsonInput);
    rewind($tempFile);
    
    // Override php://input
    $originalInput = file_get_contents('php://input');
    
    include __DIR__ . '/public/api/auth.php';
    
    $output = ob_get_clean();
    echo "<p><strong>API Response:</strong></p>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p style='color: red;'>✗ API test failed: " . $e->getMessage() . "</p>";
}

echo "<h2>6. Next Steps</h2>";
echo "<p>If everything looks good above, try:</p>";
echo "<ul>";
echo "<li><a href='public/'>Go to the application</a></li>";
echo "<li><a href='public/login.php'>Try logging in again</a></li>";
echo "</ul>";

echo "<p>If you're still having issues, check:</p>";
echo "<ul>";
echo "<li>Browser console for JavaScript errors</li>";
echo "<li>Network tab for failed API requests</li>";
echo "<li>PHP error logs</li>";
echo "</ul>";
?>
