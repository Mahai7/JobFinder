<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';

$auth = new Auth();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_ADMIN)) {
    header('Location: ../login.php');
    exit();
}

// Placeholder for fetching admin stats
$stats = [
    'students_count' => 45,
    'jobs_posted' => 12,
    'new_applications' => 8,
];

$user_name = $_SESSION['user_name'] ?? 'Admin';
$current_page = basename($_SERVER['PHP_SELF']);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - JobFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js for simple statistics chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
</head>
<body class="bg-background text-text-color font-sans">

    <div class="flex h-screen">
        <!-- Sidebar -->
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
            <header class="flex justify-between items-center mb-10">
                <h1 class="text-3xl font-bold text-text-color">Admin Dashboard</h1>
                <p class="text-gray-600">Welcome, <?php echo htmlspecialchars($user_name); ?></p>
            </header>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <!-- Card 1: Registered Students -->
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-primary">
                    <p class="text-sm font-medium text-gray-500">Registered Students</p>
                    <p class="text-3xl font-bold text-text-color mt-1"><?php echo $stats['students_count']; ?></p>
                </div>
                
                <!-- Card 2: Jobs Posted -->
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-secondary">
                    <p class="text-sm font-medium text-gray-500">Jobs Posted</p>
                    <p class="text-3xl font-bold text-text-color mt-1"><?php echo $stats['jobs_posted']; ?></p>
                </div>

                <!-- Card 3: New Applications -->
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500">New Applications</p>
                    <p class="text-3xl font-bold text-text-color mt-1"><?php echo $stats['new_applications']; ?></p>
                </div>
            </div>

            <!-- Simple Statistics Chart -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-10">
                <h2 class="text-xl font-bold text-text-color mb-4">Application Trends (Last 4 Weeks)</h2>
                <div class="h-80">
                    <canvas id="applicationsChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity Table Placeholder -->
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold text-text-color mb-4">Recent Job Applications</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Job Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applied On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Example Row -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Ahmed Al-Fahad</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Junior Web Developer</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Under review
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2025-11-19</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="applications.php?view=1" class="text-primary hover:text-secondary">Review</a>
                                </td>
                            </tr>
                            <!-- More rows would be fetched from DB -->
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-right">
                    <a href="applications.php" class="text-primary hover:text-secondary font-medium text-sm">View All Applications &rarr;</a>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('applicationsChart').getContext('2d');
        const applicationsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'New Applications',
                    data: [15, 22, 18, 25],
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
                    borderColor: '#2563EB',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>
