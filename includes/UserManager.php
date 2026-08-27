<?php
require_once __DIR__ . '/config.php';

class UserManager {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    /**
     * Gets user data by ID.
     * @param int $user_id
     * @return array|false
     */
    public function getUserById($user_id) {
        $sql = "SELECT id, fullname, email, role, phone, major, created_at FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$user_id]);
    }

    /**
     * Updates user profile information.
     * @param int $user_id
     * @param string $fullname
     * @param string $email
     * @param string $major
     * @param string $phone
     * @return bool
     */
    public function updateUserProfile($user_id, $fullname, $email, $major, $phone) {
        // Check if new email is already in use by another user
        $check_sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        if ($this->db->fetch($check_sql, [$email, $user_id])) {
            return false; // Email conflict
        }

        $sql = "UPDATE users SET fullname = ?, email = ?, major = ?, phone = ? WHERE id = ?";
        $params = [$fullname, $email, $major, $phone, $user_id];

        try {
            $this->db->run($sql, $params);
            return true;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }

  public function updateProfilePicture($user_id, $filename) {
    $sql = "UPDATE users SET profile_pic = ? WHERE id = ?";
    try {
        $this->db->run($sql, [$filename, $user_id]);
        return true;
    } catch (Exception $e) {
        // يمكن تسجيل الخطأ هنا
        return false;
    }
}



    /**
     * Updates user password.
     * @param int $user_id
     * @param string $current_password
     * @param string $new_password
     * @return bool
     */
    public function updateUserPassword($user_id, $current_password, $new_password) {
        // 1. Verify current password
        $user_sql = "SELECT password FROM users WHERE id = ?";
        $user = $this->db->fetch($user_sql, [$user_id]);

        if (!$user || !password_verify($current_password, $user['password'])) {
            return false; // Current password incorrect
        }

        // 2. Hash and update new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE users SET password = ? WHERE id = ?";
        
        try {
            $this->db->run($update_sql, [$hashed_password, $user_id]);
            return true;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }

    /**
     * Gets all students.
     * @return array
     */
    public function getAllStudents() {
        $sql = "SELECT id, fullname, email, major, created_at FROM users WHERE role = ?";
        return $this->db->fetchAll($sql, [ROLE_STUDENT]);
    }

    /**
     * Deletes a user (student) and all related data (CV, applications).
     * @param int $user_id
     * @return bool
     */
    public function deleteUser($user_id) {
        try {
            // 1. Delete CV file and record
            require_once 'CVManager.php';
            $cv_manager = new CVManager();
            $cv_manager->deleteCV($user_id); // Handles file deletion internally

            // 2. Delete applications
            $sql_app = "DELETE FROM applications WHERE student_id = ?";
            $this->db->run($sql_app, [$user_id]);

            // 3. Delete user
            $sql_user = "DELETE FROM users WHERE id = ? AND role = ?";
            $stmt = $this->db->run($sql_user, [$user_id, ROLE_STUDENT]);
            
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }
}
