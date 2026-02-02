<?php
require_once __DIR__ . '/../../app/autoload.php';
use App\Auth;
use App\Models\User;
use App\Security;

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

$auth = new Auth();

// Require authentication
if (!$auth->check()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$userModel = new User();
$currentUser = $auth->user();

switch ($action) {
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            exit;
        }

        // Validate email if it was changed
        $updateData = [];
        
        if (isset($data['name'])) {
            $updateData['name'] = trim($data['name']);
        }
        
        if (isset($data['email'])) {
            $newEmail = trim($data['email']);
            // Check if email is already taken by another user
            $existingUser = $userModel->findByEmail($newEmail);
            if ($existingUser && $existingUser['id'] !== $currentUser['id']) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Email already in use']);
                exit;
            }
            $updateData['email'] = $newEmail;
        }
        
        if (isset($data['phone'])) {
            $updateData['phone'] = trim($data['phone']);
        }

        if (empty($updateData)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'No data to update']);
            exit;
        }

        // Update user
        $success = $userModel->update($currentUser['id'], $updateData);

        if ($success) {
            // Update session
            if (isset($updateData['name'])) {
                $_SESSION['user_name'] = $updateData['name'];
            }
            if (isset($updateData['email'])) {
                $_SESSION['user_email'] = $updateData['email'];
            }

            echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
        }
        break;

    case 'change_password':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
            exit;
        }

        $currentPassword = $data['current_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Current and new password are required']);
            exit;
        }

        if (strlen($newPassword) < 6) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters']);
            exit;
        }

        // Verify current password
        $user = $userModel->findById($currentUser['id']);
        
        if (!Security::verifyPassword($currentPassword, $user['password'])) {
            // Check if it's plain text (fallback)
            if ($currentPassword !== $user['password']) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
                exit;
            }
        }

        // Update password
        $success = $userModel->updatePassword($currentUser['id'], $newPassword);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to change password']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
