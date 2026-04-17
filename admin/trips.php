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

// Handle trip actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $trip_id = (int)(isset($_POST['trip_id']) ? $_POST['trip_id'] : 0);
    
    if ($action === 'update_status' && $trip_id) {
        $new_status = $_POST['new_status'];
        $bookingSystem->updateTripStatus($trip_id, $new_status);
        $success = 'Trip status updated successfully.';
    } elseif ($action === 'cancel_trip' && $trip_id) {
        $bookingSystem->updateTripStatus($trip_id, 'cancelled');
        $success = 'Trip cancelled successfully.';
    } elseif ($action === 'delete_trip' && isset($_POST['delete_trip_id'])) {
        $deleted = $bookingSystem->deleteTrip((int)$_POST['delete_trip_id']);
        if ($deleted) {
            $success = 'Trip deleted successfully.';
        } else {
            $error = 'Failed to delete trip.';
        }
    }
}

// Get all trips with filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$trips = $bookingSystem->getAllTripsAdmin($status_filter, $search);

$pageTitle = 'Manage Trips - Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/admin-nav.php'; ?>

    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>

        <main class="flex-1 p-8">
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Manage Trips</h2>
                        <p class="text-gray-600">View and manage all trips</p>
                    </div>
                    <a href="create_trips.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Create New Trip
                    </a>
                </div>
            </div>

            <?php if (isset($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Route, driver, bus..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">All Statuses</option>
                            <option value="scheduled" <?php echo $status_filter === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                            <option value="ongoing" <?php echo $status_filter === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Trips Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Schedule</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vehicle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fare</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($trips)): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                            </svg>
                                            <p class="text-lg font-medium">No trips found</p>
                                            <p class="text-sm">Create your first trip to get started</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($trips as $trip): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if (!empty($trip['image_path'])): ?>
                                                <img src="<?php echo $trip['image_path']; ?>" 
                                                    alt="Bus Image" 
                                                    class="w-16 h-12 object-cover rounded border" />
                                            <?php else: ?>
                                                <span class="text-xs text-gray-400 italic">No image</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <div class="font-medium">
                                                <?php echo $trip['departure_location']; ?> → <?php echo $trip['arrival_location']; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div>
                                                <div class="font-medium">Dep: <?php echo formatDate($trip['departure_time']); ?></div>
                                                <div class="text-gray-400">Arr: <?php echo formatDate($trip['estimated_arrival']); ?></div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div>
                                                <div class="font-medium"><?php echo $trip['bus_info']; ?></div>
                                                <div class="text-gray-400"><?php echo $trip['plate_number']; ?></div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $trip['driver_name']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo formatCurrency($trip['fare']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php 
                                                echo $trip['status'] === 'scheduled' ? 'bg-blue-100 text-blue-800' : 
                                                    ($trip['status'] === 'ongoing' ? 'bg-yellow-100 text-yellow-800' : 
                                                    ($trip['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')); 
                                            ?>">
                                                <?php echo ucfirst($trip['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="trip-details.php?id=<?php echo $trip['id']; ?>" class="text-blue-600 hover:text-blue-900">View</a>
                                                <a href="edit-trip.php?id=<?php echo $trip['id']; ?>" class="text-green-600 hover:text-green-900">Edit</a>
                                                <button onclick="openDeleteModal(<?php echo $trip['id']; ?>)" class="text-red-600 hover:text-red-900">Delete</button>
                                            </div>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-sm p-6">
        <h3 class="text-xl font-semibold text-red-600 mb-4">Confirm Deletion</h3>
        <p class="text-gray-700 mb-4">Are you sure you want to delete this trip? This action cannot be undone.</p>
        <form method="POST">
        <input type="hidden" name="delete_trip_id" id="delete_trip_id">
        <div class="flex justify-end space-x-3">
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</button>
            <button type="submit" name="action" value="delete_trip" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Yes, Delete</button>
        </div>
        </form>
    </div>
    </div>
<script>
  function openDeleteModal(id) {
    document.getElementById('delete_trip_id').value = id;
    document.getElementById('deleteModal').classList.remove('hidden');
  }

  function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
  }
</script>
</body>
</html>