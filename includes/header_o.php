<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = isset($pageTitle) && $pageTitle ? $pageTitle : 'U&C Wheels Transport and Logistics';
$navLinks = [
    ['label' => 'Home', 'href' => 'index.php', 'match' => ['index.php', 'choose-service.php']],
    ['label' => 'Search Trips', 'href' => 'search.php', 'match' => ['search.php', 'booking.php']],
    ['label' => 'Track Booking', 'href' => 'track.php', 'match' => ['track.php']],
    ['label' => 'Dispatch', 'href' => 'https://dispatch.uandcwheels.com', 'match' => []],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book interstate trips, delivery services and transport logistics online with U&C Wheels.">
    <link rel="icon" type="image/jpeg" href="assets/images/UClogo.jpg">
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
                    },
                    boxShadow: {
                        soft: '0 18px 40px rgba(15, 23, 42, 0.08)',
                        hero: '0 28px 80px rgba(15, 23, 42, 0.12)'
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="app-shell text-slate-900">
<div class="bg-black text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2 text-sm">
        <p class="font-medium">Interstate trips, delivery logistics, charter and parcel support across Nigeria.</p>
        <div class="flex flex-wrap items-center gap-4 text-slate-200">
            <a href="mailto:info@uandcwheels.com" class="hover:text-white">info@uandcwheels.com</a>
        </div>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-white/10 bg-black/95 backdrop-blur-xl shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 py-4">
            <a href="index.php" class="flex items-center gap-3">
                <span class="logo-frame">
                    <img src="assets/images/UClogo.jpg" alt="U&C Wheels logo" class="h-12 w-20 object-cover">
                </span>
                <div>
                    <p class="font-display text-lg font-extrabold text-white">U&C Wheels Ltd</p>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-2">
                <?php foreach ($navLinks as $link): ?>
                    <?php
                    $isActive = in_array($currentPage, $link['match'], true);
                    $linkClass = $isActive
                        ? 'bg-white text-black'
                        : 'text-slate-300 hover:bg-white/10 hover:text-white';
                    ?>
                    <a href="<?php echo $link['href']; ?>" class="rounded-full px-4 py-2 text-sm font-semibold <?php echo $linkClass; ?>">
                        <?php echo $link['label']; ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="hidden lg:flex items-center gap-3">
                <?php if (!empty($_SESSION['logged_in'])): ?>
                    <a href="bookings.php" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">My Bookings</a>
                    <a href="logout.php" class="rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-black hover:bg-amber-300">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">Sign In</a>
                    <a href="register.php" class="rounded-full brand-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-soft">Create Account</a>
                <?php endif; ?>
            </div>

            <button type="button" id="mobile-menu-toggle" class="lg:hidden inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-3 text-white shadow-sm" aria-controls="mobile-menu" aria-expanded="false">
                <span class="visually-hidden">Open menu</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-white/10 bg-black lg:hidden">
        <div class="max-w-7xl mx-auto px-4 py-4 space-y-2">
            <?php foreach ($navLinks as $link): ?>
                <a href="<?php echo $link['href']; ?>" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white">
                    <?php echo $link['label']; ?>
                </a>
            <?php endforeach; ?>

            <?php if (!empty($_SESSION['logged_in'])): ?>
                <a href="bookings.php" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white">My Bookings</a>
                <a href="logout.php" class="block rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-black">Logout</a>
            <?php else: ?>
                <a href="login.php" class="block rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 hover:text-white">Sign In</a>
                <a href="register.php" class="block rounded-2xl brand-gradient px-4 py-3 text-sm font-semibold text-white">Create Account</a>
            <?php endif; ?>
        </div>
    </div>
</header>
