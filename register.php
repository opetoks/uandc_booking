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
    $data = sanitizeInput($_POST);
    
    // Validation
    if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['confirm_password'])) {
        $error = 'Please fill in all required fields.';
    } elseif ($data['password'] !== $data['confirm_password']) {
        $error = 'Passwords do not match.';
    } elseif (strlen($data['password']) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        if ($auth->register($data)) {
            // Log the user in immediately
            $auth->login($data['email'], $data['password']);
        
            // If a trip is pending, redirect to booking
            if (!empty($_SESSION['redirect_after_login'])) {
                $redirectUrl = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                redirect($redirectUrl);
            } elseif (isset($_SESSION['pending_trip_id'])) {
                $tripId = $_SESSION['pending_trip_id'];
                unset($_SESSION['pending_trip_id']);
                redirect("booking.php?trip_id=" . $tripId);
            } else {
                redirect('dashboard.php');
            }
        } else {
            $error = 'Email already exists or registration failed.';
        }
    }
}

$pageTitle = 'Register - U&C Wheels';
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

<main class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-7xl grid grid-cols-1 md:grid-cols-2 bg-white shadow-lg rounded-xl overflow-hidden">
        
        <!-- Left Image Section -->
        <div class="hidden md:block">
            <img src="assets/images/Whyus.png" alt="Register Banner" class="w-full h-full object-cover max-h-screen object-left">
        </div>

        <!-- Right Form Section -->
        <div class="px-8 py-12 md:py-16 md:px-12">
            <div class="max-w-md mx-auto">
                <!-- Centered Image -->
                <div class="flex justify-center mb-6">
                    <img src="assets/images/UClogo.jpg" alt="Admin Access" 
                        class="h-24 w-auto object-contain rounded">
                </div>


                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h1>
                    <p class="text-gray-600">Join U&C Wheels for easy booking</p>
                </div>

                <?php if ($error): ?>
                    <?php echo showAlert($error, 'error'); ?>
                <?php endif; ?>

                <?php if ($success): ?>
                    <?php echo showAlert($success, 'success'); ?>
                    <div class="text-center mt-4">
                        <a href="login.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200">
                            Go to Login
                        </a>
                    </div>
                <?php else: ?>

                <form method="POST" id="registerForm" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200"
                            placeholder="Enter your full name" value="<?php echo htmlspecialchars(isset($_POST['name']) ? $_POST['name'] : ''); ?>">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200"
                            placeholder="Enter your email" value="<?php echo htmlspecialchars(isset($_POST['email']) ? $_POST['email'] : ''); ?>">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200"
                            placeholder="Enter your phone number" value="<?php echo htmlspecialchars(isset($_POST['phone']) ? $_POST['phone'] : ''); ?>">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" id="password" name="password" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200"
                            placeholder="Enter your password">
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition duration-200"
                            placeholder="Confirm your password">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="terms" name="terms" required class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-700">
                            I agree to the <a href="#" class="text-primary-600 hover:text-primary-500">Terms of Service</a> and 
                            <a href="#" class="text-primary-600 hover:text-primary-500">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg font-medium transition duration-200">
                        Create Account
                    </button>
                </form>

                <?php endif; ?>

                <div class="mt-6 text-center">
                    <p class="text-gray-600">Already have an account? 
                        <a href="login.php" class="text-primary-600 hover:text-primary-500 font-medium">Sign in here</a>
                    </p>
                </div>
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
