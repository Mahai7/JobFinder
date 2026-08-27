<?php
require_once '../includes/config.php';
require_once '../includes/JobManager.php';

$job_manager = new JobManager();

// Get filter parameters
$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$location = $_GET['location'] ?? '';

// Build filters array
$filters = [];
if (!empty($search)) $filters['search'] = $search;
if (!empty($type)) $filters['type'] = $type;
if (!empty($location)) $filters['location'] = $location;

// Fetch jobs from DB based on filters
$all_jobs = $job_manager->getAllJobs($filters);

// Define options for filters
$job_types = ['Full-time', 'Part-time', 'Internship'];
$locations = ['Riyadh', 'Jeddah', 'Dammam', 'Khobar'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Jobs - JobFinder</title>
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
      <div class="space-x-4">
        <a href="login.php" class="px-4 py-2 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition">Login</a>
        <a href="register.php" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition">Register</a>
      </div>
    </div>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
  <h1 class="text-4xl font-extrabold mb-8">Available Jobs</h1>

  <div class="lg:grid lg:grid-cols-4 lg:gap-8">
    <!-- Filters Sidebar -->
    <aside class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg mb-8 lg:mb-0">
      <h2 class="text-xl font-bold mb-4 border-b pb-2">Filter Jobs</h2>
      <form action="jobs.php" method="GET" class="space-y-4">
        <div>
          <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Keyword</label>
          <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search jobs..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
        </div>
        <div>
          <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Job Type</label>
          <select id="type" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
            <option value="">All Types</option>
            <?php foreach ($job_types as $job_type): ?>
              <option value="<?php echo $job_type; ?>" <?php echo ($type === $job_type) ? 'selected' : ''; ?>><?php echo $job_type; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label for="location" class="block text-sm font-medium text-gray-700 mb-1">City</label>
          <select id="location" name="location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-primary focus:border-primary">
            <option value="">All Cities</option>
            <?php foreach ($locations as $loc): ?>
              <option value="<?php echo $loc; ?>" <?php echo ($location === $loc) ? 'selected' : ''; ?>><?php echo $loc; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="w-full bg-primary text-white py-2 rounded-md font-semibold hover:bg-secondary transition">Apply Filters</button>
      </form>
    </aside>

    <!-- Job Listings -->
    <section class="lg:col-span-3 space-y-6">
      <?php if (empty($all_jobs)): ?>
        <div class="bg-white p-6 rounded-xl shadow-lg text-center text-gray-500">
          No jobs found matching your criteria.
        </div>
      <?php else: ?>
        <?php foreach ($all_jobs as $job): ?>
          <?php
            $job_title = $job['title'] ?? 'No Title';
            $job_company = $job['company'] ?? 'Unknown Company';
            $job_short_desc = $job['short_desc'] ?? '';
            $job_location = $job['location'] ?? 'Not specified';
            $job_type = $job['type'] ?? 'Not specified';
            $job_id_safe = $job['id'] ?? 0;
          ?>
          <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100 flex justify-between items-start">
            <div>
              <h2 class="text-2xl font-bold mb-1"><?php echo htmlspecialchars($job_title); ?></h2>
              <p class="text-lg text-primary font-medium mb-2"><?php echo htmlspecialchars($job_company); ?></p>
              <p class="text-gray-600 mb-3"><?php echo htmlspecialchars($job_short_desc); ?></p>
              <div class="flex space-x-4 text-sm text-gray-500">
                <span class="flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                  <?php echo htmlspecialchars($job_location); ?>
                </span>
                <span class="flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <?php echo htmlspecialchars($job_type); ?>
                </span>
              </div>
            </div>
            <a href="job_details.php?id=<?php echo $job_id_safe; ?>" class="bg-primary text-white px-4 py-2 rounded-lg font-semibold hover:bg-secondary transition whitespace-nowrap">View Details</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </div>
</main>

<!-- Footer -->
<footer class="bg-text-color py-8 mt-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-400">
    <p>&copy; <?php echo date("Y"); ?> JobFinder. All rights reserved.</p>
    <div class="mt-2 space-x-4">
      <a href="#" class="hover:text-white transition">Privacy Policy</a>
      <a href="#" class="hover:text-white transition">Terms of Service</a>
    </div>
  </div>
</footer>

</body>
</html>
