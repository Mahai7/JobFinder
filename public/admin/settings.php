<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';

$auth = new Auth();

// Check if user is logged in and is an admin
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_ADMIN)) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

// Placeholder for settings logic (e.g., updating site name, contact email)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would save these to a 'settings' table
    $site_name = trim($_POST['site_name'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');

    if (empty($site_name) || empty($contact_email)) {
        $error = 'Site Name and Contact Email are required.';
    } else {
        // Placeholder for saving settings
        // Example: save_setting('site_name', $site_name);
        // Example: save_setting('contact_email', $contact_email);
        $message = 'Settings updated successfully! (Placeholder)';
    }
}

// Placeholder for fetching current settings
$current_settings = [
    'site_name' => 'JobFinder',
    'contact_email' => 'support@jobfinder.com',
];
$current_page = basename($_SERVER['PHP_SELF']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - Admin</title>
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
            <h1 class="text-3xl font-bold text-text-color mb-8">System Settings</h1>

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

            <div class="bg-white p-6 rounded-xl shadow-lg max-w-lg">
                <h2 class="text-xl font-bold text-text-color mb-4 border-b pb-2">General Settings</h2>
                
                <form action="settings.php" method="POST" class="space-y-4">
                    
                    <div>
                        <label for="site_name" class="block text-sm font-medium text-gray-700">Site Name</label>
                        <input type="text" name="site_name" id="site_name" value="<?php echo htmlspecialchars($current_settings['site_name']); ?>" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-gray-700">Contact Email</label>
                        <input type="email" name="contact_email" id="contact_email" value="<?php echo htmlspecialchars($current_settings['contact_email']); ?>" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-secondary transition duration-150">
                        Save Settings
                    </button>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
