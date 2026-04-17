<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
$trips = [];
$searchPerformed = false;
$selectedDeparture = null;
$selectedArrival = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['departure']) && isset($_GET['arrival'])) {
    $departure = (int)$_GET['departure'];
    $arrival = (int)$_GET['arrival'];
    $date = isset($_GET['date']) ? $_GET['date'] : null;
    
    if ($departure && $arrival && $departure !== $arrival) {
        $trips = $bookingSystem->searchTrips($departure, $arrival, $date);
        $searchPerformed = true;
        
        // Get selected location details for mapping
        foreach ($locations as $location) {
            if ($location['id'] == $departure) {
                $selectedDeparture = $location;
            }
            if ($location['id'] == $arrival) {
                $selectedArrival = $location;
            }
        }
    }
}

$pageTitle = 'Search Trips - U&C Wheels';
?>

<?php include 'includes/header.php'; ?>

<!-- Google Maps API -->
 <script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= htmlspecialchars($googleMapsKey) ?>&libraries=geometry,places&callback=initMap"></script>
<!-- <script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=geometry,places&callback=initMap"></script> -->

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Google Map Section -->
    <?php if ($searchPerformed && $selectedDeparture && $selectedArrival): ?>
    <div class="bg-white rounded-xl shadow-lg mb-8 overflow-hidden fade-in">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Route Map: <?php echo $selectedDeparture['name']; ?> → <?php echo $selectedArrival['name']; ?>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="bg-green-50 p-3 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span class="font-medium text-green-800">Departure</span>
                    </div>
                    <p class="text-green-700 mt-1"><?php echo $selectedDeparture['name']; ?> (<?php echo $selectedDeparture['code']; ?>)</p>
                </div>
                <div class="bg-blue-50 p-3 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <span class="font-medium text-blue-800">Route</span>
                    </div>
                    <p class="text-blue-700 mt-1" id="route-distance">Calculating...</p>
                </div>
                <div class="bg-red-50 p-3 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                        <span class="font-medium text-red-800">Destination</span>
                    </div>
                    <p class="text-red-700 mt-1"><?php echo $selectedArrival['name']; ?> (<?php echo $selectedArrival['code']; ?>)</p>
                </div>
            </div>
        </div>
        <div id="map" style="height: 400px; width: 100%;"></div>
    </div>
    <?php endif; ?>

    <!-- Search Form -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8 fade-in">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center">Search Available Trips</h1>
        
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4" id="searchForm">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">From</label>
                <select name="departure" id="departure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select departure city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>" 
                                data-name="<?php echo htmlspecialchars($location['name']); ?>"
                                data-code="<?php echo htmlspecialchars($location['code']); ?>"
                                <?php echo (isset($_GET['departure']) && $_GET['departure'] == $location['id']) ? 'selected' : ''; ?>>
                            <?php echo $location['name']; ?> (<?php echo $location['code']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                <select name="arrival" id="arrival" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select destination city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>" 
                                data-name="<?php echo htmlspecialchars($location['name']); ?>"
                                data-code="<?php echo htmlspecialchars($location['code']); ?>"
                                <?php echo (isset($_GET['arrival']) && $_GET['arrival'] == $location['id']) ? 'selected' : ''; ?>>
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
                    <span class="flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Trips
                    </span>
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
                                <div class="flex-1 mb-4 lg:mb-0">
                                    <div class="flex items-center space-x-4 mb-3">
                                        <h3 class="text-xl font-semibold text-gray-900">
                                            <?php echo $trip['departure_location']; ?> → <?php echo $trip['arrival_location']; ?>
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
                                            <a href="booking.php?trip_id=<?php echo $trip['id']; ?>" 
                                               class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 block text-center">
                                                Book Now
                                            </a>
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

<script>
let map;
let directionsService;
let directionsRenderer;

// Initialize Google Map
function initMap() {
    // Initialize map centered on a default location (you can adjust this)
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 7,
        center: { lat: -1.9441, lng: 30.0619 }, // Rwanda center coordinates
        mapTypeId: 'roadmap',
        styles: [
            {
                featureType: 'all',
                elementType: 'geometry.fill',
                stylers: [{ weight: '2.00' }]
            },
            {
                featureType: 'all',
                elementType: 'geometry.stroke',
                stylers: [{ color: '#9c9c9c' }]
            },
            {
                featureType: 'all',
                elementType: 'labels.text',
                stylers: [{ visibility: 'on' }]
            }
        ]
    });

    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({
        draggable: false,
        polylineOptions: {
            strokeColor: '#3B82F6',
            strokeWeight: 4,
            strokeOpacity: 0.8
        },
        markerOptions: {
            draggable: false
        }
    });
    directionsRenderer.setMap(map);

    <?php if ($searchPerformed && $selectedDeparture && $selectedArrival): ?>
        // Display route for searched locations
        showRoute('<?php echo addslashes($selectedDeparture['name']); ?>', '<?php echo addslashes($selectedArrival['name']); ?>');
    <?php endif; ?>
}

// Function to show route between two locations
function showRoute(departure, arrival) {
    if (!departure || !arrival) return;

    const request = {
        origin: departure,
        destination: arrival,
        travelMode: google.maps.TravelMode.DRIVING,
        unitSystem: google.maps.UnitSystem.METRIC,
        avoidHighways: false,
        avoidTolls: false
    };

    directionsService.route(request, (result, status) => {
        if (status === 'OK') {
            directionsRenderer.setDirections(result);
            
            // Update route information
            const route = result.routes[0];
            const leg = route.legs[0];
            const distance = leg.distance.text;
            const duration = leg.duration.text;
            
            document.getElementById('route-distance').innerHTML = 
                `<strong>${distance}</strong> • <strong>${duration}</strong>`;
        } else {
            console.error('Directions request failed due to ' + status);
            document.getElementById('route-distance').textContent = 'Route calculation failed';
        }
    });
}

// Handle form changes to update map preview (optional enhancement)
document.addEventListener('DOMContentLoaded', function() {
    const departureSelect = document.getElementById('departure');
    const arrivalSelect = document.getElementById('arrival');
    
    // Add loading animation
    function showMapLoading() {
        const mapElement = document.getElementById('map');
        if (mapElement) {
            mapElement.style.opacity = '0.5';
            mapElement.style.pointerEvents = 'none';
        }
    }
    
    function hideMapLoading() {
        const mapElement = document.getElementById('map');
        if (mapElement) {
            mapElement.style.opacity = '1';
            mapElement.style.pointerEvents = 'auto';
        }
    }
});

// Optional: Add smooth scroll to map when search is performed
<?php if ($searchPerformed && $selectedDeparture && $selectedArrival): ?>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const mapElement = document.getElementById('map');
        if (mapElement) {
            mapElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }, 1000);
});
<?php endif; ?>
</script>

<style>
.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Map container styling */
#map {
    border-radius: 0 0 0.75rem 0.75rem;
    transition: opacity 0.3s ease;
}

/* Custom map info window styling */
.gm-ui-hover-effect {
    background-color: #3B82F6 !important;
}

/* Route info styling */
.route-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
}
</style>

<?php include 'includes/footer.php'; ?>