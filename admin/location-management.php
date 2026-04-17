<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('login.php');
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add_location') {
        $name = sanitizeInput($_POST['name']);
        $code = sanitizeInput($_POST['code']);
        $timezone = sanitizeInput($_POST['timezone']);

        if ($bookingSystem->addLocation($name, $code, $timezone)) {
            $success = 'Location added successfully!';
        } else {
            $error = 'Failed to add location. Please try again.';
        }
    } elseif ($action === 'edit_location') {
        $id = (int)$_POST['location_id'];
        $name = sanitizeInput($_POST['name']);
        $code = sanitizeInput($_POST['code']);
        $timezone = sanitizeInput($_POST['timezone']);

        if ($bookingSystem->updateLocation($id, $name, $code, $timezone)) {
            $success = 'Location updated successfully!';
        } else {
            $error = 'Failed to update location.';
        }
    } elseif ($action === 'save_google_maps_key') {
        $key = sanitizeInput($_POST['google_maps_key']);

        if ($bookingSystem->saveSetting('google_maps_api_key', $key, 'string')) {
            $success = 'API Key updated successfully.';
        } else {
            $error = 'Failed to update API Key.';
        }
    }
}

$locations = $bookingSystem->getAllLocations();
$googleMapsKey = $bookingSystem->getSetting('google_maps_api_key');
$pageTitle = 'Location Management';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-gray-50">
<?php include 'includes/admin-nav.php'; ?>
<div class="flex">
  <?php include 'includes/admin-sidebar.php'; ?>
  <main class="flex-1 p-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Location Management</h1>
        <p class="text-gray-600">Manage operational cities and regions</p>
      </div>
      <button onclick="openAddLocationModal()"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 font-bold text-lg rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-opacity-75">
        &#10133; Add Location
      </button>
    </div>

    <?php if ($success): ?>
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <?= $success ?>
      </div>
    <?php elseif ($error): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-lg shadow mb-8">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Google Maps API Key</h2>
      <form method="POST" class="flex flex-col gap-4 md:flex-row md:items-center">
        <input type="hidden" name="action" value="save_google_maps_key">
        <input type="text" name="google_maps_key" value="<?= htmlspecialchars($googleMapsKey) ?>"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"
               placeholder="Enter your Google Maps API Key">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 font-semibold rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-75">
  &#128190; Save Google Maps API Key
</button>
      </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Timezone</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
        <?php foreach ($locations as $loc): ?>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $loc['name'] ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $loc['code'] ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $loc['timezone'] ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <button onclick='editLocation(<?= json_encode($loc) ?>)'
                      class="text-primary-600 hover:text-primary-900">Edit</button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Add Location Modal -->
<div id="addLocationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 overflow-y-auto">
  <div class="relative top-20 mx-auto w-full max-w-lg p-6 bg-white rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-800">Add New Location</h2>
      <button onclick="closeAddLocationModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
    </div>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="action" value="add_location">
      <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input name="name" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Terminal Code</label>
        <input name="code" maxlength="3" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Timezone</label>
        <input name="timezone" value="Africa/Lagos" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div class="flex justify-end gap-4">
        <button type="button" onclick="closeAddLocationModal()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 font-bold text-lg rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-opacity-75 px-4 py-2 bg-primary-600 text-white rounded">Add Location</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Location Modal -->
<div id="editLocationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 overflow-y-auto">
  <div class="relative top-20 mx-auto w-full max-w-lg p-6 bg-white rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-800">Edit Location</h2>
      <button onclick="closeEditLocationModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
    </div>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="action" value="edit_location">
      <input type="hidden" name="location_id" id="edit_location_id">
      <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input name="name" id="edit_name" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Code</label>
        <input name="code" id="edit_code" maxlength="3" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Timezone</label>
        <input name="timezone" id="edit_timezone" required class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
      </div>
      <div class="flex justify-end gap-4">
        <button type="button" onclick="closeEditLocationModal()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openAddLocationModal() {
    document.getElementById('addLocationModal').classList.remove('hidden');
  }
  function closeAddLocationModal() {
    document.getElementById('addLocationModal').classList.add('hidden');
  }

  function editLocation(loc) {
    document.getElementById('edit_location_id').value = loc.id;
    document.getElementById('edit_name').value = loc.name;
    document.getElementById('edit_code').value = loc.code;
    document.getElementById('edit_timezone').value = loc.timezone;
    document.getElementById('editLocationModal').classList.remove('hidden');
  }
  function closeEditLocationModal() {
    document.getElementById('editLocationModal').classList.add('hidden');
  }
</script>
</body>
</html>
