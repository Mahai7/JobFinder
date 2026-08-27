    <?php
    session_start();

    require_once __DIR__ . '/../includes/DB.php';

    // ✅ الطريقة الصحيحة
    $db = DB::getInstance();  

    // الحصول على PDO إذا تحتاجه مباشرة
    $conn = $db->getConnection();
    // البحث (إن وجد)
    $search = $_GET['search'] ?? '';

    // جلب أحدث 3 وظائف للعرض كـ "Featured"
    $sql = "SELECT j.id, j.title, j.location, j.type, j.salary, u.fullname AS company_name 
            FROM jobs j 
            JOIN users u ON j.created_by=u.id";

    if (!empty($search)) {
        $search_safe = $conn->real_escape_string($search);
        $sql .= " WHERE j.title LIKE '%$search_safe%' OR j.description LIKE '%$search_safe%'";
    }

    $sql .= " ORDER BY j.created_at DESC LIMIT 3";

    $stmt = $conn->query($sql);
    $featured_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC); // ✅ صحيح

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Job Easily - Student Job Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- <style>
    :root {
      --primary: #2563EB;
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
    </style> -->

    <style>
:root {
  --primary: #ab964fff;       /* أزرق داكن */
  --secondary: #A6784F;     /* بني/ذهبي متوسط */
  --background: #F3E8DD;    /* خلفية فاتحة دافئة */
  --text-color: #1E1E1E;    /* نص داكن */
}

.bg-primary { background-color: var(--primary) !important; }
.bg-secondary { background-color: var(--secondary) !important; }
.bg-background { background-color: var(--background) !important; }

.text-primary { color: var(--primary) !important; }
.text-secondary { color: var(--secondary) !important; }
.text-text-color { color: var(--text-color) !important; }

/* تحديث أزرار الهور hover */
button, .btn, a.btn {
  transition: background-color 0.3s, color 0.3s;
}

button:hover, .btn:hover, a.btn:hover {
  background-color: var(--secondary) !important;
  color: white !important;
}

/* تحديث الروابط عند hover */
a:hover {
  color: var(--secondary) !important;
}

/* تحديث خلفيات البطاقات */
.card, .bg-white {
  background-color: white !important;
  border: 1px solid #E5E5E5;
  transition: box-shadow 0.3s;
}

.card:hover, .bg-white:hover {
  box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

/* Hero section background */
header.bg-white {
  background-color: white !important;
}

/* Footer */
footer {
  background-color: var(--text-color) !important;
  color: #D1D5DB; /* نص رمادي فاتح للوضوح */
}

footer a:hover {
  color: white !important;
}

/* Background section for introduction */
section[style] {
  background-color: var(--secondary) !important;
}

/* Text in section */
section[style] p, section[style] h2 {
  color: white !important;
}
</style>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    </head>
    <body class="bg-background text-text-color font-sans">

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-2">
            <!-- شعار + اسم الموقع -->
            <a href="index.php" class="flex items-center space-x-2">
              <img src="images/logo.png" alt="JobFinder Logo" class="h-10 w-10 object-contain">
              <span class="text-2xl font-bold text-primary">JobFinder</span>
            </a>
          </div>
          <div class="flex items-center space-x-4">
            <a href="jobs.php" class="text-gray-600 hover:text-primary transition duration-150">Available Jobs</a>
            <a href="login.php" class="px-4 py-2 border border-primary text-primary rounded-lg hover:bg-primary hover:text-white transition duration-150">Login</a>
            <a href="register.php" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-secondary transition duration-150">Register</a>
          </div>
        </div>
      </div>
    </nav>

    <section class="py-16" style="background-color: #A6784F;">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- العنوان -->
        <h2 class="text-4xl font-bold text-white mb-8 text-center">Welcome to the Hafer Al-Batin Localization Portal</h2>
        
        <!-- فقرة المقدمة -->
        <div class="max-w-3xl mx-auto mb-12">
          <p class="text-lg text-white font-medium text-center">
            The Localization Portal of the Hafer Al-Batin Chamber aims to enable establishments to add vacant positions according to their needs and to view registered resumes in order to attract and employ qualified national talent. 
            It also provides graduates and job seekers the opportunity to create their resumes and search through the portal for available job opportunities.
          </p>
        </div>
        
        <!-- زر دعوة للعمل -->
        <div class="text-center">
          <a href="jobs.php" class="inline-block bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-secondary transition duration-150 shadow-lg">
            Browse All Jobs
          </a>
        </div>
        
      </div>
    </section>



    <!-- Hero Section -->
    <header class="bg-white py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-extrabold text-text-color mb-4">Find Your Job Easily</h1>
        <p class="text-xl text-gray-600 mb-8">Connect with top companies and launch your career. Apply in seconds with your pre-uploaded CV.</p>
        
        <!-- Quick Job Search -->
        <form action="index.php" method="GET" class="max-w-3xl mx-auto flex bg-white p-2 rounded-xl shadow-lg">
          <input type="text" name="search" placeholder="Search by job title or keyword..." class="flex-grow p-3 rounded-l-lg focus:outline-none border border-gray-200" value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit" class="bg-primary text-white px-6 py-3 rounded-r-xl font-semibold hover:bg-secondary transition duration-150">Search</button>
        </form>
      </div>
    </header>

    <!-- Featured Jobs Section -->
    <section class="py-16 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-text-color mb-8 text-center">ِApplications and Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
          <?php if (count($featured_jobs) > 0): ?>
            <?php foreach ($featured_jobs as $job): ?>
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100">
              <h3 class="text-xl font-semibold text-text-color mb-2"><?php echo htmlspecialchars($job['title']); ?></h3>
              <p class="text-primary font-medium mb-2"><?php echo htmlspecialchars($job['company_name']); ?></p>
              <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($job['type']); ?> | <?php echo htmlspecialchars($job['salary']); ?></p>
              <p class="text-gray-500 text-sm mb-3"><?php echo htmlspecialchars($job['location']); ?></p>
              <a href="job_details.php?id=<?php echo $job['id']; ?>" class="inline-block text-primary hover:text-secondary font-semibold transition duration-150">View Details &rarr;</a>
            </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-center text-gray-500 col-span-3">No jobs found.</p>
          <?php endif; ?>
        </div>
        <div class="text-center">
          <a href="jobs.php" class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-secondary transition duration-150 shadow-md">Browse All Jobs</a>
        </div>
      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-16 bg-background">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-text-color mb-12 text-center">Why Choose JobFinder?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
          <div class="bg-white p-6 rounded-xl shadow-lg">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-text-color mb-2">Verified Jobs</h3>
            <p class="text-gray-600">All job postings are verified to ensure quality and legitimacy.</p>
          </div>
          <div class="bg-white p-6 rounded-xl shadow-lg">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-text-color mb-2">Fast Application</h3>
            <p class="text-gray-600">Apply to jobs in seconds with your pre-uploaded CV.</p>
          </div>
          <div class="bg-white p-6 rounded-xl shadow-lg">
            <svg class="w-12 h-12 text-primary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2-3 .895-3 2 1.343 2 3 2m0-8V3m0 18v-7"></path>
            </svg>
            <h3 class="text-xl font-semibold text-text-color mb-2">Career Resources</h3>
            <p class="text-gray-600">Access guides and tips to boost your job search success.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-text-color py-8 mt-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-400">
        <p>&copy; <?php echo date("Y"); ?> JobFinder. All rights reserved.</p>
        <div class="mt-2 space-x-4">
          <a href="#" class="hover:text-white transition duration-150">Privacy Policy</a>
          <a href="#" class="hover:text-white transition duration-150">Terms of Service</a>
        </div>
      </div>
    </footer>

    </body>
    </html>