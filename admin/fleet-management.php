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

// Handle fleet actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add_bus') {
        $plate_number = sanitizeInput($_POST['plate_number']);
        $brand = sanitizeInput($_POST['brand']);
        $model = sanitizeInput($_POST['model']);
        $capacity = (int)$_POST['capacity'];
        $status = sanitizeInput($_POST['status']);
        
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['bus_image']) && $_FILES['bus_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/images/buses/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['bus_image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('bus_') . '.' . $file_extension;
            $upload_path = $upload_dir . $filename;
            
            if (move_uploaded_file($_FILES['bus_image']['tmp_name'], $upload_path)) {
                $image_path = 'assets/images/buses/' . $filename;
            }
        }
        
        if ($bookingSystem->addBus($plate_number, $brand, $model, $capacity, $status, $image_path)) {
            $success = 'Bus added successfully!';
        } else {
            $error = 'Failed to add bus. Please try again.';
        }
    } elseif ($action === 'update_bus_status') {
        $bus_id = (int)$_POST['bus_id'];
        $new_status = sanitizeInput($_POST['new_status']);
        
        if ($bookingSystem->updateBusStatus($bus_id, $new_status)) {
            $success = 'Bus status updated successfully!';
        } else {
            $error = 'Failed to update bus status.';
        }
    } elseif ($action === 'edit_bus') {
        $bus_id = (int)$_POST['bus_id'];
        $plate_number = sanitizeInput($_POST['plate_number']);
        $brand = sanitizeInput($_POST['brand']);
        $model = sanitizeInput($_POST['model']);
        $capacity = (int)$_POST['capacity'];
        $status = sanitizeInput($_POST['status']);
        
        // Handle new image upload
        $image_path = null;
        if (isset($_FILES['bus_image']) && $_FILES['bus_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/buses/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = pathinfo($_FILES['bus_image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('bus_') . '.' . $file_extension;
            $upload_path = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['bus_image']['tmp_name'], $upload_path)) {
                $image_path = '../assets/buses/' . $filename;
            }
        }

        $result = $bookingSystem->updateBus($bus_id, $plate_number, $brand, $model, $capacity, $status, $image_path);

        if ($result) {
            $success = 'Bus updated successfully!';
        } else {
            $error = 'Failed to update bus.';
        }
    }
}

// Get all buses with filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$buses = $bookingSystem->getAllBusesAdmin($status_filter, $search);

$pageTitle = 'Fleet Management - Admin';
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
                        <h2 class="text-3xl font-bold text-gray-900">Fleet Management</h2>
                        <p class="text-gray-600">Manage your bus fleet and vehicle information</p>
                    </div>
                    <button onclick="openAddBusModal()" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition duration-200">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Bus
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
                               placeholder="Plate number, brand, model..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-1 focus:ring-primary-500">
                            <option value="">All Statuses</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="maintenance" <?php echo $status_filter === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                            <option value="retired" <?php echo $status_filter === 'retired' ? 'selected' : ''; ?>>Retired</option>
                        </select>

                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 px-4 rounded-lg">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Fleet Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($buses)): ?>
                    <div class="col-span-full bg-white rounded-xl shadow-sm p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Buses Found</h3>
                        <p class="text-gray-600 mb-4">Add your first bus to get started</p>
                        <button onclick="openAddBusModal()" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                            Add Bus
                        </button>
                    </div>
                <?php else: ?>
                    <?php foreach ($buses as $bus): ?>
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition duration-200">
                            <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                                <?php if ($bus['image_path']): ?>
                                    <img src="<?php echo $bus['image_path']; ?>" alt="<?php echo $bus['brand'] . ' ' . $bus['model']; ?>" 
                                         class="w-full h-48 object-cover">
                                <?php else: ?>
                                    <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-xl font-semibold text-gray-900">
                                        <?php echo $bus['brand'] . ' ' . $bus['model']; ?>
                                    </h3>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?php 
                                        echo $bus['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                                            ($bus['status'] === 'maintenance' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                                    ?>">
                                        <?php echo ucfirst($bus['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="space-y-2 text-sm text-gray-600 mb-4">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                        </svg>
                                        <span class="font-medium">Plate:</span> <?php echo $bus['plate_number']; ?>
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <span class="font-medium">Capacity:</span> <?php echo $bus['capacity']; ?> seats
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="font-medium">Added:</span> <?php echo formatDate($bus['createdAt']); ?>
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <button onclick="editBus(<?php echo $bus['id']; ?>)" 
                                            class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-2 px-3 rounded-lg text-sm font-medium transition duration-200">
                                        Edit
                                    </button>
                                    <div class="relative">
                                        <button onclick="toggleStatusMenu(<?php echo $bus['id']; ?>)" 
                                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-3 rounded-lg text-sm font-medium transition duration-200">
                                            Status
                                        </button>
                                        <div id="status-menu-<?php echo $bus['id']; ?>" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                                            <form method="POST" class="p-2">
                                                <input type="hidden" name="action" value="update_bus_status">
                                                <input type="hidden" name="bus_id" value="<?php echo $bus['id']; ?>">
                                                <button type="submit" name="new_status" value="active" 
                                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                    Mark as Active
                                                </button>
                                                <button type="submit" name="new_status" value="maintenance" 
                                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                    Mark as Maintenance
                                                </button>
                                                <button type="submit" name="new_status" value="retired" 
                                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded">
                                                    Mark as Retired
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Bus Modal -->
    <div id="addBusModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Add New Bus</h3>
                    <button onclick="closeAddBusModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="add_bus">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Plate Number *</label>
                            <input type="text" name="plate_number" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Brand *</label>
                            <input type="text" name="brand" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Model *</label>
                            <input type="text" name="model" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity *</label>
                            <input type="number" name="capacity" min="1" max="100" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                <option value="active">Active</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bus Image</label>
                            <input type="file" name="bus_image" accept="image/*" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeAddBusModal()" 
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">
                            Add Bus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Bus Modal -->
    <div id="editBusModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Edit Bus</h3>
                    <button onclick="closeEditBusModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="action" value="edit_bus">
                    <input type="hidden" name="bus_id" id="edit_bus_id">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Plate Number *</label>
                            <input type="text" name="plate_number" id="edit_plate_number" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Brand *</label>
                            <input type="text" name="brand" id="edit_brand" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Model *</label>
                            <input type="text" name="model" id="edit_model" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacity *</label>
                            <input type="number" name="capacity" id="edit_capacity" min="1" max="100" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" id="edit_status" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                                <option value="active">Active</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Replace Image</label>
                            <input type="file" name="bus_image" accept="image/*" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeEditBusModal()" 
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


    <script>
        function openAddBusModal() {
            document.getElementById('addBusModal').classList.remove('hidden');
        }

        function closeAddBusModal() {
            document.getElementById('addBusModal').classList.add('hidden');
        }

        function toggleStatusMenu(busId) {
            const menu = document.getElementById('status-menu-' + busId);
            menu.classList.toggle('hidden');
        }

        // function editBus(busId) {
        //     // Implement edit functionality
        //     alert('Edit functionality to be implemented');
        // }

        function editBus(busId) {
            const bus = <?php echo json_encode($buses); ?>.find(b => b.id == busId);
            if (!bus) return;

            document.getElementById('edit_bus_id').value = bus.id;
            document.getElementById('edit_plate_number').value = bus.plate_number;
            document.getElementById('edit_brand').value = bus.brand;
            document.getElementById('edit_model').value = bus.model;
            document.getElementById('edit_capacity').value = bus.capacity;
            document.getElementById('edit_status').value = bus.status;

            document.getElementById('editBusModal').classList.remove('hidden');
        }

        function closeEditBusModal() {
            document.getElementById('editBusModal').classList.add('hidden');
        }



        // Close status menus when clicking outside
        document.addEventListener('click', function(event) {
            const statusMenus = document.querySelectorAll('[id^="status-menu-"]');
            statusMenus.forEach(menu => {
                if (!menu.contains(event.target) && !event.target.closest('button[onclick^="toggleStatusMenu"]')) {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>