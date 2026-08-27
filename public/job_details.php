<?php
require_once '../includes/config.php';
require_once '../includes/Auth.php';
require_once '../includes/JobManager.php';
require_once '../includes/ApplicationManager.php';

$auth = new Auth();
$job_manager = new JobManager();
$app_manager = new ApplicationManager();

$job_id = $_GET['id'] ?? 0;
$job = $job_manager->getJobById($job_id);

// Redirect if job not found
if (!$job) {
    header("Location: jobs.php");
    exit();
}

// Safe values to prevent warnings
$job_title = $job['title'] ?? 'No Title';
$job_company = $job['company'] ?? 'Unknown Company';
$job_company_info = $job['company_info'] ?? '';
$job_description = $job['description'] ?? '';
$job_requirements = $job['requirements'] ?? '';
$job_location = $job['location'] ?? 'Not specified';
$job_type = $job['type'] ?? 'Not specified';
$job_salary = $job['salary'] ?? 'Not specified';

// Convert requirements string to array
$job_requirements_array = explode("\n", $job_requirements);

// Handle application logic
$message = '';
$error = '';
$student_id = $auth->getCurrentUserId();
$applied = false;

if ($auth->isLoggedIn() && $auth->hasRole(ROLE_STUDENT)) {
    $check_applied = $app_manager->getStudentApplications($student_id);
    foreach ($check_applied as $app) {
        if ($app['job_id'] == $job_id) {
            $applied = true;
            break;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'apply') {
        if (!$applied) {
            require_once '../includes/CVManager.php';
            $cv_manager = new CVManager();
            $current_cv = $cv_manager->getCVByStudentId($student_id);

            if ($current_cv) {
                if ($app_manager->applyForJob($job_id, $student_id, $current_cv['file_path'])) {
                    $message = 'Application submitted successfully!';
                    $applied = true;
                } else {
                    $error = 'Failed to submit application.';
                }
            } else {
                $error = 'Please upload your CV before applying.';
            }
        } else {
            $error = 'You have already applied for this job.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($job_title); ?> - JobFinder</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary: #9c7b0dff;
    --secondary: #1E40AF;
    --background: #F9FAFB;
    --text-color: #111827;
}
.bg-primary { background-color: var(--primary); }
.bg-secondary { background-color: var(--secondary); }
.text-primary { color: var(--primary); }
.text-secondary { color: var(--secondary); }
.bg-background { background-color: var(--background); }
.text-text-color { color: var(--text-color); }
</style>
</head>
<body class="bg-background text-text-color font-sans">

<!-- Navigation -->
<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <img src="images/logo.png" alt="JobFinder Logo" class="h-10 w-10 object-contain">

            <a href="index.php" class="text-2xl font-bold text-primary">JobFinder</a>
            <div class="flex space-x-4">
                <a href="jobs.php" class="px-3 py-2 text-primary font-medium border-b-2 border-primary">Jobs</a>
                <a href="login.php" class="px-4 py-2 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition">Login</a>
                <a href="register.php" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">Register</a>
            </div>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <?php if ($message): ?>
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg"><?php echo htmlspecialchars($message); ?></div>
    <?php elseif ($error): ?>
        <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="lg:grid lg:grid-cols-3 lg:gap-8">
        <!-- Job Details -->
        <div class="lg:col-span-2 bg-white p-8 rounded-xl shadow-lg">
            <h1 class="text-4xl font-extrabold mb-2"><?php echo htmlspecialchars($job_title); ?></h1>
            <p class="text-xl text-primary font-medium mb-4"><?php echo htmlspecialchars($job_company); ?></p>
            
            <div class="flex space-x-6 text-gray-600 mb-6">
                <span><strong>Location:</strong> <?php echo htmlspecialchars($job_location); ?></span>
                <span><strong>Type:</strong> <?php echo htmlspecialchars($job_type); ?></span>
                <span><strong>Salary:</strong> <?php echo htmlspecialchars($job_salary); ?></span>
            </div>

            <h3 class="text-2xl font-bold mt-6 mb-2 border-b pb-2">Job Description</h3>
            <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($job_description)); ?></p>

            <h3 class="text-2xl font-bold mt-6 mb-2 border-b pb-2">Requirements</h3>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <?php foreach ($job_requirements_array as $req): ?>
                    <li><?php echo htmlspecialchars($req); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Apply / Company Info -->
        <aside class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg sticky top-8">
            <h3 class="text-xl font-bold mb-4 border-b pb-2">Apply for this Job</h3>
            <?php if ($auth->isLoggedIn() && $auth->hasRole(ROLE_STUDENT)): ?>
                <?php 
                    require_once '../includes/CVManager.php';
                    $cv_manager = new CVManager();
                    $current_cv = $cv_manager->getCVByStudentId($auth->getCurrentUserId());
                ?>
                <?php if ($applied): ?>
                    <button disabled class="w-full py-3 rounded-lg bg-gray-400 text-white font-semibold cursor-not-allowed">Already Applied</button>
                <?php elseif (!$current_cv): ?>
                    <a href="student/cv_manager.php" class="w-full block py-3 rounded-lg bg-yellow-500 text-white font-semibold text-center hover:bg-yellow-600 transition">Upload CV to Apply</a>
                <?php else: ?>
                    <form action="job_details.php?id=<?php echo $job_id; ?>" method="POST">
                        <input type="hidden" name="action" value="apply">
                        <button type="submit" class="w-full py-3 rounded-lg bg-primary text-white font-semibold hover:bg-secondary transition">Apply Now</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php" class="w-full block py-3 rounded-lg bg-primary text-white font-semibold text-center hover:bg-secondary transition">Login to Apply</a>
            <?php endif; ?>

            <h3 class="text-xl font-bold mt-6 mb-2 border-b pb-2">About <?php echo htmlspecialchars($job_company); ?></h3>
            <p class="text-gray-700 text-sm"><?php echo nl2br(htmlspecialchars($job_company_info)); ?></p>
        </aside>
    </div>
</main>

<footer class="bg-text-color py-8 mt-12">
    <div class="max-w-7xl mx-auto text-center text-gray-400 px-4 sm:px-6 lg:px-8">
        <p>&copy; <?php echo date("Y"); ?> JobFinder. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
