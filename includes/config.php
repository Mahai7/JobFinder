<?php
// ===============================
// Job Platform - MySQL Config
// ===============================

// Display errors during development (يمكنك إيقافه في الإنتاج)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===============================
// MySQL Database Settings
// ===============================
define('DB_HOST', 'localhost');        // عادة localhost
define('DB_NAME', 'job_platform');     // اسم قاعدة البيانات
define('DB_USER', 'root');             // اسم المستخدم
define('DB_PASSWORD', '');             // كلمة المرور
define('DB_CHARSET', 'utf8mb4');       // الترميز

// ===============================
// Application Settings
// ===============================
define('SITE_NAME', 'JobFinder');
define('BASE_URL', 'http://localhost:8000'); // عدلها حسب رابط موقعك

// Roles
define('ROLE_STUDENT', 'student');
define('ROLE_ADMIN', 'admin');

// Application Statuses
define('STATUS_REVIEW', 'Under review');
define('STATUS_ACCEPTED', 'Accepted');
define('STATUS_REJECTED', 'Rejected');

// Upload directories
define('CV_UPLOAD_DIR', __DIR__ . '/../uploads/cvs/');
define('LOGO_UPLOAD_DIR', __DIR__ . '/../uploads/logos/');

// ===============================
// Start Session
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// Create Upload directories if missing
// ===============================
if (!is_dir(CV_UPLOAD_DIR)) {
    mkdir(CV_UPLOAD_DIR, 0777, true);
}

if (!is_dir(LOGO_UPLOAD_DIR)) {
    mkdir(LOGO_UPLOAD_DIR, 0777, true);
}

// ===============================
// Create PDO MySQL Connection
// ===============================
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
?>