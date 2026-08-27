<?php
require_once 'DB.php';

class CVManager {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    /**
     * Gets the CV path for a specific student.
     * @param int $student_id
     * @return array|false
     */
    public function getCVByStudentId($student_id) {
        $sql = "SELECT * FROM cvs WHERE student_id = ?";
        return $this->db->fetch($sql, [$student_id]);
    }

    /**
     * Uploads or updates a student's CV.
     * @param int $student_id
     * @param string $file_path Path to the uploaded file
     * @return bool
     */
    public function uploadCV($student_id, $file_path) {
        $existing_cv = $this->getCVByStudentId($student_id);

        if ($existing_cv) {
            // Update existing CV
            $sql = "UPDATE cvs SET file_path = ?, uploaded_at = CURRENT_TIMESTAMP WHERE student_id = ?";
            $params = [$file_path, $student_id];
            
            // Delete old file
            if (file_exists($existing_cv['file_path'])) {
                unlink($existing_cv['file_path']);
            }
        } else {
            // Insert new CV
            $sql = "INSERT INTO cvs (student_id, file_path) VALUES (?, ?)";
            $params = [$student_id, $file_path];
        }

        try {
            $this->db->run($sql, $params);
            return true;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }

    /**
     * Deletes a student's CV.
     * @param int $student_id
     * @return bool
     */
    public function deleteCV($student_id) {
        $existing_cv = $this->getCVByStudentId($student_id);

        if ($existing_cv) {
            $sql = "DELETE FROM cvs WHERE student_id = ?";
            
            try {
                $this->db->run($sql, [$student_id]);
                
                // Delete file from disk
                if (file_exists($existing_cv['file_path'])) {
                    unlink($existing_cv['file_path']);
                }
                return true;
            } catch (Exception $e) {
                // Log error
                return false;
            }
        }
        return false;
    }
}
