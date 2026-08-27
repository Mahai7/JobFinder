<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/ApplicationManager.php';
require_once '../../includes/JobManager.php';

$auth = new Auth();

// Check if user is logged in and is a student
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_STUDENT)) {
    header('Location: ../login.php');
    exit();
}

$student_id = $auth->getCurrentUserId();
$user_name = $_SESSION['user_name'] ?? 'Student';

$app_manager = new ApplicationManager();
$job_manager = new JobManager();

// Get total applications count
$stats = [
    'applications_count' => $app_manager->getStudentApplicationCount($student_id),
    'last_update' => $auth->getCurrentUser()['updated_at'] ?? 'N/A',
];

// Get latest 5 applications
$recent_applications = $app_manager->getStudentApplications($student_id, 5); 
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - JobFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-xl p-6 flex flex-col">
        <img src="../images/logo.png" alt="JobFinder Logo" class="h-10 w-20 object-contain mb-6">

        <div class="text-2xl font-bold text-blue-600 mb-8">Student Panel</div>
       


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
    <main class="flex-1 p-10 overflow-y-auto">
        <header class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
        </header>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-600">
                <p class="text-sm text-gray-500">Total Applications</p>
                <p class="text-3xl font-bold mt-1"><?php echo $stats['applications_count']; ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-600">
                <p class="text-sm text-gray-500">Last Profile Update</p>
                <p class="text-3xl font-bold mt-1"><?php echo htmlspecialchars($stats['last_update']); ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500 flex flex-col justify-between">
                <p class="text-sm text-gray-500">Explore Opportunities</p>
                <a href="../jobs.php" class="text-xl font-bold text-green-500 hover:text-green-600 mt-1 transition">View All Jobs &rarr;</a>
            </div>
        </div>

        <!-- Recent Applications Table -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold mb-4">Recent Applications</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied On</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($recent_applications)): ?>
                            <?php foreach ($recent_applications as $app): 
                                $job = $job_manager->getJobById($app['job_id']);
                            ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium"><?php echo htmlspecialchars($job['title'] ?? 'N/A'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo htmlspecialchars($job['company'] ?? 'N/A'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs font-semibold rounded-full <?php echo $app['status']=='Accepted'?'bg-green-100 text-green-800':($app['status']=='Rejected'?'bg-red-100 text-red-800':'bg-yellow-100 text-yellow-800'); ?>">
                                            <?php echo htmlspecialchars($app['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?php echo htmlspecialchars(date('Y-m-d', strtotime($app['applied_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">No recent applications found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-right">
                <a href="my_applications.php" class="text-blue-600 hover:text-blue-700 font-medium text-sm">View All Applications &rarr;</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>
