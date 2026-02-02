<?php

namespace App\Models;

use App\Database;
use App\Security;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO users (name, email, password, role, phone, is_active, email_verified_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $hashedPassword = Security::hashPassword($data['password']);
        $params = [
            $data['name'],
            $data['email'],
            $hashedPassword,
            $data['role'],
            $data['phone'] ?? null,
            $data['is_active'] ?? 1,
            $data['email_verified_at'] ?? null
        ];

        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ? AND is_active = 1";
        return $this->db->fetch($sql, [$email]);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ? AND is_active = 1";
        return $this->db->fetch($sql, [$id]);
    }

    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        // Normal case: stored password is hashed (bcrypt/argon2id)
        if (Security::verifyPassword($password, $user['password'])) {
            $this->updateLastLogin($user['id']);
            return $user;
        }

        // Fallback: if the stored password is plain text (e.g. you manually set it
        // in the database to "admin"), accept it and immediately upgrade the
        // stored value to a secure hash so future logins will work with the hash.
        if ($password === $user['password']) {
            $this->updatePassword($user['id'], $password);
            $this->updateLastLogin($user['id']);
            return $user;
        }

        return false;
    }

    public function updateLastLogin($userId)
    {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $this->db->query($sql, [$userId]);
    }

    public function updatePassword($userId, $newPassword)
    {
        $hashedPassword = Security::hashPassword($newPassword);
        $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
        return $this->db->query($sql, [$hashedPassword, $userId]);
    }

    public function getAll($role = null)
    {
        $sql = "SELECT id, name, email, role, phone, created_at, last_login, is_active FROM users";
        $params = [];
        
        if ($role) {
            $sql .= " WHERE role = ?";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $fields[] = "$key = ?";
                $params[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $params[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "UPDATE users SET is_active = 0 WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }

    public function getByRole($role)
    {
        $sql = "SELECT * FROM users WHERE role = ? AND is_active = 1 ORDER BY name";
        return $this->db->fetchAll($sql, [$role]);
    }

    public function search($query)
    {
        $sql = "SELECT * FROM users WHERE (name LIKE ? OR email LIKE ?) AND is_active = 1";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm]);
    }
}
