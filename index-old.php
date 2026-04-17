<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$pageTitle = 'Home - U&C Wheels International Transport';
$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
?>

<?php include 'includes/header.php'; ?>
<section class="bg-primary-100 py-20">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-extrabold mb-4">Travel with <span class="text-primary-600">Comfort & Safety</span></h2>
        <p class="text-lg text-gray-700 mb-8">Book your interstate transportation with U&C Wheels. Reliable, comfortable, and affordable travel across Nigeria.</p>
        <a href="booking" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold shadow">
        Book a Trip
        </a>
    </div>
</section>
<!-- <section class="relative bg-primary-100 py-20 bg-cover bg-center" style="background-image: url('assets/images/bg.png');">
    
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-indigo-800 to-pink-700 opacity-70"></div>

    <div class="relative max-w-4xl mx-auto text-center text-white z-10">
        <h2 class="text-4xl font-extrabold mb-4">
            Travel with <span class="text-primary-300">Comfort & Safety</span>
        </h2>
        <p class="text-lg mb-8">Book your interstate transportation with U&C Wheels. Reliable, comfortable, and affordable travel across Nigeria.</p>
        <a href="booking" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold shadow">
            Book a Trip
        </a>
    </div>
</section> -->

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Quick Search Section -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-12 fade-in">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Quick Trip Search</h2>
        <form action="search.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">From</label>
                <select name="departure" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select departure city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>"><?php echo $location['name']; ?> (<?php echo $location['code']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                <select name="arrival" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" required>
                    <option value="">Select destination city</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>"><?php echo $location['name']; ?> (<?php echo $location['code']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Departure Date</label>
                <input type="date" name="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg font-medium transition duration-200">
                    Search Trips
                </button>
            </div>
        </form>
    </div>


    <!-- Hero Section -->
    <!-- <div class="text-center mb-12 fade-in">
        <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
            
        </h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
             </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="search.php" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg text-lg font-medium transition duration-200">
                Search Trips
            </a>
            <a href="track.php" class="border border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white px-8 py-3 rounded-lg text-lg font-medium transition duration-200">
                Track Booking
            </a>
        </div>
    </div> -->


    

    <!-- Features Section -->
    <!-- <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white rounded-xl shadow-lg p-6 text-center fade-in">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Safe & Reliable</h3>
            <p class="text-gray-600">Professional drivers and well-maintained vehicles ensure your safety throughout the journey.</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 text-center fade-in">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Affordable Prices</h3>
            <p class="text-gray-600">Competitive pricing with transparent fees. No hidden charges or surprise costs.</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 text-center fade-in">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Easy Booking</h3>
            <p class="text-gray-600">Simple online booking process with instant confirmation and flexible payment options.</p>
        </div>
    </div> -->

    <!-- Popular Routes Section -->
    <div class="bg-white rounded-xl shadow-lg p-8 fade-in">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Popular Routes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos → Abuja</h4>
                        <p class="text-sm text-gray-600">8 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From ₦35,000</p>
                    </div>
                </div>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos → Port Harcourt</h4>
                        <p class="text-sm text-gray-600">7 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From ₦30,000</p>
                    </div>
                </div>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos → Owerri</h4>
                        <p class="text-sm text-gray-600">5 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From ₦18,000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>