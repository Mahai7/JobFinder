<?php
require_once 'DB.php';

class JobManager {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    /**
     * Fetches all jobs from the database.
     * @return array
     */
    /**
     * Fetches all jobs from the database with optional search and filters.
     * @param array $filters Associative array of filters (search, type, location).
     * @return array
     */
    public function getAllJobs($filters = []) {
        $sql = "SELECT * FROM jobs WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $search_term = '%' . $filters['search'] . '%';
            $params[] = $search_term;
            $params[] = $search_term;
        }

        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }

        if (!empty($filters['location'])) {
            $sql .= " AND location = ?";
            $params[] = $filters['location'];
        }

        $sql .= " ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Fetches a single job by ID.
     * @param int $job_id
     * @return array|false
     */
    public function getJobById($job_id) {
        $sql = "SELECT * FROM jobs WHERE id = ?";
        return $this->db->fetch($sql, [$job_id]);
    }

    /**
     * Creates a new job posting.
     * @param array $data Job data
     * @param int $admin_id ID of the admin posting the job
     * @return bool
     */
   public function createJob($data, $admin_id) {
    $sql = "INSERT INTO jobs (title, description, requirements, salary, location, type, created_by, company) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $params = [
        $data['title'], 
        $data['description'], 
        $data['requirements'], 
        $data['salary'], 
        $data['location'], 
        $data['type'], 
        $admin_id,
        $data['company'] ?? 'Unknown'
    ];
    try {
        $this->db->run($sql, $params);
        return true;
    } catch (Exception $e) {
        // Log error
        return false;
    }
}


    /**
     * Updates an existing job posting.
     * @param int $job_id
     * @param array $data Job data
     * @return bool
     */
   public function updateJob($job_id, $data) {
    $sql = "UPDATE jobs SET title = ?, description = ?, requirements = ?, salary = ?, location = ?, type = ?, company = ? WHERE id = ?";
    $params = [
        $data['title'], 
        $data['description'], 
        $data['requirements'], 
        $data['salary'], 
        $data['location'], 
        $data['type'], 
        $data['company'] ?? 'Unknown',
        $job_id
    ];
    try {
        $this->db->run($sql, $params);
        return true;
    } catch (Exception $e) {
        // Log error
        return false;
    }
}


    /**
     * Deletes a job posting.
     * @param int $job_id
     * @return bool
     */
    public function deleteJob($job_id) {
        $sql = "DELETE FROM jobs WHERE id = ?";
        try {
            $this->db->run($sql, [$job_id]);
            return true;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }

    /**
     * Creates a new job posting.
     * @param array $data Job data
     * @param int $admin_id ID of the admin creating the job
     * @return bool
     */
   
    // Placeholder for updateJob and deleteJob methods (to be implemented in Admin Panel phase)
}
