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
$bookings = $bookingSystem->getUserBookings($user['id']);

$pageTitle = 'My Bookings - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl shadow-lg p-8 fade-in">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Bookings</h1>
            <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                Book New Trip
            </a>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">No Bookings Found</h2>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">You haven't made any bookings yet. Start planning your next interstate journey!</p>
                <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition duration-200">
                    Search Available Trips
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($bookings as $booking): ?>
                    <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition duration-200">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex-1 mb-4 lg:mb-0">
                                <div class="flex items-center space-x-4 mb-3">
                                    <h3 class="text-xl font-semibold text-gray-900">
                                        <?php echo $booking['departure_location']; ?> &rarr; <?php echo $booking['arrival_location']; ?>
                                    </h3>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium <?php 
                                        echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                                            ($booking['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                            ($booking['status'] === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); 
                                    ?>">
                                        <?php echo strtoupper($booking['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm text-gray-600">
                                    <div>
                                        <span class="font-medium text-gray-900">Booking Reference:</span><br>
                                        <span class="font-mono text-primary-600"><?php echo $booking['booking_reference']; ?></span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-900">Seat Number:</span><br>
                                        <?php echo $booking['seat_number']; ?>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-900">Departure:</span><br>
                                        <?php echo formatDate($booking['departure_time']); ?>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-900">Arrival:</span><br>
                                        <?php echo formatDate($booking['estimated_arrival']); ?>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4 text-sm text-gray-600">
                                    <div>
                                        <span class="font-medium text-gray-900">Vehicle:</span><br>
                                        <?php echo $booking['brand']; ?> <?php echo $booking['model']; ?> (<?php echo $booking['plate_number']; ?>)
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-900">Driver:</span><br>
                                        <?php echo $booking['driver_name']; ?>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-900">Booking Date:</span><br>
                                        <?php echo formatDate($booking['booking_date']); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col lg:items-end space-y-2">
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-primary-600">
                                        <?php echo formatCurrency($booking['amount_paid']); ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        Payment: <span class="font-medium <?php 
                                            echo $booking['payment_status'] === 'paid' ? 'text-green-600' : 
                                                ($booking['payment_status'] === 'failed' ? 'text-red-600' : 'text-yellow-600'); 
                                        ?>">
                                            <?php echo ucfirst($booking['payment_status']); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <?php if ($booking['status'] === 'confirmed' && strtotime($booking['departure_time']) > time()): ?>
                                        <button onclick="cancelBooking('<?php echo $booking['booking_reference']; ?>')" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium px-3 py-1 border border-red-300 rounded hover:bg-red-50 transition duration-200">
                                            Cancel
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button onclick="printTicket('<?php echo $booking['booking_reference']; ?>')" 
                                            class="text-primary-600 hover:text-primary-800 text-sm font-medium px-3 py-1 border border-primary-300 rounded hover:bg-primary-50 transition duration-200">
                                        Print Ticket
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function cancelBooking(reference) {
    if (confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
        // Here you would implement the cancellation logic
        showToast('Booking cancellation feature will be implemented soon.', 'info');
    }
}

function printTicket(reference) {
    // Here you would implement the print ticket functionality
    showToast('Print ticket feature will be implemented soon.', 'info');
}
</script>

<?php include 'includes/footer.php'; ?>
