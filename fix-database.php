<?php
/**
 * Fix database issues without recreating tables
 */

echo "<h1>RHU Nagcarlan Database Fix</h1>";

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

echo "<h2>2. Check Existing Tables</h2>";
try {
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Found " . count($tables) . " tables:</p>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error checking tables: " . $e->getMessage() . "</p>";
}

echo "<h2>3. Check Admin User</h2>";
try {
    $stmt = $db->prepare("SELECT id, name, email, role, is_active, password FROM users WHERE email = ?");
    $stmt->execute(['admin@rhu-nagcarlan.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p style='color: green;'>✓ Admin user found</p>";
        echo "<p><strong>ID:</strong> " . $user['id'] . "</p>";
        echo "<p><strong>Name:</strong> " . $user['name'] . "</p>";
        echo "<p><strong>Email:</strong> " . $user['email'] . "</p>";
        echo "<p><strong>Role:</strong> " . $user['role'] . "</p>";
        echo "<p><strong>Active:</strong> " . ($user['is_active'] ? 'Yes' : 'No') . "</p>";
        
        // Test password
        $testPassword = 'admin123';
        if (App\Security::verifyPassword($testPassword, $user['password'])) {
            echo "<p style='color: green;'>✓ Password verification successful</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Password verification failed - resetting password...</p>";
            
            // Reset the password
            $newHash = App\Security::hashPassword($testPassword);
            $updateStmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
            $updateStmt->execute([$newHash, 'admin@rhu-nagcarlan.com']);
            
            echo "<p style='color: green;'>✓ Admin password reset successfully</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Admin user not found - creating...</p>";
        
        // Create admin user
        $hashedPassword = App\Security::hashPassword('admin123');
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role, phone, is_active, email_verified_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'Super Administrator',
            'admin@rhu-nagcarlan.com',
            $hashedPassword,
            'superadmin',
            '+639171234567',
            1,
            date('Y-m-d H:i:s')
        ]);
        
        echo "<p style='color: green;'>✓ Admin user created successfully</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error with admin user: " . $e->getMessage() . "</p>";
}

echo "<h2>4. Check Other Staff Users</h2>";
try {
    $staffEmails = [
        'dr.santos@rhu-nagcarlan.com' => ['Dr. Maria Santos', 'doctor'],
        'nurse.delacruz@rhu-nagcarlan.com' => ['Nurse Juan Dela Cruz', 'nurse'],
        'clerk.reyes@rhu-nagcarlan.com' => ['Clerk Ana Reyes', 'clerk'],
        'admin.cruz@rhu-nagcarlan.com' => ['Admin Pedro Cruz', 'admin']
    ];
    
    foreach ($staffEmails as $email => $data) {
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if (!$stmt->fetch()) {
            echo "<p>Creating $data[0]...</p>";
            $hashedPassword = App\Security::hashPassword('admin123');
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role, phone, is_active, email_verified_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data[0],
                $email,
                $hashedPassword,
                $data[1],
                '+639171234' . rand(100, 999),
                1,
                date('Y-m-d H:i:s')
            ]);
            echo "<p style='color: green;'>✓ $data[0] created</p>";
        } else {
            echo "<p style='color: green;'>✓ $data[0] already exists</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error creating staff users: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Check Sample Patients</h2>";
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM patients");
    $result = $stmt->fetch();
    $patientCount = $result['count'];
    
    if ($patientCount == 0) {
        echo "<p>No patients found - creating sample patients...</p>";
        
        $patients = [
            ['Juan', 'Santos', 'Cruz', '1985-03-15', 'male', '+639171234001', 'juan.santos@email.com', '123 Main Street', 'Poblacion', 'NAG-2024-001'],
            ['Maria', 'Garcia', 'Lopez', '1990-07-22', 'female', '+639171234002', 'maria.garcia@email.com', '456 Oak Avenue', 'San Francisco', 'NAG-2024-002'],
            ['Pedro', 'Reyes', 'Mendoza', '1978-11-08', 'male', '+639171234003', 'pedro.reyes@email.com', '789 Pine Street', 'San Isidro', 'NAG-2024-003']
        ];
        
        foreach ($patients as $patient) {
            $stmt = $db->prepare("INSERT INTO patients (first_name, last_name, middle_name, birthdate, gender, phone, email, address, barangay, patient_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute($patient);
        }
        
        echo "<p style='color: green;'>✓ Sample patients created</p>";
    } else {
        echo "<p style='color: green;'>✓ Found $patientCount patients</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error with patients: " . $e->getMessage() . "</p>";
}

echo "<h2>6. Test Login</h2>";
echo "<p>Testing login functionality...</p>";

try {
    $auth = new App\Auth();
    $result = $auth->login('admin@rhu-nagcarlan.com', 'admin123');
    
    if ($result) {
        echo "<p style='color: green;'>✓ Login test successful!</p>";
        echo "<p><strong>User:</strong> " . $result['name'] . "</p>";
        echo "<p><strong>Role:</strong> " . $result['role'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Login test failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Login test error: " . $e->getMessage() . "</p>";
}

echo "<h2>✅ Database Fix Complete!</h2>";
echo "<p>You can now:</p>";
echo "<ul>";
echo "<li><a href='public/'>Access the application</a></li>";
echo "<li><a href='public/login.php'>Try logging in</a></li>";
echo "<li><a href='debug-login.php'>Run login debug</a></li>";
echo "</ul>";

echo "<h3>Default Login Credentials:</h3>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<p><strong>Admin:</strong> admin@rhu-nagcarlan.com / admin123</p>";
echo "<p><strong>Doctor:</strong> dr.santos@rhu-nagcarlan.com / admin123</p>";
echo "<p><strong>Nurse:</strong> nurse.delacruz@rhu-nagcarlan.com / admin123</p>";
echo "<p><strong>Clerk:</strong> clerk.reyes@rhu-nagcarlan.com / admin123</p>";
echo "</div>";
?>
