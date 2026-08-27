<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/ApplicationManager.php';
require_once '../../includes/UserManager.php';

$auth = new Auth();
$app_manager = new ApplicationManager();
$user_manager = new UserManager();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_ADMIN)) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

// Handle application status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $application_id = (int)($_POST['application_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    if (in_array($new_status, [STATUS_REVIEW, STATUS_ACCEPTED, STATUS_REJECTED])) {
        if ($app_manager->updateApplicationStatus($application_id, $new_status)) {
            $message = 'Application status updated successfully!';
        } else {
            $error = 'Failed to update application status.';
        }
    } else {
        $error = 'Invalid status selected.';
    }
}

// Fetch all applications with job and student details
$applications = $app_manager->getAllApplications();
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-background text-text-color font-sans">

    <div class="flex h-screen">
        <!-- Sidebar (Reused from dashboard.php) -->
        <aside class="w-64 bg-gray-900 shadow-xl p-6 flex flex-col">
            <img src="../images/logo.png" alt="JobFinder Logo" class="h-10 w-20 object-contain mb-6">

            <div class="text-2xl font-bold text-blue-400 mb-8">Admin Panel</div>

            <nav class="space-y-2 flex-grow">
                <a href="dashboard.php" class="flex items-center p-3 rounded-lg <?php echo ($current_page == 'dashboard.php') ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>

                <a href="jobs.php" class="flex items-center p-3 rounded-lg <?php echo ($current_page == 'jobs.php') ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.565 23.565 0 0112 15c-3.185 0-6.371-.566-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Job Management
                </a>

                <a href="applications.php" class="flex items-center p-3 rounded-lg <?php echo ($current_page == 'applications.php') ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path>
                    </svg>
                    Applications
                </a>

                <a href="students.php" class="flex items-center p-3 rounded-lg <?php echo ($current_page == 'students.php') ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20h-2m2 0h-2M12 18a6 6 0 100-12 6 6 0 000 12z"></path>
                    </svg>
                    Student Management
                </a>
                 <a href="settings.php" class="flex items-center p-3 rounded-lg <?php echo ($current_page == 'settings.php') ? 'bg-blue-600 text-white font-semibold' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20h-2m2 0h-2M12 18a6 6 0 100-12 6 6 0 000 12z"></path>
                    </svg>
                    Settings
                </a>
            </nav>

            <div class="mt-8">
                <a href="../logout.php" class="flex items-center p-3 rounded-lg text-red-400 hover:bg-gray-700 hover:text-red-300 transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7">
                        </path>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>


        <!-- Main Content -->
        <main class="flex-1 p-10 overflow-y-auto">
            <h1 class="text-3xl font-bold text-text-color mb-8">Applications Management</h1>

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

            <!-- Applications Table -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold text-text-color mb-4">All Job Applications</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No applications found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($app['job_title']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($app['student_name']); ?></td>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="<?php echo htmlspecialchars($app['cv_path']); ?>" target="_blank" class="text-primary hover:text-secondary">View CV</a>
                                            <button onclick="openStatusModal(<?php echo $app['id']; ?>, '<?php echo $app['status']; ?>')" class="text-blue-600 hover:text-blue-900">Update Status</button>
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

    <!-- Status Update Modal -->
    <div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Update Application Status</h3>
                <form id="statusForm" method="POST" action="applications.php" class="mt-4 space-y-4 text-left">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="application_id" id="modalApplicationId">

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">New Status</label>
                        <select name="status" id="modalStatus" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="<?php echo STATUS_REVIEW; ?>">Under review</option>
                            <option value="<?php echo STATUS_ACCEPTED; ?>">Accepted</option>
                            <option value="<?php echo STATUS_REJECTED; ?>">Rejected</option>
                        </select>
                    </div>
                    
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-primary">
                            Update
                        </button>
                        <button type="button" onclick="document.getElementById('statusModal').classList.add('hidden')" class="mt-3 px-4 py-2 bg-gray-200 text-gray-700 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openStatusModal(id, currentStatus) {
            document.getElementById('modalApplicationId').value = id;
            document.getElementById('modalStatus').value = currentStatus;
            document.getElementById('statusModal').classList.remove('hidden');
        }
    </script>

</body>
</html>
