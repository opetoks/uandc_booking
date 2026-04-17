<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$pageTitle = 'Home - U&C Wheels International Transport';
$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Banner Section -->
<section class="relative h-[70vh] bg-cover bg-center flex items-center justify-center" style="background-image: url('assets/images/photo-1544620347-c4fd4a3d5957.avif');">
    <div class="bg-black bg-opacity-60 w-full h-full absolute top-0 left-0"></div>
    <div class="text-center text-white z-10 px-4">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">Comfort. Speed. Reliability.</h1>
        <p class="text-lg md:text-xl mb-6">Book your next trip or delivery with U&C Wheels - fast, safe and seamless transport and logistics experience.<br>
        Pickup and Delivery of Mails/Parcels, Waybills & Cargo (Haulage) <br>
    </p>
    <a href="choose-service" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-lg font-semibold shadow">Book Now</a>
    </div>
</section>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" style="background-image: url('assets/images/bg.png'); background-size: cover; background-repeat: no-repeat; background-attachment: fixed;">
    <!-- Quick Search Form -->
    <div id="quicktrip" class="bg-white rounded-2xl shadow-xl p-8 mb-16">
        <h2 class="text-3xl font-bold text-center mb-8 text-gray-900">Quick Trip Search</h2>
        <form action="search.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white p-6 rounded-xl shadow-md">
            <!-- Departure -->
            <div class="flex flex-col">
                <label for="departure" class="text-sm font-medium text-gray-700 mb-1">Departure</label>
                <select id="departure" name="departure" required class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Choose Departure</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>"><?php echo $location['name']; ?> (<?php echo $location['code']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Destination -->
            <div class="flex flex-col">
                <label for="arrival" class="text-sm font-medium text-gray-700 mb-1">Destination</label>
                <select id="arrival" name="arrival" required class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Choose Destination</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo $location['id']; ?>"><?php echo $location['name']; ?> (<?php echo $location['code']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date -->
            <div class="flex flex-col">
                <label for="date" class="text-sm font-medium text-gray-700 mb-1">Departure Date</label>
                <input type="date" id="date" name="date" min="<?php echo date('Y-m-d'); ?>" required class="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>

            <!-- Submit -->
            <div class="flex items-end">
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2 px-4 rounded-md transition duration-200 shadow">Search Trips</button>
            </div>
        </form>

    </div>

    <!-- Pickup & Delivery Section -->
    <div class="bg-gray-100 rounded-xl shadow-md mb-16 overflow-hidden">
        <div class="md:flex">
            
            <!-- Left Image -->
            <div class="md:w-1/2 bg-white flex items-center justify-center p-6">
                <img src="assets/images/parcel-delivery.png" alt="Pickup Delivery" class="w-full h-80 object-cover rounded-lg">

            </div>

            <!-- Right Text -->
            <div class="md:w-1/2 p-8 flex flex-col justify-center text-center">
            <h2 class="text-2xl font-bold mb-4">Need Quick Pickup or Parcel Delivery?</h2>
            <p class="text-gray-700 mb-4 max-w-md mx-auto">
                We also offer fast pickup and delivery services across Nigerian cities. Your packages are safe with us - real-time tracking and dedicated dispatch riders.
            </p>
            <div>
                <a href="https://dispatch.uandcwheels.com"
                class="inline-block text-primary-600 font-medium hover:underline transition duration-200">
                Book a Delivery Now &rarr;
                </a>
            </div>
            </div>

        </div>
    </div>

    <!-- Popular Routes -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-16 fade-in">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Popular Routes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos &rarr; Abuja</h4>
                        <p class="text-sm text-gray-600">8 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From &#8358;35,000</p>
                    </div>
                </div>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos &rarr; Port Harcourt</h4>
                        <p class="text-sm text-gray-600">7 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From &#8358;30,000</p>
                    </div>
                </div>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold text-gray-900">Lagos &rarr; Owerri</h4>
                        <p class="text-sm text-gray-600">5 hours journey</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary-600">From &#8358;18,000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- App Download CTA -->
    <div class="bg-primary-600 text-white rounded-2xl p-10 text-center">
        <h2 class="text-3xl font-bold mb-4">Get the U&C Wheels App</h2>
        <p class="text-lg mb-6">Book your trip, track deliveries, manage your bookings - all in one place. Available now on iOS and Android.</p>
        <div class="flex justify-center gap-6">
            <a href="#" class="bg-white text-primary-600 px-6 py-2 rounded-lg font-semibold flex items-center gap-2 hover:bg-gray-100">
                <img src="assets/images/google-play.png" alt="Google Play" class="w-5 h-5"> Google Play
            </a>
            <a href="#" class="bg-white text-primary-600 px-6 py-2 rounded-lg font-semibold flex items-center gap-2 hover:bg-gray-100">
                <img src="assets/images/apple-store.png" alt="App Store" class="w-5 h-5"> App Store
            </a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

