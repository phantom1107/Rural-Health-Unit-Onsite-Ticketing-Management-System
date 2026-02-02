<?php

// Try to load Composer autoloader, fallback to simple autoloader
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
} else {
    require_once __DIR__ . '/../../app/autoload.php';
}

use App\Auth;
use App\Models\User;
use App\Security;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$auth = new Auth();
$userModel = new User();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'login':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                throw new Exception('Email and password are required', 400);
            }
            
            $user = $auth->login($email, $password);
            
            if ($user) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ]);
            } else {
                throw new Exception('Invalid credentials', 401);
            }
            break;
            
        case 'logout':
            $auth->logout();
            echo json_encode([
                'success' => true,
                'message' => 'Logged out successfully'
            ]);
            break;
            
        case 'register':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed', 405);
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validate required fields
            $required = ['name', 'email', 'password', 'first_name', 'last_name', 'birthdate', 'gender', 'phone'];
            foreach ($required as $field) {
                if (empty($input[$field])) {
                    throw new Exception("Field $field is required", 400);
                }
            }
            
            // Validate email
            if (!Security::validateEmail($input['email'])) {
                throw new Exception('Invalid email format', 400);
            }
            
            // Check if email already exists
            if ($userModel->findByEmail($input['email'])) {
                throw new Exception('Email already registered', 400);
            }
            
            // Create user account
            $userId = $userModel->create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'role' => 'patient',
                'phone' => $input['phone']
            ]);
            
            // Create patient record
            $patientModel = new \App\Models\Patient();
            $patientId = $patientModel->create([
                'first_name' => $input['first_name'],
                'last_name' => $input['last_name'],
                'middle_name' => $input['middle_name'] ?? null,
                'birthdate' => $input['birthdate'],
                'gender' => $input['gender'],
                'phone' => $input['phone'],
                'email' => $input['email'],
                'address' => $input['address'] ?? null,
                'barangay' => $input['barangay'] ?? null,
                'patient_id' => $patientModel->generatePatientId()
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Registration successful',
                'user_id' => $userId,
                'patient_id' => $patientId
            ]);
            break;
            
        case 'check':
            if ($auth->check()) {
                $user = $auth->user();
                echo json_encode([
                    'success' => true,
                    'authenticated' => true,
                    'user' => $user
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'authenticated' => false
                ]);
            }
            break;
            
        default:
            throw new Exception('Invalid action', 400);
    }
    
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
