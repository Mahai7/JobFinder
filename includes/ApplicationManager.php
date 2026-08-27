<?php
require_once 'DB.php';

class ApplicationManager {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    // Apply for a job
    public function applyForJob($job_id, $student_id, $cv_path) {
        $check_sql = "SELECT id FROM applications WHERE job_id = ? AND student_id = ?";
        if ($this->db->fetch($check_sql, [$job_id, $student_id])) {
            return false;
        }

        $sql = "INSERT INTO applications (job_id, student_id, cv_path, status) VALUES (?, ?, ?, ?)";
        $params = [$job_id, $student_id, $cv_path, 'Under review'];

        try {
            $this->db->run($sql, $params);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    // Get all applications for a student (latest first)
 public function getStudentApplications($student_id, $limit = 5) {
    $sql = "SELECT a.*, j.title, j.company 
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            WHERE a.student_id = :student_id
            ORDER BY a.applied_at DESC
            LIMIT $limit";

    return $this->db->fetchAll($sql, ['student_id' => $student_id]);
}

//     public function getStudentApplications($student_id, $limit = null) {
//     $sql = "SELECT a.*, j.title, j.company 
//             FROM applications a 
//             JOIN jobs j ON a.job_id = j.id 
//             WHERE a.student_id = ? 
//             ORDER BY a.applied_at DESC";
    
//     if ($limit) {
//         $sql .= " LIMIT $limit";
//     }

//     return $this->db->fetchAll($sql, [$student_id]);
// }


    // New: Get total applications count for a student
    public function getStudentApplicationCount($student_id) {
        $sql = "SELECT COUNT(*) as total FROM applications WHERE student_id = ?";
        $result = $this->db->fetch($sql, [$student_id]);
        return $result['total'] ?? 0;
    }

    // Admin view: all applications
    public function getAllApplications() {
        $sql = "SELECT a.*, j.title AS job_title, u.fullname AS student_name 
                FROM applications a 
                JOIN jobs j ON a.job_id = j.id 
                JOIN users u ON a.student_id = u.id 
                ORDER BY a.applied_at DESC";
        return $this->db->fetchAll($sql);
    }

    // Update status
    public function updateApplicationStatus($application_id, $status) {
        $sql = "UPDATE applications SET status = ? WHERE id = ?";
        try {
            $this->db->run($sql, [$status, $application_id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    // Cancel application
    public function cancelApplication($application_id, $student_id) {
        $sql = "DELETE FROM applications WHERE id = ? AND student_id = ? AND status = ?";
        $params = [$application_id, $student_id, 'Under review'];

        try {
            $stmt = $this->db->run($sql, $params);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
}
