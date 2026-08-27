<?php
require_once '../includes/config.php';
require_once '../includes/Auth.php';

$auth = new Auth();
$error = '';
$success = '';

if (isset($_GET['registered']) && $_GET['registered'] == 'true') {
    $success = 'Registration successful! Please log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? ROLE_STUDENT;

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        if ($auth->login($email, $password, $role)) {
            // Successful login, redirect to dashboard
            if ($role === ROLE_STUDENT) {
                header('Location: student/dashboard.php');
            } else {
                header('Location: admin/dashboard.php');
            }
            exit();
        } else {
            $error = 'Invalid credentials or role mismatch.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JobFinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary: #9c7b0dff;
        /* --secondary: #1E40AF; */
        --background: #F3E8DD;
        --text-color: #111827;
        --secondary: #A6784F; 
    }
    .bg-primary { background-color: var(--primary); }
    .bg-secondary { background-color: var(--secondary); }
    .text-primary { color: var(--primary); }
    .text-secondary { color: var(--secondary); }
    .bg-background { background-color: var(--background) !important; }
    .text-text-color { color: var(--text-color); }
    </style>
</head>
<body class="bg-background text-text-color font-sans flex items-center justify-center min-h-screen">

  <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-2xl relative flex flex-col items-center">
    
    <!-- الشعار يطفو فوق أعلى الصندوق وفي منتصفه -->
    <img src="images/logo.png" alt="JobFinder Logo" class="h-20 w-20 object-contain absolute -top-5 left-1/2 transform -translate-x-1/2">

    <!-- عنوان تسجيل الدخول -->
    <h2 class="text-3xl font-bold text-center text-primary mb-6 mt-4">Login to JobFinder</h2>

    <!-- رسائل النجاح أو الخطأ -->
    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <!-- نموذج تسجيل الدخول -->
    <form action="login.php" method="POST" class="w-full space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-gray-700">Login As</label>
            <select id="role" name="role" class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary">
                <option value="<?php echo ROLE_STUDENT; ?>">Student</option>
                <option value="<?php echo ROLE_ADMIN; ?>">Admin/Employee</option>
            </select>
        </div>
        
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Don't have an account? 
        <a href="register.php" class="font-medium text-primary hover:text-secondary">Register here</a>
    </p>
    
  </div>

</body>

</html>
