<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$pageTitle = 'Home - U&C Wheels';
$bookingSystem = new BookingSystem();
$locations = $bookingSystem->getLocations();
?>
<?php include 'includes/header.php'; ?>

<main>
    <section class="section-shell">
        <div class="absolute inset-0">
            <img src="assets/images/photo-1544620347-c4fd4a3d5957.avif" alt="U&C Wheels vehicle" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-black/80"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(212,160,23,0.24),transparent_24%),radial-gradient(circle_at_left,rgba(255,255,255,0.10),transparent_30%)]"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 lg:py-28">
            <div class="hero-grid items-center">
                <div class="col-span-12 lg:col-span-7 text-white">
                    <h1 class="mt-6 font-display text-4xl font-extrabold leading-tight sm:text-5xl lg:text-6xl">
                        Move people and packages with a sharper, premium U&C Wheels experience.
                    </h1>
                
                    <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                        <a href="search.php" class="inline-flex items-center justify-center rounded-full bg-black px-7 py-4 text-base font-semibold text-white shadow-hero ring-1 ring-white/10 transition hover:bg-neutral-800">
                            Search Available Trips
                        </a>
                        <a href="choose-service.php" class="inline-flex items-center justify-center rounded-full border border-amber-400 bg-black/65 px-7 py-4 text-base font-semibold text-amber-200 backdrop-blur transition hover:bg-amber-400/15 hover:text-white">
                            Explore All Services
                        </a>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-5">
                    <div class="glass-panel rounded-[32px] p-4 sm:p-6">
                        <div class="hero-panel p-6">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h2 class="mt-2 font-display text-2xl font-extrabold text-black">Plan your next trip</h2>
                                </div>
                            </div>

                            <form action="search.php" method="GET" id="homeSearchForm" class="mt-6 grid gap-4">
                                <div>
                                    <label for="home-departure" class="mb-2 block text-sm font-semibold text-slate-700">Departure terminal</label>
                                    <select id="home-departure" name="departure" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-black focus:outline-none focus:ring-2 focus:ring-amber-200">
                                        <option value="">Choose departure city</option>
                                        <?php foreach ($locations as $location): ?>
                                            <option value="<?php echo $location['id']; ?>"><?php echo htmlspecialchars($location['name']); ?> (<?php echo htmlspecialchars($location['code']); ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div>
                                    <label for="home-arrival" class="mb-2 block text-sm font-semibold text-slate-700">Destination terminal</label>
                                    <select id="home-arrival" name="arrival" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-black focus:outline-none focus:ring-2 focus:ring-amber-200">
                                        <option value="">Choose destination city</option>
                                        <?php foreach ($locations as $location): ?>
                                            <option value="<?php echo $location['id']; ?>"><?php echo htmlspecialchars($location['name']); ?> (<?php echo htmlspecialchars($location['code']); ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div>
                                    <label for="home-date" class="mb-2 block text-sm font-semibold text-slate-700">Departure date</label>
                                    <input type="date" id="home-date" name="date" min="<?php echo date('Y-m-d'); ?>" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-black focus:outline-none focus:ring-2 focus:ring-amber-200">
                                </div>

                                <button type="submit" class="dark-button mt-2 inline-flex items-center justify-center rounded-2xl px-5 py-4 text-base font-semibold">
                                    Find Trip Options
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                <div class="metric-card text-white/95">
                    <p class="text-sm uppercase tracking-[0.18em] text-amber-300">Anywhere online</p>
                    <p class="mt-2 text-3xl font-extrabold">Guest checkout</p>
                    <p class="mt-2 text-sm text-slate-300">Customers can book even before creating an account.</p>
                </div>
                <div class="metric-card text-white/95">
                    <p class="text-sm uppercase tracking-[0.18em] text-amber-300">Business ready</p>
                    <p class="mt-2 text-3xl font-extrabold">Admin alerts</p>
                    <p class="mt-2 text-sm text-slate-300">New bookings can trigger visible and audible dashboard alerts.</p>
                </div>
                <div class="metric-card text-white/95">
                    <p class="text-sm uppercase tracking-[0.18em] text-amber-300">Responsive design</p>
                    <p class="mt-2 text-3xl font-extrabold">Mobile first</p>
                    <p class="mt-2 text-sm text-slate-300">Fast layout with clear action paths on phones and desktops.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            <article class="soft-card p-6">
                <div class="feature-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="mt-4 font-display text-xl font-bold">Trip Booking</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Search routes, compare schedules and reserve seats online in a few taps.</p>
            </article>

            <article class="soft-card p-6">
                <div class="feature-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2a4 4 0 118 0v2m-8 0h8m-8 0H7a2 2 0 01-2-2v-1a4 4 0 014-4h6a4 4 0 014 4v1a2 2 0 01-2 2h-2"></path></svg>
                </div>
                <h3 class="mt-4 font-display text-xl font-bold">Parcel Delivery</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Handle mails, parcels and priority drops with dispatch-ready service links.</p>
            </article>

            <article class="soft-card p-6">
                <div class="feature-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M5 21h14a2 2 0 002-2V8l-7-5-7 5v11a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="mt-4 font-display text-xl font-bold">Cargo & Waybill</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Position the brand for heavier logistics and organized movement requests.</p>
            </article>

            <article class="soft-card p-6">
                <div class="feature-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h5M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                </div>
                <h3 class="mt-4 font-display text-xl font-bold">Flexible Payment</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">Support terminal payment, bank transfer and future online card settlement.</p>
            </article>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="grid gap-8 lg:grid-cols-[1.15fr,0.85fr]">
            <div class="soft-card overflow-hidden">
                <div class="grid gap-0 md:grid-cols-2">
                    <div class="h-full">
                        <img src="assets/images/parcel-delivery.png" alt="Parcel delivery service" class="h-full w-full object-cover">
                    </div>
                    <div class="p-8">
                        <h2 class="mt-5 font-display text-3xl font-extrabold text-slate-900">Professional experience for passengers and delivery customers.</h2>
                        <p class="mt-5 text-base leading-8 text-slate-600">
                            The booking journey is now clearer, more premium in feel and easier to complete on mobile devices. Customers can discover routes, pick seats and submit bookings without friction.
                        </p>
                        <div class="mt-6 space-y-4 text-sm text-slate-600">
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full bg-accent-500"></span>
                                <p>Clean route search and better call-to-action placement.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full bg-accent-500"></span>
                                <p>Guest booking support for people who want to book instantly.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 rounded-full bg-accent-500"></span>
                                <p>Admin alerts for new bookings directly inside the application.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="soft-card p-8">
                <h2 class="mt-5 font-display text-3xl font-extrabold text-slate-900">Built for dependable interstate operations.</h2>
                <div class="mt-6 space-y-4">
                    <?php
                    $routes = [
                        ['Lagos', 'Abuja', 'From NGN 35,000'],
                        ['Lagos', 'Port Harcourt', 'From NGN 30,000'],
                        ['Lagos', 'Owerri', 'From NGN 18,000'],
                    ];
                    ?>
                    <?php foreach ($routes as $route): ?>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-display text-lg font-bold text-slate-900"><?php echo $route[0]; ?> to <?php echo $route[1]; ?></h3>
                                    <p class="mt-1 text-sm text-slate-500">Scheduled passenger service</p>
                                </div>
                                <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary-700 shadow-sm"><?php echo $route[2]; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="search.php" class="mt-8 inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 font-semibold text-white hover:bg-slate-800">
                    Start Booking
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
