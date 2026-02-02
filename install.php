<?php
/**
 * RHU Nagcarlan Installation Script
 * Run this script to set up the database and initial configuration
 */

// Try to load Composer autoloader, fallback to simple autoloader
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    require_once __DIR__ . '/app/autoload.php';
}

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    if (class_exists('Dotenv\Dotenv')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
    }
    // If dotenv is not available, the simple loader in autoload.php will handle it
} else {
    // Create .env from example
    if (file_exists(__DIR__ . '/env.example')) {
        copy(__DIR__ . '/env.example', __DIR__ . '/.env');
        if (class_exists('Dotenv\Dotenv')) {
            $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
            $dotenv->load();
        }
    }
}

use App\Database;
use App\Security;

echo "<h1>RHU Nagcarlan Installation</h1>";

try {
    // Test database connection
    echo "<p>Testing database connection...</p>";
    $db = Database::getInstance();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Read and execute schema
    echo "<p>Creating database schema...</p>";
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $db->query($statement);
        }
    }
    echo "<p style='color: green;'>✓ Database schema created</p>";
    
    // Insert seed data
    echo "<p>Inserting seed data...</p>";
    $seed = file_get_contents(__DIR__ . '/database/seed.sql');
    $statements = explode(';', $seed);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $db->query($statement);
        }
    }
    echo "<p style='color: green;'>✓ Seed data inserted</p>";
    
    // Create default admin user with secure password
    echo "<p>Creating default admin user...</p>";
    $adminPassword = 'admin123'; // Change this in production!
    $hashedPassword = Security::hashPassword($adminPassword);
    
    $db->query("UPDATE users SET password = ? WHERE email = 'admin@rhu-nagcarlan.com'", [$hashedPassword]);
    echo "<p style='color: green;'>✓ Default admin user created</p>";
    
    echo "<h2>Installation Complete!</h2>";
    echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>Default Login Credentials:</h3>";
    echo "<p><strong>Admin:</strong> admin@rhu-nagcarlan.com / admin123</p>";
    echo "<p><strong>Doctor:</strong> dr.santos@rhu-nagcarlan.com / admin123</p>";
    echo "<p><strong>Nurse:</strong> nurse.delacruz@rhu-nagcarlan.com / admin123</p>";
    echo "<p><strong>Clerk:</strong> clerk.reyes@rhu-nagcarlan.com / admin123</p>";
    echo "</div>";
    
    echo "<p><strong>Important:</strong> Please change all default passwords in production!</p>";
    echo "<p><a href='public/'>Go to Application</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Installation failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in the .env file.</p>";
}
?>
