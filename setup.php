<?php
/**
 * RHU Nagcarlan Setup Script
 * This script helps with initial setup and dependency installation
 */

echo "<h1>RHU Nagcarlan Setup</h1>";
echo "<p>Setting up the RHU Nagcarlan system...</p>";

// Check if Composer is available
$composerAvailable = false;
if (file_exists(__DIR__ . '/composer.json')) {
    echo "<p>✓ composer.json found</p>";
    
    // Try to run composer install
    $output = [];
    $returnCode = 0;
    exec('composer install --no-dev --optimize-autoloader 2>&1', $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "<p style='color: green;'>✓ Composer dependencies installed successfully</p>";
        $composerAvailable = true;
    } else {
        echo "<p style='color: orange;'>⚠ Composer install failed, using fallback autoloader</p>";
        echo "<p>Output: " . implode('<br>', $output) . "</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠ composer.json not found, using fallback autoloader</p>";
}

// Check if .env file exists
if (file_exists(__DIR__ . '/.env')) {
    echo "<p>✓ .env file exists</p>";
} else {
    if (file_exists(__DIR__ . '/env.example')) {
        copy(__DIR__ . '/env.example', __DIR__ . '/.env');
        echo "<p style='color: green;'>✓ .env file created from example</p>";
    } else {
        echo "<p style='color: red;'>✗ No .env file and no example found</p>";
    }
}

// Test database connection
echo "<p>Testing database connection...</p>";
try {
    // Load our autoloader
    require_once __DIR__ . '/app/autoload.php';
    
    // Test database connection
    $db = new PDO(
        'mysql:host=' . ($_ENV['DB_HOST'] ?? 'localhost') . ';dbname=' . ($_ENV['DB_NAME'] ?? 'rhu'),
        $_ENV['DB_USER'] ?? 'root',
        $_ENV['DB_PASS'] ?? ''
    );
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in the .env file.</p>";
}

echo "<h2>Setup Complete!</h2>";
echo "<p>You can now:</p>";
echo "<ul>";
echo "<li><a href='install.php'>Run the installation script</a> to set up the database</li>";
echo "<li><a href='public/'>Access the application</a></li>";
echo "</ul>";

if (!$composerAvailable) {
    echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>Optional: Install Composer Dependencies</h3>";
    echo "<p>For better performance and additional features, you can install Composer dependencies:</p>";
    echo "<ol>";
    echo "<li>Install Composer from <a href='https://getcomposer.org/' target='_blank'>getcomposer.org</a></li>";
    echo "<li>Run <code>composer install</code> in the project directory</li>";
    echo "<li>This will enable email functionality and other advanced features</li>";
    echo "</ol>";
    echo "</div>";
}
?>
