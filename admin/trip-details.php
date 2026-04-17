<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('login.php');
}

$trip_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$trip = $bookingSystem->getTripById($trip_id);

if (!$trip) {
    echo "Trip not found.";
    exit;
}

$pageTitle = "Trip Details";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?php echo $pageTitle; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php include 'includes/admin-nav.php'; ?>
<div class="flex">
  <?php include 'includes/admin-sidebar.php'; ?>

  <main class="flex-1 p-8">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-1"><?php echo $pageTitle; ?></h1>
      <p class="text-gray-600"><h1>Trip route: <?php echo $trip['departure_location']; ?> ← <?php echo $trip['arrival_location']; ?></h1></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Trip Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-blue-100">
            <h2 class="text-xl font-bold text-blue-700 mb-4 flex items-center gap-2">
            <i class="fas fa-route text-blue-500"></i> Trip Schedule
            </h2>
            <div class="space-y-2 text-gray-700 text-sm">
            <p><i class="fas fa-map-marker-alt text-blue-400 mr-1"></i> <strong>From:</strong> <?php echo $trip['departure_location']; ?></p>
            <p><i class="fas fa-map-marked-alt text-blue-400 mr-1"></i> <strong>To:</strong> <?php echo $trip['arrival_location']; ?></p>
            <p><i class="fas fa-clock text-blue-400 mr-1"></i> <strong>Departure:</strong> <?php echo formatDate($trip['departure_time']); ?></p>
            <p><i class="fas fa-hourglass-half text-blue-400 mr-1"></i> <strong>Est. Arrival:</strong> <?php echo formatDate($trip['estimated_arrival']); ?></p>
            <p>
                <i class="fas fa-traffic-light text-blue-400 mr-1"></i> 
                <strong>Status:</strong> 
                <?php
                $statusClass = 'bg-red-100 text-red-800';
                if ($trip['status'] === 'scheduled') {
                    $statusClass = 'bg-blue-100 text-blue-800';
                } elseif ($trip['status'] === 'ongoing') {
                    $statusClass = 'bg-yellow-100 text-yellow-800';
                } elseif ($trip['status'] === 'completed') {
                    $statusClass = 'bg-green-100 text-green-800';
                }
                ?>
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full <?php echo $statusClass; ?>">
                <?php echo ucfirst($trip['status']); ?>
                </span>
            </p>
            <p><i class="fas fa-money-bill-wave text-blue-400 mr-1"></i> <strong>Fare:</strong> <?php echo formatCurrency($trip['fare']); ?></p>
            </div>
        </div>

        <!-- Bus Info -->
        <!-- <div class="bg-white rounded-xl shadow-lg p-6 border border-green-100">
            <h2 class="text-xl font-bold text-green-700 mb-4 flex items-center gap-2">
                <i class="fas fa-bus-alt text-green-500"></i> Bus Details
            </h2>
            <?php // if (!empty($trip['bus_image'])): ?>
                <img src="../uploads/buses/<?php // echo $trip['bus_image']; ?>" alt="Bus Image" class="w-full h-48 object-cover rounded mb-4 border">
            <?php // endif; ?>
            <div class="space-y-2 text-gray-700 text-sm">
                <p><i class="fas fa-id-badge text-green-400 mr-1"></i> <strong>Bus:</strong> <?php //echo $trip['brand'] . ' ' . $trip['model']; ?></p>
                <p><i class="fas fa-car text-green-400 mr-1"></i> <strong>Plate:</strong> <?php //echo $trip['plate_number']; ?></p>
                <p><i class="fas fa-users text-green-400 mr-1"></i> <strong>Capacity:</strong> <?php //echo $trip['capacity']; ?> passengers</p>
            </div>
        </div> -->

        <!-- Bus Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-green-100">
        <h2 class="text-xl font-bold text-green-700 mb-4 flex items-center gap-2">
            <i class="fas fa-bus-alt text-green-500"></i> Bus Details
        </h2>

        <?php if (!empty($trip['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($trip['image_path']); ?>" 
                alt="Bus Image" 
                class="w-full h-48 object-cover rounded mb-4 border shadow-sm">
        <?php else: ?>
            <div class="w-full h-48 flex items-center justify-center bg-gray-100 rounded mb-4 text-gray-400 border">
            <i class="fas fa-image fa-2x"></i> No Image Available
            </div>
        <?php endif; ?>

        <div class="space-y-2 text-gray-700 text-sm">
            <p>
            <i class="fas fa-id-badge text-green-400 mr-1"></i> 
            <strong>Brand & Model:</strong> 
            <?php echo htmlspecialchars($trip['brand'] . ' ' . $trip['model']); ?>
            </p>
            <p>
            <i class="fas fa-car text-green-400 mr-1"></i> 
            <strong>Plate Number:</strong> 
            <?php echo htmlspecialchars($trip['plate_number']); ?>
            </p>
            <p>
            <i class="fas fa-users text-green-400 mr-1"></i> 
            <strong>Capacity:</strong> 
            <?php echo (int)$trip['capacity']; ?> passengers
            </p>
        </div>
        </div>


        <!-- Driver Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-yellow-100 md:col-span-2">
        <h2 class="text-xl font-bold text-yellow-700 mb-4 flex items-center gap-2">
            <i class="fas fa-user-tie text-yellow-500"></i> Driver Information
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 text-sm">
            <p><i class="fas fa-user text-yellow-400 mr-1"></i> <strong>Name:</strong> <?php echo $trip['driver_name']; ?></p>
            <p><i class="fas fa-phone text-yellow-400 mr-1"></i> <strong>Phone:</strong> <?php echo $trip['driver_phone']; ?></p>
            <?php if (!empty($trip['license_number'])): ?>
            <p><i class="fas fa-id-card text-yellow-400 mr-1"></i> <strong>License:</strong> <?php echo $trip['license_number']; ?></p>
            <?php endif; ?>
            <?php if (isset($trip['driver_status'])): ?>
            <p><i class="fas fa-user-check text-yellow-400 mr-1"></i> <strong>Status:</strong>
                <?php
                echo $trip['driver_status'] == 1 ? 'Active' :
                    ($trip['driver_status'] == 2 ? 'Suspended' : 'Inactive');
                ?>
            </p>
            <?php endif; ?>
        </div>
        </div>

    </div>


    <div class="mt-10">
      <a href="trips.php" class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
        ← Back to Trip List
      </a>
    </div>
  </main>
</div>
</body>
</html>
