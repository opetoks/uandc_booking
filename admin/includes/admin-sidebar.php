<?php $currentAdminPage = basename($_SERVER['PHP_SELF']); ?>
<aside id="admin-sidebar" class="admin-sidebar border-r border-white/40 bg-white/88 px-5 py-6 backdrop-blur-xl">
    <div class="rounded-[28px] bg-slate-950 p-5 text-white shadow-hero">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-300">Operations center</p>
        <h2 class="mt-3 font-display text-2xl font-extrabold">Manage trips, users and bookings in one place.</h2>
        <p class="mt-3 text-sm leading-7 text-slate-300">The dashboard now supports booking alerts so admins can react quickly to every reservation.</p>
    </div>

    <nav class="mt-6 space-y-2">
        <?php
        $links = [
            'index.php' => 'Dashboard',
            'bookings.php' => 'Manage Bookings',
            'trips.php' => 'Manage Trips',
            'fleet-management.php' => 'Fleet Management',
            'drivers-management.php' => 'Drivers',
            'location-management.php' => 'Locations',
            'users-management.php' => 'Users',
            'reports.php' => 'Reports',
        ];
        foreach ($links as $href => $label):
            $active = $currentAdminPage === $href ? 'active' : '';
        ?>
            <a href="<?php echo $href; ?>" class="admin-nav-link <?php echo $active; ?>">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 text-slate-700"><?php echo strtoupper(substr($label, 0, 1)); ?></span>
                <span><?php echo $label; ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
