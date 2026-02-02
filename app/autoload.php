<?php
/**
 * Simple autoloader for RHU Nagcarlan
 * This is a fallback when Composer is not available
 */

spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    // Also try without the App\ prefix for classes in the app directory
    if (strpos($class, 'App\\') === 0) {
        $classWithoutNamespace = substr($class, 4); // Remove 'App\'
        $file = __DIR__ . '/' . $classWithoutNamespace . '.php';
        
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    
    return false;
});

// Load environment variables manually if dotenv is not available
if (!class_exists('Dotenv\Dotenv')) {
    // Simple .env loader
    if (file_exists(__DIR__ . '/../.env')) {
        $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                list($key, $value) = explode('=', $line, 2);
                $_ENV[trim($key)] = trim($value, '"\'');
            }
        }
    }
}