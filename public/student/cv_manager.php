<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/CVManager.php';

$auth = new Auth();
$cv_manager = new CVManager();

if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_STUDENT)) {
    header('Location: ../login.php');
    exit();
}

$student_id = $auth->getCurrentUserId();
$message = '';
$error = '';

// Upload CV
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_cv') {
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['cv_file']['tmp_name'];
        $file_name = $_FILES['cv_file']['name'];
        $file_size = $_FILES['cv_file']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_ext !== 'pdf') {
            $error = 'Only PDF files are allowed.';
        } elseif ($file_size > 5 * 1024 * 1024) {
            $error = 'File size must be less than 5MB.';
        } else {
            $new_file_name = $student_id . '_' . time() . '.' . $file_ext;
            $upload_path = CV_UPLOAD_DIR . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $upload_path)) {
                if ($cv_manager->uploadCV($student_id, $upload_path)) {
                    $message = 'CV uploaded successfully!';
                } else {
                    $error = 'Database error during CV upload.';
                    unlink($upload_path);
                }
            } else {
                $error = 'Error moving uploaded file.';
            }
        }
    } else {
        $error = 'Please select a file to upload.';
    }
}

// Delete CV
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_cv') {
    if ($cv_manager->deleteCV($student_id)) {
        $message = 'CV deleted successfully!';
    } else {
        $error = 'Failed to delete CV.';
    }
}

$current_cv = $cv_manager->getCVByStudentId($student_id);
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CV Manager - JobFinder</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">

<div class="flex flex-col lg:flex-row min-h-screen">
    <!-- Sidebar -->
    <aside class="w-full lg:w-64 bg-white shadow-xl p-6 flex flex-col">
            <img src="../images/logo.png" alt="JobFinder Logo" class="h-10 w-20 object-contain mb-6">

        <div class="text-2xl font-bold text-blue-600 mb-8 text-center lg:text-left">Student Panel</div>
        <nav class="space-y-2 flex-grow">
            <a href="dashboard.php" class="flex items-center p-3 rounded-lg transition <?php echo $current_page == 'dashboard.php' ? 'bg-blue-600 text-white' : 'hover:bg-blue-50'; ?>">
                Dashboard
            </a>
            <a href="profile.php" class="flex items-center p-3 rounded-lg transition <?php echo $current_page == 'profile.php' ? 'bg-blue-600 text-white' : 'hover:bg-blue-50'; ?>">
                Profile
            </a>
            <a href="cv_manager.php" class="flex items-center p-3 rounded-lg transition <?php echo $current_page == 'cv_manager.php' ? 'bg-blue-600 text-white' : 'hover:bg-blue-50'; ?>">
                CV Manager
            </a>
            <a href="my_applications.php" class="flex items-center p-3 rounded-lg transition <?php echo $current_page == 'my_applications.php' ? 'bg-blue-600 text-white' : 'hover:bg-blue-50'; ?>">
                My Applications
            </a>
            <a href="../jobs.php" class="flex items-center p-3 rounded-lg transition <?php echo $current_page == 'jobs.php' ? 'bg-blue-600 text-white' : 'hover:bg-blue-50'; ?>">
                Available Jobs
            </a>
        </nav>

        <div class="mt-auto">
            <a href="../logout.php" class="flex items-center p-3 rounded-lg text-red-600 hover:bg-red-50 transition">Logout</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">CV Manager</h1>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-xl shadow-lg max-w-3xl mx-auto">
            <h2 class="text-xl font-bold mb-4 border-b pb-2">Upload / Update CV (PDF only, Max 5MB)</h2>
            <form action="cv_manager.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="upload_cv">
                <div>
                    <label for="cv_file" class="block text-sm font-medium text-gray-700">Select CV File</label>
                    <input type="file" id="cv_file" name="cv_file" accept="application/pdf" required
                           class="mt-1 block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                  file:text-sm file:font-semibold file:bg-blue-600 file:text-white
                                  hover:file:bg-blue-700">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                    <?php echo $current_cv ? 'Replace CV' : 'Upload CV'; ?>
                </button>
            </form>

            <h2 class="text-xl font-bold mt-8 mb-4 border-b pb-2">Current CV Status</h2>
            <?php if ($current_cv): ?>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 border border-green-200 bg-green-50 rounded-lg space-y-2 sm:space-y-0">
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                        </svg>
                        <p class="text-gray-700 font-medium"><?php echo basename($current_cv['file_path']); ?> <span class="text-gray-500 text-sm">(Uploaded on <?php echo date('Y-m-d', strtotime($current_cv['uploaded_at'])); ?>)</span></p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="<?php echo $current_cv['file_path']; ?>" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">Preview</a>
                        <form action="cv_manager.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your CV?');">
                            <input type="hidden" name="action" value="delete_cv">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="p-4 border border-red-200 bg-red-50 rounded-lg text-center">
                    <p class="text-red-700 font-medium">No CV uploaded yet. Please upload your CV to apply for jobs.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
