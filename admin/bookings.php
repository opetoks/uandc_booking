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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $bookingId = (int) ($_POST['booking_id'] ?? 0);

    if ($action === 'approve_payment' && $bookingId) {
        $bookingSystem->updatePaymentStatus($bookingId, 'paid');
        $success = 'Payment approved successfully.';
    } elseif ($action === 'cancel_booking' && $bookingId) {
        $bookingSystem->cancelBooking($bookingId);
        $success = 'Booking cancelled successfully.';
    } elseif ($action === 'send_reminder' && $bookingId) {
        $booking = $bookingSystem->getBookingById($bookingId);
        if ($booking) {
            require_once '../includes/email.php';
            sendBookingReminder($booking);
            $success = 'Reminder email sent successfully.';
        }
    }
}

$statusFilter = $_GET['status'] ?? '';
$paymentFilter = $_GET['payment'] ?? '';
$search = $_GET['search'] ?? '';

$bookings = $bookingSystem->getAllBookingsAdmin($statusFilter, $paymentFilter, $search);
$bookingInsights = $bookingSystem->getBookingInsights();
$pageTitle = 'Manage Bookings - Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="icon" type="image/jpeg" href="../assets/images/UClogo.jpg">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f5f8ff',
                            100: '#dbe8ff',
                            500: '#1f6fff',
                            600: '#0a56db',
                            700: '#0d469f',
                            900: '#0b1736'
                        }
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-shell" data-admin-notify-url="notifications.php">
    <?php include 'includes/admin-nav.php'; ?>

    <div class="admin-layout max-w-[1600px] mx-auto">
        <?php include 'includes/admin-sidebar.php'; ?>

        <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <section class="soft-card p-6 md:p-8">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                    <div>
                        <h1 class="mt-4 font-display text-3xl font-extrabold text-slate-900 sm:text-4xl">Manage every reservation from one responsive admin screen.</h1>
                        <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600">
                            Review passengers, monitor payment state and react to new online bookings immediately through the live admin alert system.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-[24px] bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Pending payments</p>
                            <p class="mt-2 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['pending_payments']); ?></p>
                        </div>
                        <div class="rounded-[24px] bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Confirmed</p>
                            <p class="mt-2 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['confirmed_bookings']); ?></p>
                        </div>
                        <div class="rounded-[24px] bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Last 24 hours</p>
                            <p class="mt-2 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['last_24_hours']); ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <?php if ($success): ?>
                <div class="mt-6 rounded-[24px] border border-green-200 bg-green-50 px-5 py-4 text-sm font-semibold text-green-700">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <section class="mt-6 soft-card p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h2 class="mt-4 font-display text-2xl font-extrabold text-slate-900">Search by passenger, reference or payment state.</h2>
                    </div>
                    <p class="text-sm text-slate-500">New reservations also appear in the alert panel at the top right.</p>
                </div>

                <form method="GET" class="mt-6 grid gap-4 lg:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Search</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Reference, passenger or email" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100">
                            <option value="">All statuses</option>
                            <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Payment</label>
                        <select name="payment" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-100">
                            <option value="">All payment states</option>
                            <option value="pending" <?php echo $paymentFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="paid" <?php echo $paymentFilter === 'paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="failed" <?php echo $paymentFilter === 'failed' ? 'selected' : ''; ?>>Failed</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-950 px-5 py-3 font-semibold text-white hover:bg-slate-800">
                            Apply filters
                        </button>
                    </div>
                </form>
            </section>

            <section class="mt-6 soft-card p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="mt-4 font-display text-2xl font-extrabold text-slate-900"><?php echo number_format(count($bookings)); ?> booking records</h2>
                    </div>
                    <div class="hidden lg:block">
                        <div class="notification-list max-w-md" data-notification-feed>
                            <div class="notification-item text-sm text-slate-500">Checking for new bookings.</div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-6">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead>
                            <tr class="text-left text-xs font-bold uppercase tracking-[0.16em] text-slate-400">
                                <th class="px-4 py-3">Reference</th>
                                <th class="px-4 py-3">Passenger</th>
                                <th class="px-4 py-3">Route</th>
                                <th class="px-4 py-3">Departure</th>
                                <th class="px-4 py-3">Seat</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Payment</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td class="px-4 py-4 align-top text-sm font-semibold text-slate-900"><?php echo htmlspecialchars($booking['booking_reference']); ?></td>
                                    <td class="px-4 py-4 align-top text-sm text-slate-600">
                                        <div class="font-semibold text-slate-900"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                        <div><?php echo htmlspecialchars($booking['user_email']); ?></div>
                                    </td>
                                    <td class="px-4 py-4 align-top text-sm text-slate-600"><?php echo htmlspecialchars($booking['departure_location'] . ' to ' . $booking['arrival_location']); ?></td>
                                    <td class="px-4 py-4 align-top text-sm text-slate-600"><?php echo htmlspecialchars(formatDate($booking['departure_time'])); ?></td>
                                    <td class="px-4 py-4 align-top text-sm font-semibold text-slate-900"><?php echo htmlspecialchars($booking['seat_number']); ?></td>
                                    <td class="px-4 py-4 align-top text-sm font-semibold text-slate-900"><?php echo htmlspecialchars(money($booking['amount_paid'])); ?></td>
                                    <td class="px-4 py-4 align-top">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $booking['payment_status'] === 'paid' ? 'bg-green-100 text-green-700' : ($booking['payment_status'] === 'failed' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'); ?>">
                                            <?php echo htmlspecialchars(ucfirst($booking['payment_status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700'); ?>">
                                            <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap gap-2 text-sm">
                                            <a href="booking-details.php?id=<?php echo (int) $booking['id']; ?>" class="rounded-full border border-slate-300 px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50">View</a>

                                            <?php if ($booking['payment_status'] === 'pending'): ?>
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="approve_payment">
                                                    <input type="hidden" name="booking_id" value="<?php echo (int) $booking['id']; ?>">
                                                    <button type="submit" class="rounded-full bg-green-600 px-3 py-1.5 font-semibold text-white hover:bg-green-700">Approve Payment</button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($booking['status'] === 'confirmed'): ?>
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="send_reminder">
                                                    <input type="hidden" name="booking_id" value="<?php echo (int) $booking['id']; ?>">
                                                    <button type="submit" class="rounded-full bg-primary-600 px-3 py-1.5 font-semibold text-white hover:bg-primary-700">Send Reminder</button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($booking['status'] === 'confirmed'): ?>
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="cancel_booking">
                                                    <input type="hidden" name="booking_id" value="<?php echo (int) $booking['id']; ?>">
                                                    <button type="submit" class="rounded-full bg-red-600 px-3 py-1.5 font-semibold text-white hover:bg-red-700" onclick="return confirmCancellation();">Cancel</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
