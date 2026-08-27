<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/ApplicationManager.php';

$auth = new Auth();
$app_manager = new ApplicationManager();

// Check if user is logged in and is a student
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_STUDENT)) {
    header('Location: ../login.php');
    exit();
}

$student_id = $auth->getCurrentUserId();
$message = '';
$error = '';

// Handle application cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_application') {
    $application_id = $_POST['application_id'] ?? 0;
    if ($app_manager->cancelApplication($application_id, $student_id)) {
        $message = 'Application successfully cancelled.';
    } else {
        $error = 'Failed to cancel application. Only applications "Under review" can be cancelled.';
    }
}

$applications = $app_manager->getStudentApplications($student_id);
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - JobFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-background text-text-color font-sans">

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
            <h1 class="text-3xl font-bold text-text-color mb-8">My Job Applications</h1>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">You have not applied for any jobs yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($app['title']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($app['company'] ?? 'N/A'); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('Y-m-d', strtotime($app['applied_at'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                                $status_class = 'bg-gray-100 text-gray-800';
                                                if ($app['status'] === STATUS_ACCEPTED) {
                                                    $status_class = 'bg-green-100 text-green-800';
                                                } elseif ($app['status'] === STATUS_REJECTED) {
                                                    $status_class = 'bg-red-100 text-red-800';
                                                } elseif ($app['status'] === STATUS_REVIEW) {
                                                    $status_class = 'bg-yellow-100 text-yellow-800';
                                                }
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_class; ?>">
                                                <?php echo htmlspecialchars($app['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <?php if ($app['status'] === STATUS_REVIEW): ?>
                                                <form method="POST" action="my_applications.php" onsubmit="return confirm('Are you sure you want to cancel this application?');">
                                                    <input type="hidden" name="action" value="cancel_application">
                                                    <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Cancel</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-gray-400">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
