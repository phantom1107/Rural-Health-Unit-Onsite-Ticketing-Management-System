<?php

// Try to load Composer autoloader, fallback to simple autoloader
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../app/autoload.php';
}

// Ensure autoloader is registered
if (!function_exists('spl_autoload_register')) {
    die('SPL autoloader is not available. Please enable it in your PHP configuration.');
}

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    if (class_exists('Dotenv\Dotenv')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
        $dotenv->load();
    }
    // If dotenv is not available, the simple loader in autoload.php will handle it
} else {
    // Create .env from example if it doesn't exist
    if (file_exists(__DIR__ . '/../env.example')) {
        copy(__DIR__ . '/../env.example', __DIR__ . '/../.env');
        // Reload .env after copying
        if (class_exists('Dotenv\Dotenv')) {
            $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
            $dotenv->load();
        }
    }
}

use App\Auth;
use App\Database;
use App\Security;

// Start secure session before any output
Security::startSecureSession();

// Initialize database connection
try {
    Database::getInstance();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize authentication
$auth = new Auth();

// Simple routing
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = str_replace('/RHU%20SYSTEM', '', $path);

// Remove leading slash
$path = ltrim($path, '/');

// Default variables for views
$title = 'RHU Nagcarlan';
$content = '';
$additionalCSS = '';
$additionalJS = '';

// Enable error reporting in non-production environments (development only)
$appEnv = getenv('APP_ENV') ?: (isset($_ENV['APP_ENV']) ? $_ENV['APP_ENV'] : null);
if (!$appEnv || strtolower($appEnv) !== 'production') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // In production, suppress display of errors but keep logging as configured in php.ini
    ini_set('display_errors', 0);
}

// Route to appropriate page
switch ($path) {
    case '':
    case 'index.php':
        // Redirect to home page as landing page
        header('Location: /RHU%20SYSTEM/home.php');
        exit;
        break;

    case 'home.php':
        // Home page - accessible to all (guests and authenticated users)
        $title = 'Home';
        ob_start();
        include __DIR__ . '/../views/home.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'login.php':
        // Standalone login page - no layout
        include __DIR__ . '/../views/login.php';
        exit;

    case 'register.php':
        $auth->requireRole('superadmin');
        $title = 'Account Registration';
        ob_start();
        include __DIR__ . '/../views/register.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'queue-ticket.php':
        $title = 'Queue Ticket';
        ob_start();
        include __DIR__ . '/../views/queue-ticket.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'queue-status.php':
        $title = 'Queue Status';
        ob_start();
        include __DIR__ . '/../views/queue-status.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'dashboard.php':
        $auth->requireAnyRole(['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);
        $title = 'Staff Dashboard';
        ob_start();
        include __DIR__ . '/../views/dashboard.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'patient-dashboard.php':
        $auth->requireRole('patient');
        $title = 'Patient Dashboard';
        ob_start();
        include __DIR__ . '/../views/patient-dashboard.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'profile.php':
        $auth->requireAuth();
        $title = 'My Profile';
        ob_start();
        include __DIR__ . '/../views/profile.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/app.php';
        break;

    case 'logout.php':
        $auth->logout();
        header('Location: /RHU%20SYSTEM/home.php');
        break;

    default:
        http_response_code(404);
        $title = '404 Not Found';
        $content = '<h1>404 - Page Not Found</h1><p>The requested page could not be found.</p>';
        include __DIR__ . '/../views/layouts/app.php';
        break;
}