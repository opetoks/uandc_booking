<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    redirect('login.php');
}

$user = $auth->getCurrentUser();
$recentBookings = $bookingSystem->getUserBookings($user['id']);
$recentBookings = array_slice($recentBookings, 0, 5); // Get last 5 bookings

$pageTitle = 'Dashboard - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Welcome Section -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome back, <?php echo $user['name']; ?>!</h1>
                <p class="text-gray-600">Manage your bookings and plan your next trip</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                    Book New Trip
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo count($bookingSystem->getUserBookings($user['id'])); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Bookings</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php 
                        $activeBookings = array_filter($bookingSystem->getUserBookings($user['id']), function($booking) {
                            return $booking['status'] === 'confirmed';
                        });
                        echo count($activeBookings);
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 fade-in">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Cities Visited</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php 
                        $allBookings = $bookingSystem->getUserBookings($user['id']);
                        $cities = [];
                        foreach ($allBookings as $booking) {
                            $cities[] = $booking['departure_location'];
                            $cities[] = $booking['arrival_location'];
                        }
                        echo count(array_unique($cities));
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="search.php" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-200 fade-in">
            <div class="text-center">
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">Search Trips</h3>
                <p class="text-sm text-gray-600 mt-1">Find available trips</p>
            </div>
        </a>

        <a href="bookings.php" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-200 fade-in">
            <div class="text-center">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">My Bookings</h3>
                <p class="text-sm text-gray-600 mt-1">View all bookings</p>
            </div>
        </a>

        <a href="track.php" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-200 fade-in">
            <div class="text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">Track Booking</h3>
                <p class="text-sm text-gray-600 mt-1">Track by reference</p>
            </div>
        </a>

        <a href="profile.php" class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-200 fade-in">
            <div class="text-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-900">Profile</h3>
                <p class="text-sm text-gray-600 mt-1">Update your info</p>
            </div>
        </a>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-xl shadow-lg p-8 fade-in">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-900">Recent Bookings</h2>
            <a href="bookings.php" class="text-primary-600 hover:text-primary-500 font-medium">View All</a>
        </div>

        <?php if (empty($recentBookings)): ?>
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Bookings Yet</h3>
                <p class="text-gray-600 mb-4">You haven't made any bookings yet.</p>
                <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200">
                    Book Your First Trip
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($recentBookings as $booking): ?>
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-4 mb-2">
                                    <h4 class="font-semibold text-gray-900">
                                        <?php echo $booking['departure_location']; ?> &rarr; <?php echo $booking['arrival_location']; ?>
                                    </h4>
                                    <span class="px-2 py-1 rounded text-xs font-medium <?php 
                                        echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                            ($booking['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); 
                                    ?>">
                                        <?php echo strtoupper($booking['status']); ?>
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 text-sm text-gray-600">
                                    <div><span class="font-medium">Reference:</span> <?php echo $booking['booking_reference']; ?></div>
                                    <div><span class="font-medium">Seat:</span> <?php echo $booking['seat_number']; ?></div>
                                    <div><span class="font-medium">Departure:</span> <?php echo formatDate($booking['departure_time']); ?></div>
                                </div>
                            </div>
                            <div class="mt-4 md:mt-0 text-right">
                                <div class="text-lg font-bold text-primary-600 mb-1">
                                    <?php echo formatCurrency($booking['amount_paid']); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    Payment: <?php echo ucfirst($booking['payment_status']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
