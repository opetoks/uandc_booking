<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$auth = new Auth();
$bookingSystem = new BookingSystem();

if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    redirect('../admin/login.php');
}

$totalBookings = $bookingSystem->getTotalBookings();
$totalRevenue = $bookingSystem->getTotalRevenue();
$activeTrips = $bookingSystem->getActiveTrips();
$totalUsers = $bookingSystem->getTotalUsers();
$recentBookings = $bookingSystem->getRecentBookings(8);
$bookingInsights = $bookingSystem->getBookingInsights();

$pageTitle = 'Admin Dashboard - U&C Wheels';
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
                        },
                        accent: {
                            500: '#f97316',
                            600: '#ea580c'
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
                        <h1 class="mt-4 font-display text-3xl font-extrabold text-slate-900 sm:text-4xl">Professional control center for bookings and fleet operations.</h1>
                        <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600">
                            This dashboard is now structured for live online booking activity, cleaner monitoring and faster admin response whenever a customer makes a reservation.
                        </p>
                    </div>
                    <div class="rounded-[28px] bg-slate-950 p-5 text-white shadow-hero xl:max-w-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-300">Live alerting</p>
                        <p class="mt-3 text-lg font-bold">Keep this screen open to receive visible and audible booking notifications.</p>
                    </div>
                </div>
            </section>

            <section class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <article class="dashboard-stat p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-600">Bookings</p>
                    <p class="mt-3 font-display text-4xl font-extrabold text-slate-900"><?php echo number_format($totalBookings); ?></p>
                    <p class="mt-2 text-sm text-slate-500">All reservations processed on the platform.</p>
                </article>
                <article class="dashboard-stat p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-600">Revenue</p>
                    <p class="mt-3 font-display text-4xl font-extrabold text-slate-900"><?php echo htmlspecialchars(money($totalRevenue)); ?></p>
                    <p class="mt-2 text-sm text-slate-500">Only fully paid bookings are counted here.</p>
                </article>
                <article class="dashboard-stat p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-600">Active trips</p>
                    <p class="mt-3 font-display text-4xl font-extrabold text-slate-900"><?php echo number_format($activeTrips); ?></p>
                    <p class="mt-2 text-sm text-slate-500">Scheduled departures that have not left yet.</p>
                </article>
                <article class="dashboard-stat p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-primary-600">Customers</p>
                    <p class="mt-3 font-display text-4xl font-extrabold text-slate-900"><?php echo number_format($totalUsers); ?></p>
                    <p class="mt-2 text-sm text-slate-500">Registered users stored in the booking system.</p>
                </article>
            </section>

            <section class="mt-8 grid gap-6 2xl:grid-cols-[0.78fr,1.22fr]">
                <div class="soft-card p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="mt-4 font-display text-2xl font-extrabold text-slate-900">Today at a glance</h2>
                        </div>
                        <a href="bookings.php" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Open bookings</a>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-[24px] bg-slate-50 p-5">
                            <p class="text-sm font-semibold text-slate-500">Bookings in last 24 hours</p>
                            <p class="mt-3 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['last_24_hours']); ?></p>
                        </div>
                        <div class="rounded-[24px] bg-slate-50 p-5">
                            <p class="text-sm font-semibold text-slate-500">Pending payments</p>
                            <p class="mt-3 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['pending_payments']); ?></p>
                        </div>
                        <div class="rounded-[24px] bg-slate-50 p-5">
                            <p class="text-sm font-semibold text-slate-500">Confirmed bookings</p>
                            <p class="mt-3 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['confirmed_bookings']); ?></p>
                        </div>
                        <div class="rounded-[24px] bg-slate-50 p-5">
                            <p class="text-sm font-semibold text-slate-500">Cancelled bookings</p>
                            <p class="mt-3 font-display text-3xl font-extrabold text-slate-900"><?php echo number_format($bookingInsights['cancelled_bookings']); ?></p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-display text-xl font-bold text-slate-900">Live notification feed</h3>
                        <div class="notification-list mt-4" data-notification-feed>
                            <div class="notification-item text-sm text-slate-500">Checking for recent bookings.</div>
                        </div>
                    </div>
                </div>

                <div class="soft-card p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="mt-4 font-display text-2xl font-extrabold text-slate-900">Latest bookings</h2>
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
                                    <th class="px-4 py-3">Amount</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($recentBookings as $booking): ?>
                                    <tr>
                                        <td class="px-4 py-4 text-sm font-semibold text-slate-900"><?php echo htmlspecialchars($booking['booking_reference']); ?></td>
                                        <td class="px-4 py-4 text-sm text-slate-600">
                                            <div class="font-semibold text-slate-900"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                            <div><?php echo htmlspecialchars($booking['user_email']); ?></div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-600"><?php echo htmlspecialchars($booking['departure_location'] . ' to ' . $booking['arrival_location']); ?></td>
                                        <td class="px-4 py-4 text-sm text-slate-600"><?php echo htmlspecialchars(formatDate($booking['departure_time'])); ?></td>
                                        <td class="px-4 py-4 text-sm font-semibold text-slate-900"><?php echo htmlspecialchars(money($booking['amount_paid'])); ?></td>
                                        <td class="px-4 py-4">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking['status'] === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'); ?>">
                                                <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
