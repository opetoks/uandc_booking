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

$success = '';
$error = '';

// Handle driver actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add_driver') {
        $name = sanitizeInput($_POST['name']);
        $license_number = sanitizeInput($_POST['license_number']);
        $phone = sanitizeInput($_POST['phone']);
        $email = sanitizeInput($_POST['email']);
        $address = sanitizeInput($_POST['address']);
        $hire_date = $_POST['hire_date'];
        $status = sanitizeInput($_POST['status']);
        
        if ($bookingSystem->addDriver($name, $license_number, $phone, $email, $address, $hire_date, $status)) {
            $success = 'Driver added successfully!';
        } else {
            $error = 'Failed to add driver. Please try again.';
        }
    } elseif ($action === 'update_driver_status') {
        $driver_id = (int)$_POST['driver_id'];
        $new_status = sanitizeInput($_POST['new_status']);
        
        if ($bookingSystem->updateDriverStatus($driver_id, $new_status)) {
            $success = 'Driver status updated successfully!';
        } else {
            $error = 'Failed to update driver status.';
        }
    }
}

// Get all drivers with filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '1';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$drivers = $bookingSystem->getAllDriversAdmin($status_filter, $search);


$pageTitle = 'Driver Management - Admin';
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
                        <h2 class="text-3xl font-bold text-gray-900">Driver Management</h2>
                        <p class="text-gray-600">Manage your drivers and their information</p>
                    </div>
                    <button onclick="openAddDriverModal()" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Driver
                    </button>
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

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Name, license, phone..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                            <option value="">All Statuses</option>
                            <option value="1" <?php echo $status_filter === 'active' ? 'selected' : '1'; ?>>Active</option>
                            <option value="0" <?php echo $status_filter === 'inactive' ? 'selected' : '0'; ?>>Inactive</option>
                            <option value="2" <?php echo $status_filter === 'suspended' ? 'selected' : '1'; ?>>Suspended</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drivers Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">License</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hire Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($drivers)): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <p class="text-lg font-medium">No drivers found</p>
                                            <p class="text-sm">Add your first driver to get started</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($drivers as $driver): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                                        <span class="text-primary-600 font-medium text-sm">
                                                            <?php echo strtoupper(substr($driver['name'], 0, 2)); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900"><?php echo $driver['name']; ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo isset($driver['email']) ? $driver['email'] : 'No email'; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo $driver['license_number']; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div><?php echo $driver['phone']; ?></div>
                                            <?php if (isset($driver['address'])): ?>
                                                <div class="text-xs text-gray-400"><?php echo $driver['address']; ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo isset($driver['hire_date']) ? formatDate($driver['hire_date']) : 'N/A'; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php 
                                                echo $driver['is_active'] === '1' ? 'bg-green-100 text-green-800' : 
                                                    ($driver['is_active'] === '2' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'); 
                                            ?>">
                                                <?php if ($driver['is_active'] == '1') { echo ucfirst('Active'); } elseif ($driver['is_active'] == 0) { echo ucfirst('Inactive'); }else{ echo ucfirst('Suspended'); }; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="driver-details.php?id=<?php echo $driver['id']; ?>" 
                                                   class="text-primary-600 hover:text-primary-900">View</a>
                                                <button onclick="editDriver(<?php echo $driver['id']; ?>)" 
                                                        class="text-green-600 hover:text-green-900">Edit</button>
                                                <div class="relative">
                                                    <button onclick="toggleDriverStatusMenu(<?php echo $driver['id']; ?>)" 
                                                            class="text-gray-600 hover:text-gray-900">Status</button>
                                                    <div id="driver-status-menu-<?php echo $driver['id']; ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                                                        <form method="POST" class="p-2">
                                                            <input type="hidden" name="action" value="update_driver_status">
                                                            <input type="hidden" name="driver_id" value="<?php echo $driver['id']; ?>">
                                                            <button type="submit" name="new_status" value="1" 
                                                                    class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                                Mark as Active
                                                            </button>
                                                            <button type="submit" name="new_status" value="0" 
                                                                    class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                                Mark as Inactive
                                                            </button>
                                                            <button type="submit" name="new_status" value="2" 
                                                                    class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                                Suspend Driver
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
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
    
    <!-- Edit Driver Modal -->
    <div id="editDriverModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Edit Driver</h3>
                    <button onclick="closeEditDriverModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="edit_driver">
                    <input type="hidden" name="driver_id" id="edit_driver_id">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="name" id="edit_name" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">License Number *</label>
                            <input type="text" name="license_number" id="edit_license" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" name="phone" id="edit_phone" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" id="edit_email"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea name="address" id="edit_address" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hire Date</label>
                            <input type="date" name="hire_date" id="edit_hire_date"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" id="edit_status" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                                <option value="2">Suspended</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeEditDriverModal()"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit"
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Driver Modal -->
    <div id="addDriverModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Add New Driver</h3>
                    <button onclick="closeAddDriverModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add_driver">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="name" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">License Number *</label>
                            <input type="text" name="license_number" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" name="phone" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                            <textarea name="address" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hire Date</label>
                            <input type="date" name="hire_date" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                                <option value="2">Suspended</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeAddDriverModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                            Add Driver
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
       
    </script>
                                          
    <script>
        function openAddDriverModal() {
            document.getElementById('addDriverModal').classList.remove('hidden');
        }

        function closeAddDriverModal() {
            document.getElementById('addDriverModal').classList.add('hidden');
        }

        function toggleDriverStatusMenu(driverId) {
            const menu = document.getElementById('driver-status-menu-' + driverId);
            menu.classList.toggle('hidden');
        }

        const driverData = <?php echo json_encode($drivers); ?>;

        function editDriver(id) {
            const d = driverData.find(d => d.id == id);
            if (!d) return;

            document.querySelector('#edit_driver_id').value = d.id;
            document.querySelector('#edit_name').value = d.name;
            document.querySelector('#edit_license').value = d.license_number;
            document.querySelector('#edit_phone').value = d.phone;
            document.querySelector('#edit_email').value = d.email ?? '';
            document.querySelector('#edit_address').value = d.address ?? '';
            document.querySelector('#edit_hire_date').value = d.hire_date ?? '';
            document.querySelector('#edit_status').value = d.is_active;

            document.querySelector('#editDriverModal').classList.remove('hidden');
        }

        function closeEditDriverModal() {
            document.querySelector('#editDriverModal').classList.add('hidden');
        }

        // function editDriver(driverId) {
        //     // Implement edit functionality
        //     alert('Edit functionality to be implemented');
        // }

        // Close status menus when clicking outside
        document.addEventListener('click', function(event) {
            const statusMenus = document.querySelectorAll('[id^="driver-status-menu-"]');
            statusMenus.forEach(menu => {
                if (!menu.contains(event.target) && !event.target.closest('button[onclick^="toggleDriverStatusMenu"]')) {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>