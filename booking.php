<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();
$trip_id = (int)(isset($_GET['trip_id']) ? $_GET['trip_id'] : 0);

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    if ($trip_id > 0) {
        $_SESSION['pending_trip_id'] = $trip_id;
        $_SESSION['redirect_after_login'] = 'booking.php?trip_id=' . $trip_id;
    }
    redirect('login.php');
}

$trip = null;
$bookedSeats = [];
$error = '';
$success = '';

if ($trip_id) {
    $trip = $bookingSystem->getTripById($trip_id);
    if ($trip) {
        $bookedSeats = $bookingSystem->getBookedSeats($trip_id);
    } else {
        $error = 'Trip not found.';
    }
} else {
    $error = 'Invalid trip ID.';
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $trip) {
    $seat_number = sanitizeInput($_POST['seat_number']);
    $payment_method = sanitizeInput($_POST['payment_method']);
    $acceptedTerms = isset($_POST['terms']) && $_POST['terms'] === 'on';
    
    if (empty($seat_number) || empty($payment_method)) {
        $error = 'Please select a seat and payment method.';
    } elseif (!$acceptedTerms) {
        $error = 'You must accept the terms and cancellation policy before booking.';
    } else {
        $user = $auth->getCurrentUser();
        $bookingData = [
            'user_id' => $user['id'],
            'trip_id' => $trip_id,
            'seat_number' => $seat_number,
            'payment_method' => $payment_method,
            'payment_status' => 'pending',
            'amount_paid' => $trip['fare']
        ];
        
        $bookingId = $bookingSystem->createBooking($bookingData);
        
        if ($bookingId) {
            $success = 'Booking successful. Your seat has been reserved and your payment is marked as pending.';
            
            // Send confirmation email
            $booking = $bookingSystem->getBookingById($bookingId);
            if ($booking) {
                require_once 'includes/email.php';
                sendBookingConfirmation($booking);
            }

            unset($_SESSION['pending_trip_id'], $_SESSION['redirect_after_login']);
            
            // Refresh booked seats
            $bookedSeats = $bookingSystem->getBookedSeats($trip_id);
        } else {
            $error = $bookingSystem->getLastBookingError() ?: 'Booking failed. Please try again.';
        }
    }
}

$pageTitle = 'Book Trip - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if ($error && !$trip): ?>
        <div class="bg-white rounded-xl shadow-lg p-8 text-center fade-in">
            <?php echo showAlert($error, 'error'); ?>
            <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                Search Trips
            </a>
        </div>
    <?php elseif ($trip): ?>
        
        <?php if ($success): ?>
            <div class="bg-white rounded-xl shadow-lg p-8 text-center mb-8 fade-in">
                <?php echo showAlert($success, 'success'); ?>
                <div class="mt-4 space-x-4">
                    <a href="bookings.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                        View My Bookings
                    </a>
                    <a href="search.php" class="border border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white px-6 py-3 rounded-lg font-medium transition duration-200">
                        Book Another Trip
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Trip Details -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Book Your Trip</h1>
            
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Trip Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Route</h3>
                        <p class="text-2xl font-bold text-primary-600">
                            <?php echo $trip['departure_location']; ?> &rarr; <?php echo $trip['arrival_location']; ?>
                        </p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Fare</h3>
                        <p class="text-2xl font-bold text-green-600">
                            <?php echo formatCurrency($trip['fare']); ?>
                        </p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Departure</h3>
                        <p class="text-gray-700"><?php echo formatDate($trip['departure_time']); ?></p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Estimated Arrival</h3>
                        <p class="text-gray-700"><?php echo formatDate($trip['estimated_arrival']); ?></p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Vehicle</h3>
                        <p class="text-gray-700"><?php echo $trip['brand']; ?> <?php echo $trip['model']; ?> (<?php echo $trip['plate_number']; ?>)</p>
                    </div>
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Driver</h3>
                        <p class="text-gray-700"><?php echo $trip['driver_name']; ?></p>
                    </div>
                </div>
            </div>

            <?php if (!$success): ?>
            <!-- Booking Form -->
            <?php if ($error): ?>
                <?php echo showAlert($error, 'error'); ?>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <!-- Seat Selection -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Select Your Seat</h3>
                    <div class="grid grid-cols-4 gap-3 max-w-md">
                        <?php
                        $bookedSeatNumbers = array_column($bookedSeats, 'seat_number');
                        for ($i = 1; $i <= $trip['capacity']; $i++) {
                            $seatNumber = 'A' . $i;
                            $isBooked = in_array($seatNumber, $bookedSeatNumbers);
                        ?>
                            <label class="relative">
                                <input type="radio" name="seat_number" value="<?php echo $seatNumber; ?>" 
                                       class="sr-only peer" <?php echo $isBooked ? 'disabled' : 'required'; ?>>
                                <div class="w-12 h-12 border-2 rounded-lg flex items-center justify-center text-sm font-medium cursor-pointer transition duration-200
                                           <?php echo $isBooked ? 'border-red-300 bg-red-100 text-red-500 cursor-not-allowed' : 
                                                                  'border-gray-300 bg-white text-gray-700 hover:border-primary-500 hover:bg-primary-50 peer-checked:border-primary-600 peer-checked:bg-primary-600 peer-checked:text-white'; ?>">
                                    <?php echo $seatNumber; ?>
                                </div>
                            </label>
                        <?php } ?>
                    </div>
                    <div class="mt-4 flex items-center space-x-6 text-sm">
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-gray-300 bg-white rounded mr-2"></div>
                            <span class="text-gray-600">Available</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-primary-600 bg-primary-600 rounded mr-2"></div>
                            <span class="text-gray-600">Selected</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-red-300 bg-red-100 rounded mr-2"></div>
                            <span class="text-gray-600">Booked</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="cash" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300" required>
                            <div class="ml-3">
                                <div class="font-medium text-gray-900">Pay at Terminal</div>
                                <div class="text-sm text-gray-600">Pay cash when you arrive at the departure terminal</div>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-200 rounded-lg bg-gray-50 cursor-not-allowed opacity-70">
                            <input type="radio" name="payment_method" value="card" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300" disabled>
                            <div class="ml-3">
                                <div class="font-medium text-gray-900">Credit/Debit Card</div>
                                <div class="text-sm text-gray-600">Online card payment will be enabled in a later update</div>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300" required>
                            <div class="ml-3">
                                <div class="font-medium text-gray-900">Bank Transfer</div>
                                <div class="text-sm text-gray-600">Transfer to our bank account and contact support with your payment proof</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-center">
                    <input type="checkbox" id="terms" name="terms" required class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                        I agree to the <a href="#" class="text-primary-600 hover:text-primary-500">Terms and Conditions</a> and 
                        <a href="#" class="text-primary-600 hover:text-primary-500">Cancellation Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="flex space-x-4">
                    <button type="submit" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-3 px-6 rounded-lg font-medium transition duration-200">
                        Confirm Booking
                    </button>
                    <a href="search.php" class="flex-1 border border-gray-300 text-gray-700 hover:bg-gray-50 py-3 px-6 rounded-lg font-medium transition duration-200 text-center">
                        Back to Search
                    </a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>


