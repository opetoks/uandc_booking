<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$pageTitle = 'Home - U&C Wheels International Transport';
$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
?>

<?php include 'includes/header.php'; ?>

<div class="py-16 px-4 bg-gray-100">
  <div class="max-w-7xl mx-auto text-center mb-12">
    <h2 class="text-3xl font-bold text-gray-800">What Would You Like to Do?</h2>
    <p class="text-gray-600 mt-2 text-lg">Choose a service below to get started with U&C Wheels</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto">
    <!-- Reusable Card -->
    <a href="/search.php" class="group relative h-56 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-[1.03] hover:shadow-2xl">
      <div class="absolute inset-0 bg-cover bg-center brightness-75 group-hover:brightness-50 transition duration-300" style="background-image: url('assets/images/book-a-seat.jpg');"></div>
      <div class="absolute inset-0 flex flex-col justify-end p-4 z-10">
        <h3 class="text-white text-xl font-bold mb-2">Book a Trip</h3>
        <button class="bg-white text-blue-700 px-4 py-2 rounded-md font-semibold text-sm w-max shadow hover:bg-blue-50 transition duration-200">Book Now</button>
      </div>
    </a>

    <a href="https://dispatch.uandcwheels.com" class="group relative h-56 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-[1.03] hover:shadow-2xl">
      <div class="absolute inset-0 bg-cover bg-center brightness-75 group-hover:brightness-50 transition duration-300" style="background-image: url('assets/images/parcel-delivery.png');"></div>
      <div class="absolute inset-0 flex flex-col justify-end p-4 z-10">
        <h3 class="text-white text-xl font-bold mb-2">Mail / Parcel Delivery</h3>
        <button class="bg-white text-blue-700 px-4 py-2 rounded-md font-semibold text-sm w-max shadow hover:bg-blue-50 transition duration-200">Book Now</button>
      </div>
    </a>

    <a href="cargo-haulage" class="group relative h-56 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-[1.03] hover:shadow-2xl">
      <div class="absolute inset-0 bg-cover bg-center brightness-75 group-hover:brightness-50 transition duration-300" style="background-image: url('assets/images/cargo-haulage-bg.jpg');"></div>
      <div class="absolute inset-0 flex flex-col justify-end p-4 z-10">
        <h3 class="text-white text-xl font-bold mb-2">Waybill & Cargo (Haulage)</h3>
        <button class="bg-white text-blue-700 px-4 py-2 rounded-md font-semibold text-sm w-max shadow hover:bg-blue-50 transition duration-200">Book Now</button>
      </div>
    </a>

    <a href="/bus-charter" class="group relative h-56 rounded-xl overflow-hidden shadow-lg transform transition duration-300 hover:scale-[1.03] hover:shadow-2xl">
      <div class="absolute inset-0 bg-cover bg-center brightness-75 group-hover:brightness-50 transition duration-300" style="background-image: url('assets/images/charter-bg-img.jpg');"></div>
      <div class="absolute inset-0 flex flex-col justify-end p-4 z-10">
        <h3 class="text-white text-xl font-bold mb-2">Bus Charter</h3>
        <button class="bg-white text-blue-700 px-4 py-2 rounded-md font-semibold text-sm w-max shadow hover:bg-blue-50 transition duration-200">Book Now</button>
      </div>
    </a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
