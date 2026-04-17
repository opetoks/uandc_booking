<?php
// Start session and define basic page setup
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php isset($pageTitle) ? $pageTitle : 'U&C Wheel Transport and Logitics'; ?></title>
    <link rel="icon" type="image/png" href="assets/images/UClogo.jpg" />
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
<!-- Header -->
<header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <img src="assets/images/UClogo.jpg" alt="Logo" class="h-10 w-20">
                <span class="text-xl font-bold text-blue-700">U&C Wheels Ltd</span>
            </div>

            <!-- Nav Menu -->
            <nav class="hidden md:flex space-x-6">
                <a href="index.php" class="hover:text-blue-600">Home</a>
                <a href="search" class="hover:text-blue-600">Book a Ride</a>
                <a href="https://dispatch.uandcwheels.com" class="hover:text-blue-600"> Request Delivery</a>
                <a href="bookings" class="hover:text-blue-600">My Bookings</a>
                <a href="#contact" class="hover:text-blue-600">Contact</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                <?php if (!isset($_SESSION['logged_in'])): ?>
                    <a href="login.php" class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Login</a>
                    <a href="register" class="px-4 py-2 text-sm border border-blue-600 text-blue-600 rounded hover:bg-blue-50">Register</a>
                <?php else: ?>
                    <span class="text-sm">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="logout" class="px-4 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700">Logout</a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-toggle" class="focus:outline-none">
                    <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden px-4 pb-4 space-y-2">
        <a href="index.php" class="block hover:text-blue-600">Home</a>
        <a href="booking.php" class="block hover:text-blue-600">Book a Ride</a>
        <a href="bookings.php" class="block hover:text-blue-600">My Bookings</a>
        <a href="contact.php" class="block hover:text-blue-600">Contact</a>

        <?php if (!isset($_SESSION['user'])): ?>
            <a href="login.php" class="block mt-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Login</a>
            <a href="register.php" class="block mt-2 px-4 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50">Register</a>
        <?php else: ?>
            <span class="block mt-2">Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
            <a href="logout.php" class="block mt-2 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Logout</a>
        <?php endif; ?>
    </div>
</header>



<!-- JavaScript to toggle mobile menu -->
<script>
    document.getElementById('mobile-menu-toggle').addEventListener('click', function () {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
