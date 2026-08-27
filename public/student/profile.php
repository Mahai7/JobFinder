<?php
require_once '../../includes/config.php';
require_once '../../includes/Auth.php';
require_once '../../includes/UserManager.php';

$auth = new Auth();
$user_manager = new UserManager();

// التحقق من تسجيل الدخول وصلاحية الطالب
if (!$auth->isLoggedIn() || !$auth->hasRole(ROLE_STUDENT)) {
    header('Location: ../login.php');
    exit();
}

$user_id = $auth->getCurrentUserId();
$user_data = $user_manager->getUserById($user_id);
$message = '';
$error = '';

// معالجة POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // تحديث الملف الشخصي
    if ($action === 'update_profile') {
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $major = trim($_POST['major'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($fullname) || empty($email)) {
            $error = 'Full name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else {
            if ($user_manager->updateUserProfile($user_id, $fullname, $email, $major, $phone)) {
                $message = 'Profile updated successfully!';
                $user_data = $user_manager->getUserById($user_id);
                $_SESSION['user_name'] = $fullname;
            } else {
                $error = 'Failed to update profile. Email might be in use.';
            }
        }
    }

    // تحديث كلمة المرور
    elseif ($action === 'update_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($new_password !== $confirm_password) {
            $error = 'New password and confirmation do not match.';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters long.';
        } elseif ($user_manager->updateUserPassword($user_id, $current_password, $new_password)) {
            $message = 'Password updated successfully!';
        } else {
            $error = 'Failed to update password. Current password might be incorrect.';
        }
    }

    // رفع الصورة الشخصية
    elseif ($action === 'upload_picture') {
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
            $fileName = $_FILES['profile_pic']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExt, $allowed)) {
                $newFileName = uniqid('profile_', true) . '.' . $fileExt;
                $uploadDir = __DIR__ . '/../../uploads/profiles/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $destPath = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    // حفظ اسم الصورة في قاعدة البيانات
                    if ($user_manager->updateProfilePicture($user_id, $newFileName)) {
                        $message = 'Profile picture updated successfully!';
                        $user_data['profile_pic'] = $newFileName;
                    } else {
                        $error = 'Failed to save profile picture in database.';
                    }
                } else {
                    $error = 'Failed to move uploaded file.';
                }
            } else {
                $error = 'Invalid file type. Only JPG, PNG, GIF allowed.';
            }
        } else {
            $error = 'No file uploaded or upload error.';
        }
    }
}

// إعادة تحميل بيانات المستخدم
$user_data = $user_manager->getUserById($user_id);
$profile_pic = $user_data['profile_pic'] ?? 'default.png';

$image_path = "/job_platform/public/uploads/profiles/" . $profile_pic;

// إذا الملف غير موجود فعلياً → استخدم default.png دائماً
if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $image_path)) {
    $image_path = "/job_platform/public/uploads/profiles/default.png";
}
$current_page = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - JobFinder</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

<div class="flex h-screen">
 <aside class="w-64 bg-white shadow-xl p-6 flex flex-col">
    <!-- صورة واسم المستخدم -->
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
        <a href="../logout.php" class="flex items-center p-3 rounded-lg text-red-600 hover:bg-red-50">Logout</a>
    </div>
</aside>
    <!-- Main Content -->
    <main class="flex-1 p-10 overflow-y-auto">
        <h1 class="text-3xl font-bold mb-8">My Profile</h1>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Picture -->
          

            <!-- Personal Info -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Personal Information</h2>
                <form action="profile.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="update_profile">
                    <div>
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" required class="mt-1 block w-full px-3 py-2 border rounded-md" value="<?php echo htmlspecialchars($user_data['fullname'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border rounded-md" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="major">Major/Field of Study</label>
                        <input type="text" id="major" name="major" required class="mt-1 block w-full px-3 py-2 border rounded-md" value="<?php echo htmlspecialchars($user_data['major'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" required class="mt-1 block w-full px-3 py-2 border rounded-md" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Save Changes</button>
                </form>
            </div>

            <!-- Update Password -->
            <div class="lg:col-span-3 bg-white p-6 rounded-xl shadow-lg">
                <h2 class="text-xl font-bold mb-4 border-b pb-2">Update Password</h2>
                <form action="profile.php" method="POST" class="space-y-4 max-w-lg">
                    <input type="hidden" name="action" value="update_password">
                    <div>
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required class="mt-1 block w-full px-3 py-2 border rounded-md">
                    </div>
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Change Password</button>
                </form>
            </div>
        </div>
    </main>
</div>

</body>
</html>
