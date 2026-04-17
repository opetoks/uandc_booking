<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

$locations = $bookingSystem->getAllLocations(); 
$drivers = $bookingSystem->getAllDrivers();     

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('login.php');
}

$trip_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$trip = $bookingSystem->getTripById($trip_id);

if (!$trip) {
    echo "Trip not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle image upload
    if (!empty($_FILES['bus_image']['name'])) {
        $imageName = uniqid('bus_') . '_' . basename($_FILES['bus_image']['name']);
        $targetPath = '../assets/buses/' . $imageName;
        if (move_uploaded_file($_FILES['bus_image']['tmp_name'], $targetPath)) {
            $_POST['image_path'] = $imageName;
        }
    } else {
        $_POST['image_path'] = $trip['image_path']; // keep existing
    }

    $updated = $bookingSystem->updateTrip($trip_id, $_POST);
    if ($updated) {
        redirect("trip-details.php?id=$trip_id");
    } else {
        $error = "Failed to update trip.";
    }
}

$pageTitle = "Edit Trip";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?php echo $pageTitle; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 text-gray-800">
  <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Trip</h2>

    <?php if (isset($error)): ?>
      <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">

        <!-- Departure Location -->
        <div>
            <label class="block text-sm font-medium mb-1">Departure Location</label>
            <select name="departure_location_id" required class="w-full px-3 py-2 border rounded">
            <?php foreach ($locations as $loc): ?>
                <option value="<?php echo $loc['id']; ?>" <?= $loc['id'] == $trip['departure_location_id'] ? 'selected' : ''; ?>>
                <?php echo $loc['name']; ?>
                </option>
            <?php endforeach; ?>
            </select>
        </div>

        <!-- Arrival Location -->
        <div>
            <label class="block text-sm font-medium mb-1">Arrival Location</label>
            <select name="arrival_location_id" required class="w-full px-3 py-2 border rounded">
            <?php foreach ($locations as $loc): ?>
                <option value="<?php echo $loc['id']; ?>" <?= $loc['id'] == $trip['arrival_location_id'] ? 'selected' : ''; ?>>
                <?php echo $loc['name']; ?>
                </option>
            <?php endforeach; ?>
            </select>
        </div>

        <!-- Driver -->
        <div>
            <label class="block text-sm font-medium mb-1">Driver</label>
            <select name="driver_id" required class="w-full px-3 py-2 border rounded">
            <?php foreach ($drivers as $driver): ?>
                <option value="<?php echo $driver['id']; ?>" <?= $driver['id'] == $trip['driver_id'] ? 'selected' : ''; ?>>
                <?php echo $driver['name'] . ' (' . $driver['license_number'] . ')'; ?>
                </option>
            <?php endforeach; ?>
            </select>
        </div>

        <!-- Fare -->
        <div>
            <label class="block text-sm font-medium mb-1">Fare (₦)</label>
            <input type="number" name="fare" value="<?php echo $trip['fare']; ?>" required class="w-full px-3 py-2 border rounded" />
        </div>

        <!-- Departure Time -->
        <div>
            <label class="block text-sm font-medium mb-1">Departure Time</label>
            <input type="datetime-local" name="departure_time" value="<?php echo date('Y-m-d\TH:i', strtotime($trip['departure_time'])); ?>" required class="w-full px-3 py-2 border rounded" />
        </div>

        <!-- Estimated Arrival -->
        <div>
            <label class="block text-sm font-medium mb-1">Estimated Arrival</label>
            <input type="datetime-local" name="estimated_arrival" value="<?php echo date('Y-m-d\TH:i', strtotime($trip['estimated_arrival'])); ?>" required class="w-full px-3 py-2 border rounded" />
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 border rounded">
            <option value="scheduled" <?= $trip['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
            <option value="ongoing" <?= $trip['status'] === 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
            <option value="completed" <?= $trip['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
            <option value="cancelled" <?= $trip['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <!-- Existing Image -->
        <?php if (!empty($trip['image_path'])): ?>
            <div>
            <label class="block text-sm font-medium mb-1">Current Bus Image</label>
            <img src="<?php echo $trip['image_path']; ?>" alt="Bus Image" class="w-full h-40 object-cover rounded border mb-2">
            </div>
        <?php endif; ?>

        <!-- New Image Upload -->
        <div>
            <label class="block text-sm font-medium mb-1">Change Bus Image</label>
            <input type="file" name="bus_image" accept="image/*" class="w-full px-3 py-2 border rounded bg-white" onchange="previewImage(event)" />
            <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image</p>
            <img id="preview" class="hidden mt-4 w-full h-40 object-cover rounded border" />
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Changes
        </button>
    </form>

  </div>

  <script>
    function previewImage(event) {
      const reader = new FileReader();
      reader.onload = function () {
        const preview = document.getElementById('preview');
        preview.src = reader.result;
        preview.classList.remove('hidden');
      };
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>
</body>
</html>