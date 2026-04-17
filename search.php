<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
$ongoingTrips = $bookingSystem->getOngoingTrips();
$trips = [];
$searchPerformed = false;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['departure']) && isset($_GET['arrival'])) {
    $departure = (int)$_GET['departure'];
    $arrival = (int)$_GET['arrival'];
    $date = isset($_GET['date']) ? $_GET['date'] : null;
    
    if ($departure && $arrival && $departure !== $arrival) {
        $trips = $bookingSystem->searchTrips($departure, $arrival, $date);
        $searchPerformed = true;
    }
}

$pageTitle = 'Search Trips - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Search Form -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center">Search Available Trips</h1>
        
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">From</label>
                <select name="departure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select departure city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>" <?php echo (isset($_GET['departure']) && $_GET['departure'] == $location['id']) ? 'selected' : ''; ?>>
                            <?php echo $location['name']; ?> (<?php echo $location['code']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                <select name="arrival" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select destination city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>" <?php echo (isset($_GET['arrival']) && $_GET['arrival'] == $location['id']) ? 'selected' : ''; ?>>
                            <?php echo $location['name']; ?> (<?php echo $location['code']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Departure Date</label>
                <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" 
                       min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg font-medium transition duration-200">
                    Search Trips
                </button>
            </div>
        </form>
    </div>

    <!-- Search Results -->
    <?php if ($searchPerformed): ?>
        <div class="fade-in">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6">
                <?php echo count($trips); ?> Trip<?php echo count($trips) !== 1 ? 's' : ''; ?> Found
            </h2>
            
            <?php if (empty($trips)): ?>
                <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.29-1.009-5.824-2.562M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Trips Found</h3>
                    <p class="text-gray-600 mb-4">No trips available for the selected route and date.</p>
                    <p class="text-sm text-gray-500">Try searching for a different date or route.</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                <?php foreach ($trips as $trip): ?>
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-200">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">

                        <!-- Vehicle Image -->
                        <?php if (!empty($trip['image_path'])): ?>
                        <div class="mb-4 lg:mb-0 lg:mr-6">
                            <img src="<?php echo $trip['image_path']; ?>" 
                                alt="Bus Image"
                                class="w-40 h-24 object-cover rounded border" />
                        </div>
                        <?php endif; ?>

                        <!-- Trip Info -->
                        <div class="flex-1 mb-4 lg:mb-0">
                        <div class="flex items-center space-x-4 mb-3">
                            <h3 class="text-xl font-semibold text-gray-900">
                            <?php echo $trip['departure_location']; ?> &rarr; <?php echo $trip['arrival_location']; ?>
                            </h3>
                            <span class="px-3 py-1 bg-primary-100 text-primary-800 rounded-full text-sm font-medium">
                            <?php echo $trip['brand']; ?> <?php echo $trip['model']; ?>
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                            <div>
                            <span class="font-medium">Departure:</span><br>
                            <?php echo formatDate($trip['departure_time']); ?>
                            </div>
                            <div>
                            <span class="font-medium">Arrival:</span><br>
                            <?php echo formatDate($trip['estimated_arrival']); ?>
                            </div>
                            <div>
                            <span class="font-medium">Driver:</span><br>
                            <?php echo $trip['driver_name']; ?>
                            </div>
                        </div>
                        </div>

                        <!-- Booking + Price Info -->
                        <div class="flex flex-col lg:flex-row lg:items-center lg:space-x-6">
                        <div class="text-center lg:text-right mb-4 lg:mb-0">
                            <div class="text-3xl font-bold text-primary-600 mb-1">
                            <?php echo formatCurrency($trip['fare']); ?>
                            </div>
                            <div class="text-sm text-gray-500">
                            <?php echo $trip['available_seats']; ?> seats available
                            </div>
                            <div class="text-xs text-gray-400">
                            Bus: <?php echo $trip['plate_number']; ?>
                            </div>
                        </div>

                        <div>
                            <?php if ($trip['available_seats'] > 0): ?>
                                <?php if ($auth->isLoggedIn()): ?>
                                    <a href="booking.php?trip_id=<?php echo $trip['id']; ?>" 
                                        class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 block text-center">
                                        Book Now
                                    </a>
                                <?php else: ?>
                                    <form method="POST" action="handle-guest-booking.php" class="block text-center">
                                        <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                                        <button type="submit" 
                                                class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 w-full">
                                            Book Now
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                                    Fully Booked
                                </button>
                            <?php endif; ?>

                        </div>
                        </div>

                    </div>
                    </div>
                <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>

