<?php $currentAdmin = basename($_SERVER['PHP_SELF']); ?>
<nav class="sticky top-0 z-40 border-b border-white/50 bg-white/85 backdrop-blur-xl shadow-sm">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 py-4">
            <div class="flex items-center gap-3">
                <button type="button" id="admin-sidebar-toggle" class="lg:hidden inline-flex items-center justify-center rounded-full border border-slate-200 bg-white p-3 text-slate-700 shadow-sm">
                    <span class="visually-hidden">Toggle admin menu</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"></path></svg>
                </button>
                <a href="index.php" class="flex items-center gap-3">
                    <img src="../assets/images/UClogo.jpg" alt="U&C Wheels logo" class="h-12 w-20 rounded-xl object-cover shadow-soft">
                    <div>
                        <p class="font-display text-lg font-extrabold text-slate-900">U&C Wheels Admin</p>
                        <p class="text-sm text-slate-500">Live operations and booking monitoring</p>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative">
                    <button type="button" id="admin-notifications-toggle" class="relative inline-flex items-center justify-center rounded-full border border-slate-200 bg-white p-3 text-slate-700 shadow-sm hover:bg-slate-50">
                        <span class="visually-hidden">Booking notifications</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"></path></svg>
                        <span class="notification-badge" data-notification-badge>0</span>
                    </button>

                    <div id="admin-notifications-panel" class="hidden absolute right-0 mt-3 w-[min(92vw,26rem)] rounded-[24px] border border-slate-200 bg-white p-4 shadow-hero">
                        <div class="flex items-center justify-between gap-3 px-2 pb-3">
                            <div>
                                <h3 class="font-display text-xl font-extrabold text-slate-900">Recent booking notifications</h3>
                            </div>
                        </div>
                        <div class="notification-list" data-notification-feed>
                            <div class="notification-item text-sm text-slate-500">Checking for new bookings.</div>
                        </div>
                    </div>
                </div>

                <div class="hidden sm:block text-right">
                    <p class="text-sm text-slate-500">Signed in as</p>
                    <p class="font-semibold text-slate-900"><?php echo htmlspecialchars($auth->getCurrentUser()['name']); ?></p>
                </div>
                <a href="logout.php" class="inline-flex items-center justify-center rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-30 bg-slate-950/40 lg:hidden"></div>

<div id="admin-booking-alert-modal" class="notification-modal">
    <div class="notification-modal-card">
        <div class="brand-gradient px-6 py-5 text-white">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-white/80">Booking alert</p>
                    <h3 class="mt-2 font-display text-2xl font-extrabold">New booking received</h3>
                </div>
                <button type="button" data-close-notification-modal class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                    <span class="visually-hidden">Close alert</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
        <div id="admin-booking-alert-body" class="p-6"></div>
        <div class="flex items-center justify-end gap-3 border-t border-slate-200 px-6 py-4">
            <button type="button" data-close-notification-modal class="rounded-full border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Dismiss</button>
            <a href="bookings.php" class="rounded-full bg-slate-950 px-5 py-2.5 font-semibold text-white hover:bg-slate-800">Open bookings</a>
        </div>
    </div>
</div>
