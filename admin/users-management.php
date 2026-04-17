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
    if (isset($_POST['access_code'])) {
        if ($_POST['access_code'] === 'itadmin@123') {
            $_SESSION['access_code_verified'] = true;
            echo json_encode(['success' => true]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid access code.']);
            exit;
        }
    }

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'update_role') {
        $userId = (int)$_POST['user_id'];
        $newRole = sanitizeInput($_POST['role']);

        if ($bookingSystem->updateUserRole($userId, $newRole)) {
            $success = 'User role updated successfully!';
        } else {
            $error = 'Failed to update user role.';
        }
    }

    if ($action === 'add_user') {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $role = sanitizeInput($_POST['role']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        if ($bookingSystem->addUser($name, $email, $phone, $role, $password)) {
            $success = "User created successfully!";
        } else {
            $error = "Failed to create user. Email might already exist.";
        }
    }

}

$users = $bookingSystem->getAllUsers();
$pageTitle = 'User Management';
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
        <h1 class="text-3xl font-bold text-gray-900">User Management</h1>
        <p class="text-gray-600">Manage system users and assign roles</p>
      </div>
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
      <button onclick="openAddUserModal()" class="mb-6 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
      + Add New User
      </button>

      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
        <?php foreach ($users as $user): ?>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($user['name']) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= isset($user['phone']) ? htmlspecialchars($user['phone']) : '080xxxxxx' ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars(ucfirst($user['is_admin'])) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <button onclick='editUser(<?= json_encode($user) ?>)'
                      class="text-blue-600 hover:text-blue-900">Edit Role</button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Edit Role Modal -->
<div id="editUserModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 overflow-y-auto">
  <div class="relative top-20 mx-auto w-full max-w-md p-6 bg-white rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-lg font-semibold text-gray-800">Edit User Role</h2>
      <button onclick="closeEditUserModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
    </div>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="action" value="update_role">
      <input type="hidden" name="user_id" id="edit_user_id">
      <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role" id="edit_user_role" required
                class="w-full border px-3 py-2 rounded focus:ring focus:ring-primary-500">
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
          <option value="user">User</option>
        </select>
      </div>
      <div class="flex justify-end gap-4">
        <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded">Update Role</button>
      </div>
    </form>
  </div>
</div>

<!-- Access Code Modal -->
<?php if (!isset($_SESSION['access_code_verified'])): ?>
<div id="accessCodeModal" class="fixed inset-0 bg-gray-700 bg-opacity-50 z-50 flex items-center justify-center">
  <div class="bg-white p-6 rounded shadow-md w-full max-w-sm">
    <h2 class="text-lg font-semibold mb-4">Enter Access Code</h2>
    <div id="accessCodeError" class="text-red-600 mb-2 hidden">Invalid code. Try again.</div>
    <input type="password" id="access_code" placeholder="Access Code" class="w-full mb-4 px-3 py-2 border border-gray-300 rounded">
    <button onclick="submitAccessCode()" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Submit</button>
  </div>
</div>
<?php endif; ?>
<!-- Add new user modal -->
<div id="addUserModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center">
  <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
    <h2 class="text-lg font-semibold mb-4">Add New User</h2>
    <form method="POST">
      <input type="hidden" name="action" value="add_user">
      <div class="space-y-4">
        <input name="name" placeholder="Full Name" required class="w-full px-3 py-2 border rounded" />
        <input name="email" placeholder="Email" type="email" required class="w-full px-3 py-2 border rounded" />
        <input name="phone" placeholder="Phone" class="w-full px-3 py-2 border rounded" />
        <input name="password" placeholder="Password" type="password" required class="w-full px-3 py-2 border rounded" />
        <select name="role" class="w-full px-3 py-2 border rounded" required>
          <option value="customer">Customer</option>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
          <option value="super_admin">Super Admin</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" onclick="closeAddUserModal()" class="bg-gray-300 px-4 py-2 rounded">Cancel</button>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create User</button>
      </div>
    </form>
  </div>
</div>


<script>

function openAddUserModal() {
  document.getElementById('addUserModal').classList.remove('hidden');
}
function closeAddUserModal() {
  document.getElementById('addUserModal').classList.add('hidden');
}


function editUser(user) {
  document.getElementById('edit_user_id').value = user.id;
  document.getElementById('edit_user_role').value = user.role;
  document.getElementById('editUserModal').classList.remove('hidden');
}
function closeEditUserModal() {
  document.getElementById('editUserModal').classList.add('hidden');
}
function submitAccessCode() {
  const code = document.getElementById('access_code').value;
  fetch('', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'access_code=' + encodeURIComponent(code)
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('accessCodeModal').style.display = 'none';
        location.reload();
      } else {
        document.getElementById('accessCodeError').classList.remove('hidden');
      }
    });
}
</script>
</body>
</html>