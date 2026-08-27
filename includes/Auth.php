<?php
require_once 'DB.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    /**
     * Registers a new student user.
     * @param string $fullname
     * @param string $email
     * @param string $password
     * @param string $major
     * @param string $phone
     * @return bool
     */
    public function registerStudent($fullname, $email, $password, $major, $phone) {
        // Check if user already exists
        if ($this->getUserByEmail($email)) {
            return false; // User already exists
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (fullname, email, password, role, major, phone) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [$fullname, $email, $hashed_password, ROLE_STUDENT, $major, $phone];

        try {
            $this->db->run($sql, $params);
            return true;
        } catch (Exception $e) {
            // Log error
            return false;
        }
    }

    /**
     * Logs in a user (student or admin).
     * @param string $email
     * @param string $password
     * @param string $role
     * @return bool
     */
    public function login($email, $password, $role) {
        $user = $this->getUserByEmail($email);

        if ($user && password_verify($password, $user['password']) && $user['role'] === $role) {
            // Successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['fullname'];
            return true;
        }

        return false;
    }

    /**
     * Logs out the current user.
     */
    public function logout() {
        session_unset();
        session_destroy();
    }

    /**
     * Checks if a user is logged in.
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Checks if the logged-in user has the specified role.
     * @param string $role
     * @return bool
     */
    public function hasRole($role) {
        return $this->isLoggedIn() && $_SESSION['user_role'] === $role;
    }

    /**
     * Gets user data by email.
     * @param string $email
     * @return array|false
     */
    private function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }

    /**
     * Gets the current logged-in user's ID.
     * @return int|null
     */
    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    public function getCurrentUser() {
    if ($this->isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'fullname' => $_SESSION['user_name'] ?? null,
            'email' => $_SESSION['user_email'] ?? null,
            'role' => $_SESSION['user_role'] ?? null
        ];
    }
    return null;
}

}
