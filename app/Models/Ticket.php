<?php

namespace App\Models;

use App\Database;

class Ticket
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO tickets (ticket_no, patient_id, status, priority, service_type, assigned_to, estimate_wait_minutes, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['ticket_no'],
            $data['patient_id'],
            $data['status'] ?? 'waiting',
            $data['priority'] ?? 1,
            $data['service_type'] ?? 'general',
            $data['assigned_to'] ?? null,
            $data['estimate_wait_minutes'] ?? 0,
            $data['notes'] ?? null
        ];

        $this->db->query($sql, $params);
        return $this->db->lastInsertId();
    }

    public function findById($id)
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE t.id = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findByTicketNo($ticketNo)
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE t.ticket_no = ?";
        return $this->db->fetch($sql, [$ticketNo]);
    }

    public function getTodayQueue()
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE DATE(t.created_at) = CURDATE() 
                ORDER BY t.created_at ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Get queue for a specific date (YYYY-MM-DD). If no date provided uses today.
     */
    public function getQueueByDate($date = null)
    {
        $date = $date ?? date('Y-m-d');
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff,
                       DATE_FORMAT(t.created_at, '%Y-%m-%d') as ticket_date
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE DATE(t.created_at) = ?
                ORDER BY t.created_at ASC";
        return $this->db->fetchAll($sql, [$date]);
    }

    public function getByStatus($status)
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE t.status = ? AND DATE(t.created_at) = CURDATE()
                ORDER BY t.created_at ASC";
        return $this->db->fetchAll($sql, [$status]);
    }

    public function updateStatus($id, $status, $userId = null)
    {
        // For some status changes we want to update additional timestamps
        $sql = "UPDATE tickets SET status = ?, updated_at = NOW()";
        $params = [$status];

        if ($status === 'called') {
            // record when ticket was called and store the actual waited minutes
            $sql .= ", called_at = NOW(), estimate_wait_minutes = TIMESTAMPDIFF(MINUTE, created_at, NOW())";
        } elseif ($status === 'served') {
            $sql .= ", served_at = NOW()";
        } elseif ($status === 'cancelled') {
            // Move cancelled tickets to the bottom of the queue by setting created_at to now
            // and record cancelled_at timestamp
            $sql .= ", cancelled_at = NOW(), created_at = NOW()";
        } elseif ($status === 'waiting') {
            // Requeue: PRESERVE the original created_at so wait time continues from before
            // Don't reset the wait time - just update the status and updated_at
        }

        if ($userId) {
            $sql .= ", assigned_to = ?";
            $params[] = $userId;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        return $this->db->query($sql, $params);
    }

    public function assignTo($id, $userId)
    {
        $sql = "UPDATE tickets SET assigned_to = ?, updated_at = NOW() WHERE id = ?";
        return $this->db->query($sql, [$userId, $id]);
    }

    public function generateTicketNo()
    {
        $date = date('Ymd');
        $prefix = 'NAG';
        
        $sql = "SELECT COUNT(*) as count FROM tickets WHERE ticket_no LIKE ? AND DATE(created_at) = CURDATE()";
        $result = $this->db->fetch($sql, ["$prefix-$date-%"]);
        $nextNumber = $result['count'] + 1;
        
        return "$prefix-$date-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function calculateWaitTime($patientId)
    {
        $sql = "SELECT COUNT(*) as queue_position, AVG(estimate_wait_minutes) as avg_wait_time 
                FROM tickets 
                WHERE status IN ('waiting', 'called') 
                AND DATE(created_at) = CURDATE() 
                AND id <= (SELECT id FROM tickets WHERE patient_id = ? ORDER BY created_at DESC LIMIT 1)";
        
        $result = $this->db->fetch($sql, [$patientId]);
        $avgWaitTime = $result['avg_wait_time'] ?? 15; // Default 15 minutes
        
        return $result['queue_position'] * $avgWaitTime;
    }

    public function getQueueStats()
    {
        $sql = "SELECT 
                    COUNT(*) as total_tickets,
                    COUNT(CASE WHEN status = 'waiting' THEN 1 END) as waiting_count,
                    COUNT(CASE WHEN status = 'called' THEN 1 END) as called_count,
                    COUNT(CASE WHEN status = 'serving' THEN 1 END) as serving_count,
                    COUNT(CASE WHEN status = 'served' THEN 1 END) as served_count,
                    AVG(estimate_wait_minutes) as avg_wait_time
                FROM tickets 
                WHERE DATE(created_at) = CURDATE()";
        return $this->db->fetch($sql);
    }

    /**
     * Get queue stats for a specific date (YYYY-MM-DD). If no date provided uses today.
     */
    public function getQueueStatsByDate($date = null)
    {
        $date = $date ?? date('Y-m-d');
        $sql = "SELECT 
                    COUNT(*) as total_tickets,
                    COUNT(CASE WHEN status = 'waiting' THEN 1 END) as waiting_count,
                    COUNT(CASE WHEN status = 'called' THEN 1 END) as called_count,
                    COUNT(CASE WHEN status = 'serving' THEN 1 END) as serving_count,
                    COUNT(CASE WHEN status = 'served' THEN 1 END) as served_count,
                    AVG(estimate_wait_minutes) as avg_wait_time
                FROM tickets 
                WHERE DATE(created_at) = ?";
        return $this->db->fetch($sql, [$date]);
    }

    public function getByPatient($patientId)
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE t.patient_id = ? 
                ORDER BY t.created_at DESC";
        return $this->db->fetchAll($sql, [$patientId]);
    }

    public function getDailyReport($date)
    {
        $sql = "SELECT 
                    COUNT(*) as total_tickets,
                    COUNT(CASE WHEN status = 'served' THEN 1 END) as served_count,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_count,
                    COUNT(CASE WHEN status = 'no-show' THEN 1 END) as no_show_count,
                    AVG(TIMESTAMPDIFF(MINUTE, created_at, served_at)) as avg_service_time
                FROM tickets 
                WHERE DATE(created_at) = ?";
        return $this->db->fetch($sql, [$date]);
    }

    public function search($query)
    {
        $sql = "SELECT t.*, p.first_name, p.last_name, p.phone, p.patient_id as patient_number, u.name as assigned_staff
                FROM tickets t 
                LEFT JOIN patients p ON t.patient_id = p.id 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE t.ticket_no LIKE ? OR p.first_name LIKE ? OR p.last_name LIKE ? OR p.phone LIKE ?
                ORDER BY t.created_at DESC";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    }
}
