<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$bookingSystem = new BookingSystem();
$booking = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference = sanitizeInput($_POST['reference']);
    
    if (empty($reference)) {
        $error = 'Please enter a booking reference.';
    } else {
        // Get booking by reference
        $db = new Database();
        $db->query('SELECT b.*, 
                   t.departure_time, t.estimated_arrival, t.fare,
                   dl.name as departure_location, dl.code as departure_code,
                   al.name as arrival_location, al.code as arrival_code,
                   bus.plate_number, bus.brand, bus.model,
                   d.name as driver_name, d.phone as driver_phone,
                   u.name as user_name, u.email as user_email, u.phone as user_phone
                   FROM bookings b
                   LEFT JOIN trips t ON b.trip_id = t.id
                   LEFT JOIN locations dl ON t.departure_location_id = dl.id
                   LEFT JOIN locations al ON t.arrival_location_id = al.id
                   LEFT JOIN buses bus ON t.bus_id = bus.id
                   LEFT JOIN drivers d ON t.driver_id = d.id
                   LEFT JOIN users u ON b.user_id = u.id
                   WHERE b.booking_reference = :reference');
        $db->bind(':reference', $reference);
        $booking = $db->single();
        
        if (!$booking) {
            $error = 'Booking not found. Please check your reference number.';
        }
    }
}

$pageTitle = 'Track Booking - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Track Form -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Track Your Booking</h1>
            <p class="text-gray-600">Enter your booking reference to view your trip details</p>
        </div>

        <form method="POST" class="max-w-md mx-auto">
            <div class="mb-6">
                <label for="reference" class="block text-sm font-medium text-gray-700 mb-2">Booking Reference</label>
                <input type="text" id="reference" name="reference" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-center text-lg font-mono"
                       placeholder="UCW12345678" value="<?php echo htmlspecialchars($_POST['reference'] ?? ''); ?>" required>
                <p class="text-sm text-gray-500 mt-2">Your booking reference starts with "UCW" followed by 8 characters</p>
            </div>

            <?php if ($error): ?>
                <?php echo showAlert($error, 'error'); ?>
            <?php endif; ?>

            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-6 rounded-lg font-medium transition duration-200">
                Track Booking
            </button>
        </form>
    </div>

    <!-- Booking Details -->
    <?php if ($booking): ?>
        <div class="bg-white rounded-xl shadow-lg p-8 fade-in">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Booking Details</h2>
                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium <?php 
                    echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 
                        ($booking['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : 
                        ($booking['status'] === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); 
                ?>">
                    Status: <?php echo strtoupper($booking['status']); ?>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Trip Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Trip Information</h3>
                    <div class="space-y-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-2">Route</h4>
                            <p class="text-2xl font-bold text-primary-600">
                                <?php echo $booking['departure_location']; ?> &rarr; <?php echo $booking['arrival_location']; ?>
                            </p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Departure</h4>
                                <p class="text-gray-700"><?php echo formatDate($booking['departure_time']); ?></p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Estimated Arrival</h4>
                                <p class="text-gray-700"><?php echo formatDate($booking['estimated_arrival']); ?></p>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-1">Vehicle</h4>
                            <p class="text-gray-700"><?php echo $booking['brand']; ?> <?php echo $booking['model']; ?></p>
                            <p class="text-sm text-gray-500">Plate Number: <?php echo $booking['plate_number']; ?></p>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-1">Driver</h4>
                            <p class="text-gray-700"><?php echo $booking['driver_name']; ?></p>
                            <?php if ($booking['driver_phone']): ?>
                                <p class="text-sm text-gray-500">Phone: <?php echo $booking['driver_phone']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Booking Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Booking Information</h3>
                    <div class="space-y-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-1">Booking Reference</h4>
                            <p class="text-xl font-mono text-primary-600 font-bold"><?php echo $booking['booking_reference']; ?></p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Passenger</h4>
                                <p class="text-gray-700"><?php echo $booking['user_name']; ?></p>
                                <p class="text-sm text-gray-500"><?php echo $booking['user_email']; ?></p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Seat Number</h4>
                                <p class="text-2xl font-bold text-primary-600"><?php echo $booking['seat_number']; ?></p>
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-1">Amount Paid</h4>
                            <p class="text-2xl font-bold text-green-600"><?php echo formatCurrency($booking['amount_paid']); ?></p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Payment Status</h4>
                                <span class="inline-flex items-center px-2 py-1 rounded text-sm font-medium <?php 
                                    echo $booking['payment_status'] === 'paid' ? 'bg-green-100 text-green-800' : 
                                        ($booking['payment_status'] === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); 
                                ?>">
                                    <?php echo strtoupper($booking['payment_status']); ?>
                                </span>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-1">Booking Date</h4>
                                <p class="text-gray-700"><?php echo formatDate($booking['booking_date']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="printTicket()" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                    Print Ticket
                </button>
                <?php if ($booking['status'] === 'confirmed' && strtotime($booking['departure_time']) > time()): ?>
                    <button onclick="cancelBooking()" class="border border-red-600 text-red-600 hover:bg-red-600 hover:text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                        Cancel Booking
                    </button>
                <?php endif; ?>
                <a href="search.php" class="border border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white px-6 py-3 rounded-lg font-medium transition duration-200 text-center">
                    Book Another Trip
                </a>
            </div>

            <!-- Important Notes -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h4 class="font-semibold text-blue-900 mb-2">Important Information</h4>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>&bull; Please arrive at the departure terminal at least 30 minutes before departure time</li>
                    <li>&bull; Bring a valid ID for verification</li>
                    <li>&bull; Keep your booking reference handy for check-in</li>
                    <?php if ($booking['payment_status'] === 'pending'): ?>
                        <li>&bull; Complete payment before departure if you selected "Pay at Terminal"</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</main>

<script>
function printTicket() {
    window.print();
}

function cancelBooking() {
    if (confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
        showToast('Booking cancellation feature will be implemented soon.', 'info');
    }
}
</script>

<?php include 'includes/footer.php'; ?>

