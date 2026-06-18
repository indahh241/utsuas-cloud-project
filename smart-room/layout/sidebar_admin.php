<!-- =========================================
     SIDEBAR ADMIN
========================================= -->

<div class="sidebar">

    <div>

        <!-- LOGO -->
        <div class="logo">

            <div class="logo-icon">

                <i class="fa-solid fa-building-columns"></i>

            </div>

            <div>

                <h2>Smart Room Booking</h2>

                <small style="color:#64748b;">

                    Admin Panel

                </small>

            </div>

        </div>

        <!-- MENU -->
        <div class="sidebar-menu">

            <!-- DASHBOARD -->
            <a href="/utsuas-cloud-project/smart-room/admin/dashboard.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-chart-line"></i>

                <span>Dashboard</span>

            </a>

            <!-- MANAGE ROOMS -->
            <a href="/utsuas-cloud-project/smart-room/admin/rooms.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-door-open"></i>

                <span>Manage Rooms</span>

            </a>

            <!-- BOOKINGS -->
            <a href="/utsuas-cloud-project/smart-room/admin/bookings.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'bookings.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-calendar-check"></i>

                <span>Manage Bookings</span>

            </a>

            <!-- USERS -->
            <a href="/utsuas-cloud-project/smart-room/admin/users.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>

            <!-- REPORTS -->
            <a href="/utsuas-cloud-project/smart-room/admin/reports.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-chart-pie"></i>

                <span>Reports</span>

            </a>

            <!-- PROFILE -->
            <a href="/utsuas-cloud-project/smart-room/admin/profile.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-user"></i>

                <span>Profile</span>

            </a>

            <!-- SETTINGS -->
            <a href="/utsuas-cloud-project/smart-room/admin/settings.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-gear"></i>

                <span>Settings</span>

            </a>

            <!-- HELP -->
            <a href="/utsuas-cloud-project/smart-room/admin/help.php"
            class="<?= basename($_SERVER['PHP_SELF']) == 'help.php' ? 'active' : '' ?>">

                <i class="fa-solid fa-circle-question"></i>

                <span>Help & Support</span>

            </a>

        </div>

    </div>

    <!-- LOGOUT -->
    <div class="sidebar-menu">

        <a href="/utsuas-cloud-project/smart-room/auth/logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</div>