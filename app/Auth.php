<?php

namespace App;

use App\Models\User;
use App\Security;

class Auth
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        // Session is now started in public/index.php
    }

    public function login($email, $password)
    {
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            $_SESSION['last_activity'] = time();
            
            Security::regenerateSessionId();
            
            return $user;
        }
        
        return false;
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        return true;
    }

    public function check()
    {
        if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
            return false;
        }
        
        if (!Security::checkSessionTimeout()) {
            return false;
        }
        
        return true;
    }

    public function user()
    {
        if (!$this->check()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }

    public function hasRole($role)
    {
        $user = $this->user();
        return $user && $user['role'] === $role;
    }

    public function hasAnyRole($roles)
    {
        $user = $this->user();
        return $user && in_array($user['role'], $roles);
    }

    public function requireAuth()
    {
        if (!$this->check()) {
            header('Location: /RHU%20SYSTEM/login.php');
            exit;
        }
    }

    public function requireRole($role)
    {
        $this->requireAuth();
        
        if (!$this->hasRole($role)) {
            header('Location: /unauthorized.php');
            exit;
        }
    }

    public function requireAnyRole($roles)
    {
        $this->requireAuth();
        
        if (!$this->hasAnyRole($roles)) {
            header('Location: /unauthorized.php');
            exit;
        }
    }

    public function guest()
    {
        return !$this->check();
    }

    public function isAdmin()
    {
        return $this->hasAnyRole(['superadmin', 'admin']);
    }

    public function isStaff()
    {
        return $this->hasAnyRole(['superadmin', 'admin', 'clerk', 'nurse', 'doctor']);
    }

    public function isPatient()
    {
        return $this->hasRole('patient');
    }

    public function getId()
    {
        $user = $this->user();
        return $user ? $user['id'] : null;
    }

    public function getName()
    {
        $user = $this->user();
        return $user ? $user['name'] : null;
    }

    public function getEmail()
    {
        $user = $this->user();
        return $user ? $user['email'] : null;
    }

    public function getRole()
    {
        $user = $this->user();
        return $user ? $user['role'] : null;
    }
}
