<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

// Check if admin is logged in
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('login.php');
}

// Get required data for form
$locations = $bookingSystem->getLocations();
$buses = $bookingSystem->getAllBuses();
$drivers = $bookingSystem->getAllDrivers();

$success = '';
$error = '';

// Handle trip creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_id = (int)$_POST['bus_id'];
    $driver_id = (int)$_POST['driver_id'];
    $departure_location_id = (int)$_POST['departure_location_id'];
    $arrival_location_id = (int)$_POST['arrival_location_id'];
    $departure_time = $_POST['departure_time'];
    $estimated_arrival = $_POST['estimated_arrival'];
    $fare = (float)$_POST['fare'];
    $status = $_POST['status'];
    
    // Validation
    if (empty($bus_id) || empty($driver_id) || empty($departure_location_id) || 
        empty($arrival_location_id) || empty($departure_time) || empty($estimated_arrival) || 
        empty($fare)) {
        $error = 'Please fill in all required fields.';
    } elseif ($departure_location_id === $arrival_location_id) {
        $error = 'Departure and arrival locations must be different.';
    } elseif (strtotime($departure_time) >= strtotime($estimated_arrival)) {
        $error = 'Estimated arrival time must be after departure time.';
    } elseif (strtotime($departure_time) <= time()) {
        $error = 'Departure time must be in the future.';
    } elseif ($fare <= 0) {
        $error = 'Fare must be greater than zero.';
    } else {
        // Check if bus and driver are available for the selected time
        if ($bookingSystem->isBusAvailable($bus_id, $departure_time, $estimated_arrival)) {
            if ($bookingSystem->isDriverAvailable($driver_id, $departure_time, $estimated_arrival)) {
                // Create the trip
                $trip_data = [
                    'bus_id' => $bus_id,
                    'driver_id' => $driver_id,
                    'departure_location_id' => $departure_location_id,
                    'arrival_location_id' => $arrival_location_id,
                    'departure_time' => $departure_time,
                    'estimated_arrival' => $estimated_arrival,
                    'fare' => $fare,
                    'status' => $status
                ];
                
                if ($bookingSystem->createTrip($trip_data)) {
                    $success = 'Trip created successfully!';
                    // Clear form data
                    $_POST = [];
                } else {
                    $error = 'Failed to create trip. Please try again.';
                }
            } else {
                $error = 'Selected driver is not available for the specified time period.';
            }
        } else {
            $error = 'Selected bus is not available for the specified time period.';
        }
    }
}

$pageTitle = 'Create Trip - Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script>
        // Custom Tailwind configuration for primary colors
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <?php include 'includes/admin-nav.php'; ?>

    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>

        <main class="flex-1 p-8">
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Create New Trip</h2>
                        <p class="text-gray-600">Add a new trip to the system</p>
                    </div>
                    <a href="trips.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Trips
                    </a>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <?php echo $success; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <?php echo $error; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Trip Creation Form -->
            <div class="bg-white rounded-xl shadow-sm p-8">
                <form method="POST" id="tripForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Route Information -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Route Information
                            </h3>
                        </div>

                        <!-- Departure Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Departure Location <span class="text-red-500">*</span>
                            </label>
                            <select name="departure_location_id" id="departure_location_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="">Select departure location</option>
                                <?php foreach ($locations as $location): ?>
                                    <option value="<?php echo $location['id']; ?>" 
                                            <?php echo (isset($_POST['departure_location_id']) && $_POST['departure_location_id'] == $location['id']) ? 'selected' : ''; ?>>
                                        <?php echo $location['name']; ?> (<?php echo $location['code']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Arrival Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Arrival Location <span class="text-red-500">*</span>
                            </label>
                            <select name="arrival_location_id" id="arrival_location_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="">Select arrival location</option>
                                <?php foreach ($locations as $location): ?>
                                    <option value="<?php echo $location['id']; ?>" 
                                            <?php echo (isset($_POST['arrival_location_id']) && $_POST['arrival_location_id'] == $location['id']) ? 'selected' : ''; ?>>
                                        <?php echo $location['name']; ?> (<?php echo $location['code']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Vehicle & Driver Information -->
                        <div class="md:col-span-2 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
                                </svg>
                                Vehicle & Driver
                            </h3>
                        </div>

                        <!-- Bus Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Bus <span class="text-red-500">*</span>
                            </label>
                            <select name="bus_id" id="bus_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="">Select bus</option>
                                <?php if (!empty($buses)): ?>
                                    <?php foreach ($buses as $bus): ?>
                                        <option value="<?php echo $bus['id']; ?>" 
                                                <?php echo (isset($_POST['bus_id']) && $_POST['bus_id'] == $bus['id']) ? 'selected' : ''; ?>>
                                            <?php echo $bus['plate_number']; ?> - <?php echo $bus['brand']; ?> <?php echo $bus['model']; ?> (<?php echo $bus['capacity']; ?> seats)
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No buses available</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Driver Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Driver <span class="text-red-500">*</span>
                            </label>
                            <select name="driver_id" id="driver_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="">Select driver</option>
                                <?php if (!empty($drivers)): ?>
                                    <?php foreach ($drivers as $driver): ?>
                                        <option value="<?php echo $driver['id']; ?>" 
                                                <?php echo (isset($_POST['driver_id']) && $_POST['driver_id'] == $driver['id']) ? 'selected' : ''; ?>>
                                            <?php echo $driver['name']; ?> - <?php echo $driver['license_number']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No drivers available</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Schedule Information -->
                        <div class="md:col-span-2 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Schedule & Pricing
                            </h3>
                        </div>

                        <!-- Departure Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Departure Time <span class="text-red-500">*</span>
                            </label>
                            <input type="datetime-local" name="departure_time" id="departure_time" 
                                   value="<?php echo isset($_POST['departure_time']) ? $_POST['departure_time'] : ''; ?>"
                                   min="<?php echo date('Y-m-d\TH:i'); ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>

                        <!-- Estimated Arrival -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Estimated Arrival <span class="text-red-500">*</span>
                            </label>
                            <input type="datetime-local" name="estimated_arrival" id="estimated_arrival" 
                                   value="<?php echo isset($_POST['estimated_arrival']) ? $_POST['estimated_arrival'] : ''; ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>

                        <!-- Fare -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Fare (₦) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="fare" id="fare" step="0.01" min="0" 
                                   value="<?php echo isset($_POST['fare']) ? $_POST['fare'] : ''; ?>"
                                   placeholder="0.00"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                                <option value="scheduled" <?php echo (isset($_POST['status']) && $_POST['status'] === 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                                <option value="ongoing" <?php echo (isset($_POST['status']) && $_POST['status'] === 'ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="completed" <?php echo (isset($_POST['status']) && $_POST['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo (isset($_POST['status']) && $_POST['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="trips.php" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg font-medium transition duration-200">
                            Cancel
                        </a>
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Trip
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('tripForm');
            const departureSelect = document.getElementById('departure_location_id');
            const arrivalSelect = document.getElementById('arrival_location_id');
            const departureTime = document.getElementById('departure_time');
            const estimatedArrival = document.getElementById('estimated_arrival');

            // Prevent selecting same departure and arrival locations
            function updateLocationOptions() {
                const departureValue = departureSelect.value;
                const arrivalValue = arrivalSelect.value;

                // Reset all options
                Array.from(departureSelect.options).forEach(option => {
                    option.disabled = false;
                });
                Array.from(arrivalSelect.options).forEach(option => {
                    option.disabled = false;
                });

                // Disable selected options in the other select
                if (departureValue) {
                    const arrivalOption = arrivalSelect.querySelector(`option[value="${departureValue}"]`);
                    if (arrivalOption) arrivalOption.disabled = true;
                }
                if (arrivalValue) {
                    const departureOption = departureSelect.querySelector(`option[value="${arrivalValue}"]`);
                    if (departureOption) departureOption.disabled = true;
                }
            }

            departureSelect.addEventListener('change', updateLocationOptions);
            arrivalSelect.addEventListener('change', updateLocationOptions);

            // Auto-calculate estimated arrival time (add 8 hours by default)
            departureTime.addEventListener('change', function() {
                if (this.value && !estimatedArrival.value) {
                    const departure = new Date(this.value);
                    departure.setHours(departure.getHours() + 8); // Add 8 hours
                    
                    const year = departure.getFullYear();
                    const month = String(departure.getMonth() + 1).padStart(2, '0');
                    const day = String(departure.getDate()).padStart(2, '0');
                    const hours = String(departure.getHours()).padStart(2, '0');
                    const minutes = String(departure.getMinutes()).padStart(2, '0');
                    
                    estimatedArrival.value = `${year}-${month}-${day}T${hours}:${minutes}`;
                }
            });

            // Validate arrival time is after departure time
            function validateTimes() {
                if (departureTime.value && estimatedArrival.value) {
                    const departure = new Date(departureTime.value);
                    const arrival = new Date(estimatedArrival.value);
                    
                    if (arrival <= departure) {
                        estimatedArrival.setCustomValidity('Arrival time must be after departure time');
                    } else {
                        estimatedArrival.setCustomValidity('');
                    }
                }
            }

            departureTime.addEventListener('change', validateTimes);
            estimatedArrival.addEventListener('change', validateTimes);

            // Initialize location options
            updateLocationOptions();
        });
    </script>
</body>
</html>