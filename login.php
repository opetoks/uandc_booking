<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
$error = '';
$success = '';

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        if ($auth->login($email, $password)) {
            if (!empty($_SESSION['redirect_after_login'])) {
                $redirectUrl = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                redirect($redirectUrl);
            } elseif (isset($_SESSION['pending_trip_id'])) {
                $tripId = $_SESSION['pending_trip_id'];
                unset($_SESSION['pending_trip_id']);
                redirect("booking.php?trip_id=$tripId");
            } else {
                redirect('dashboard.php');
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login - U&C Wheels';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($pageTitle) && !empty($pageTitle) ? $pageTitle : 'U&amp;C Wheel Transport and Logistics'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            100: '#E0E7FF',
                            600: '#4F46E5',
                            700: '#4338CA',
                        },
                        success: {
                            600: '#10B981',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100 text-gray-900">

<main class="min-h-screen flex">
    <!-- Left: Full image -->
    <div class="w-1/2 hidden md:block">
        <img src="assets/images/login-side-img.png" alt="Login Visual" class="w-full h-full object-cover">
    </div>

    <!-- Right: Login form -->
    <div class="w-full md:w-1/2 flex items-center justify-center px-6 py-10 bg-gray-50">
        <div class="w-full max-w-sm bg-white p-6 rounded-xl shadow-lg">
            <!-- Centered Logo -->
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-md bg-white">
                    <img src="assets/images/UClogo.jpg" alt="U&C Logo" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Heading -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Welcome Back</h1>
                <p class="text-gray-600 text-sm">Sign in to your account to continue</p>
            </div>

            <!-- Alerts -->
            <?php if ($error): ?>
                <?php echo showAlert($error, 'error'); ?>
            <?php endif; ?>

            <?php if ($success): ?>
                <?php echo showAlert($success, 'success'); ?>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" id="loginForm" class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                           placeholder="Enter your email" value="<?php echo htmlspecialchars(isset($_POST['email']) ? $_POST['email'] : ''); ?>">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                           placeholder="Enter your password">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="h-4 w-4 text-primary-600 border-gray-300 rounded">
                        <span class="ml-2 text-gray-700">Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="text-primary-600 hover:text-primary-500">Forgot password?</a>
                </div>

                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg font-medium transition">
                    Sign In
                </button>
            </form>

            <div class="mt-4 text-center text-sm">
                <p class="text-gray-600">Don't have an account? 
                    <a href="register.php" class="text-primary-600 hover:text-primary-500 font-medium">Sign up here</a>
                </p>
            </div>
        </div>
    </div>
</main>


<footer>
    <p class="text-center text-gray-400">&copy; <?php echo date('Y'); ?> U&amp;C Wheels Transport and Logistics. All rights reserved.</p>
</footer>    
    <script src="assets/js/main.js"></script>
</body>
</html>
