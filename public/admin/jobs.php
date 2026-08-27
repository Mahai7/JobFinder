<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/JobManager.php';

$auth = new Auth();
$job_manager = new JobManager();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_ADMIN)) {
    header('Location: ../login.php');
    exit();
}

$admin_id = $auth->getCurrentUserId();
$message = '';
$error = '';

// Handle Job Creation/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $job_data = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'requirements' => trim($_POST['requirements'] ?? ''),
        'salary' => trim($_POST['salary'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'type' => trim($_POST['type'] ?? ''),
        'vacancies' => (int)($_POST['vacancies'] ?? 0),
        'company_logo' => null, // Placeholder for logo upload logic
    ];

    if (empty($job_data['title']) || empty($job_data['description']) || empty($job_data['location']) || empty($job_data['type'])) {
        $error = 'Please fill in all required fields.';
    } else {
        if ($action === 'create_job') {
            if ($job_manager->createJob($job_data, $admin_id)) {
                $message = 'Job posted successfully!';
            } else {
                $error = 'Failed to post job.';
            }
        } elseif ($action === 'update_job') {
            $job_id = (int)($_POST['job_id'] ?? 0);
            if ($job_manager->updateJob($job_id, $job_data)) {
                $message = 'Job updated successfully!';
            } else {
                $error = 'Failed to update job.';
            }
        }
    }
}

// Handle Job Deletion
if (isset($_GET['delete_id'])) {
    $job_id = (int)($_GET['delete_id'] ?? 0);
    if ($job_manager->deleteJob($job_id)) {
        $message = 'Job deleted successfully!';
        header('Location: jobs.php');
        exit();
    } else {
        $error = 'Failed to delete job.';
    }
}

$jobs = $job_manager->getAllJobs();
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management - Admin</title>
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
            <h1 class="text-3xl font-bold text-text-color mb-8">Job Management</h1>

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

            <!-- Add New Job Button -->
            <div class="mb-6 text-right">
                <button onclick="document.getElementById('jobModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-secondary transition duration-150 flex items-center ml-auto">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Post New Job
                </button>
                
            </div>

            <!-- Jobs Table -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold text-text-color mb-4">All Posted Jobs</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posted On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($jobs)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">No jobs posted yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($jobs as $job): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($job['title']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($job['location']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($job['type']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('Y-m-d', strtotime($job['created_at'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button onclick="editJob(<?php echo htmlspecialchars(json_encode($job)); ?>)" class="text-primary hover:text-secondary">Edit</button>
                                            <a href="jobs.php?delete_id=<?php echo $job['id']; ?>" onclick="return confirm('Are you sure you want to delete this job?');" class="text-red-600 hover:text-red-900">Delete</a>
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

  <!-- Job Modal (Add/Edit) -->
<div id="jobModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">Post New Job</h3>
            <form id="jobForm" method="POST" action="jobs.php" class="mt-4 space-y-4 text-left">
                <input type="hidden" name="action" id="jobAction" value="create_job">
                <input type="hidden" name="job_id" id="jobId">

                <!-- Job Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Job Title</label>
                    <input type="text" name="title" id="title" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Full Description</label>
                    <textarea name="description" id="description" rows="4" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                </div>

                <!-- Requirements -->
                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700">Required Skills/Requirements (One per line)</label>
                    <textarea name="requirements" id="requirements" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
                </div>

                <!-- Salary & Location -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="salary" class="block text-sm font-medium text-gray-700">Salary</label>
                        <input type="text" name="salary" id="salary" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                        <input type="text" name="location" id="location" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>

                <!-- Type & Company -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Job Type</label>
                        <select name="type" id="type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Internship">Internship</option>
                        </select>
                    </div>
                    <div>
                        <label for="company" class="block text-sm font-medium text-gray-700">Company</label>
                        <input type="text" name="company" id="company" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>

                <!-- Vacancies -->
                <div>
                    <label for="vacancies" class="block text-sm font-medium text-gray-700">Number of Vacancies</label>
                    <input type="number" name="vacancies" id="vacancies" value="1" min="1" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4 mt-6">
                    <!-- Save Button (Blue) -->
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition duration-150">
                        Save Job
                    </button>

                    <!-- Cancel Button (Gray) -->
                    <button type="button" onclick="document.getElementById('jobModal').classList.add('hidden')" class="flex-1 px-4 py-2 bg-gray-300 text-gray-800 font-semibold rounded-md hover:bg-gray-400 transition duration-150">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <script>
    function editJob(job) {
    document.getElementById('modalTitle').innerText = 'Edit Job';
    document.getElementById('jobAction').value = 'update_job';
    document.getElementById('jobId').value = job.id;
    document.getElementById('title').value = job.title;
    document.getElementById('description').value = job.description;
    document.getElementById('requirements').value = job.requirements ? job.requirements.replace(/<br\s*\/?>/gi, "\n") : '';
    document.getElementById('salary').value = job.salary;
    document.getElementById('location').value = job.location;
    document.getElementById('type').value = job.type;
    document.getElementById('company').value = job.company || '';
    document.getElementById('jobModal').classList.remove('hidden');
}

    </script>

</body>
</html>
