<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

// Protect route
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('login.php');
}

// Get driver ID
$driver_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$driver = $bookingSystem->getDriverById($driver_id);
$driverTrips = $bookingSystem->getTripsByDriverId($driver_id);


if (!$driver) {
    echo "<div class='p-8 text-center text-red-600 text-xl'>Driver not found or has been removed.</div>";
    exit;
}

$pageTitle = 'Driver Details - ' . $driver['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <?php include 'includes/admin-nav.php'; ?>
    <div class="flex">
        <?php include 'includes/admin-sidebar.php'; ?>

        <main class="flex-1 p-8">
            <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Driver Profile</h1>
                    <a href="drivers-management.php" class="text-sm text-primary-600 hover:underline">← Back to list</a>
                </div>

                <div class="space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Basic Info</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2 text-gray-700">
                            <p><span class="font-medium">Full Name:</span> <?= htmlspecialchars($driver['name']) ?></p>
                            <p><span class="font-medium">License Number:</span> <?= htmlspecialchars($driver['license_number']) ?></p>
                            <p><span class="font-medium">Phone:</span> <?= htmlspecialchars($driver['phone']) ?></p>
                            <p><span class="font-medium">Email:</span> <?= isset($driver['email']) ? $driver['email'] : 'N/A' ?></p>
                            <p><span class="font-medium">Address:</span> <?= isset($driver['address']) ? $driver['address'] : 'N/A' ?></p>
                            <p><span class="font-medium">Hire Date:</span> <?//= $driver['hire_date'] ? formatDate($driver['hire_date']) : 'N/A' ?></p>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Status</h2>
                        <div class="mt-2">
                            <?php
                                $status = $driver['is_active'];
                                $statusLabel = $status == 1 ? 'Active' : ($status == 2 ? 'Suspended' : 'Inactive');
                                $statusColor = $status == 1 ? 'green' : ($status == 2 ? 'red' : 'gray');
                            ?>
                            <span class="inline-block px-3 py-1 text-sm font-semibold bg-<?= $statusColor ?>-100 text-<?= $statusColor ?>-800 rounded-full">
                                <?= $statusLabel ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Timestamps</h2>
                        <div class="text-sm text-gray-600 mt-2">
                            <p><span class="font-medium">Created:</span> <?= formatDate($driver['createdAt']) ?></p>
                            <p><span class="font-medium">Last Updated:</span> <?= formatDate($driver['updatedAt']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($driverTrips)): ?>
            <div class="mt-10">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Assigned Trips</h2>
                <div class="overflow-x-auto bg-white rounded-xl shadow">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-sm text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium">Trip</th>
                                <th class="px-4 py-3 text-left font-medium">Bus</th>
                                <th class="px-4 py-3 text-left font-medium">Departure</th>
                                <th class="px-4 py-3 text-left font-medium">Arrival</th>
                                <th class="px-4 py-3 text-left font-medium">Fare</th>
                                <th class="px-4 py-3 text-left font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            <?php foreach ($driverTrips as $trip): ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <?= htmlspecialchars($trip['departure_location']) ?> →
                                        <?= htmlspecialchars($trip['arrival_location']) ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?= $trip['brand'] . ' ' . $trip['model'] ?><br>
                                        <span class="text-xs text-gray-500"><?= $trip['plate_number'] ?></span>
                                    </td>
                                    <td class="px-4 py-3"><?= formatDateTime($trip['departure_time']) ?></td>
                                    <td class="px-4 py-3"><?= formatDateTime($trip['estimated_arrival']) ?></td>
                                    <td class="px-4 py-3">₦<?= number_format($trip['fare'], 2) ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            <?= $trip['status'] === 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' ?>
                                            <?= $trip['status'] === 'ongoing' ? 'bg-blue-100 text-blue-800' : '' ?>
                                            <?= $trip['status'] === 'completed' ? 'bg-green-100 text-green-800' : '' ?>
                                            <?= $trip['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : '' ?>">
                                            <?= ucfirst($trip['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="mt-10 text-center text-gray-600">
                <p class="text-sm">This driver has not been assigned to any trips yet.</p>
            </div>
        <?php endif; ?>

        </main>
    </div>
</body>
</html>