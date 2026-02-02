<?php

namespace App\Models;

use App\Database;

class Patient
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO patients (first_name, last_name, middle_name, birthdate, gender, phone, email, address, municipality, barangay, patient_id, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['middle_name'] ?? null,
            $data['birthdate'],
            $data['gender'],
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['address'] ?? null,
            $data['municipality'] ?? 'Nagcarlan',
            $data['barangay'] ?? null,
            $data['patient_id'],
            $data['notes'] ?? null
        ];

        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM patients WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findByPatientId($patientId)
    {
        $sql = "SELECT * FROM patients WHERE patient_id = ?";
        return $this->db->fetch($sql, [$patientId]);
    }

    public function findByPhone($phone)
    {
        $sql = "SELECT * FROM patients WHERE phone = ?";
        return $this->db->fetch($sql, [$phone]);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM patients WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }

    public function getAll($limit = null, $offset = 0)
    {
        $sql = "SELECT * FROM patients ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            return $this->db->fetchAll($sql, [$limit, $offset]);
        }
        
        return $this->db->fetchAll($sql);
    }

    public function search($query)
    {
        $sql = "SELECT * FROM patients WHERE 
                first_name LIKE ? OR 
                last_name LIKE ? OR 
                patient_id LIKE ? OR 
                phone LIKE ? OR 
                email LIKE ?";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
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
        $sql = "UPDATE patients SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM patients WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }

    public function generatePatientId()
    {
        $year = date('Y');
        $sql = "SELECT COUNT(*) as count FROM patients WHERE patient_id LIKE ?";
        $result = $this->db->fetch($sql, ["NAG-$year-%"]);
        $nextNumber = $result['count'] + 1;
        return "NAG-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function getRecentVisits($patientId, $limit = 10)
    {
        $sql = "SELECT v.*, u.name as provider_name, t.ticket_no 
                FROM visits v 
                LEFT JOIN users u ON v.provider_id = u.id 
                LEFT JOIN tickets t ON v.ticket_id = t.id 
                WHERE v.patient_id = ? 
                ORDER BY v.created_at DESC 
                LIMIT ?";
        return $this->db->fetchAll($sql, [$patientId, $limit]);
    }

    public function getStats()
    {
        $sql = "SELECT 
                    COUNT(*) as total_patients,
                    COUNT(CASE WHEN created_at >= CURDATE() THEN 1 END) as today_registrations,
                    COUNT(CASE WHEN gender = 'male' THEN 1 END) as male_count,
                    COUNT(CASE WHEN gender = 'female' THEN 1 END) as female_count
                FROM patients";
        return $this->db->fetch($sql);
    }
}
