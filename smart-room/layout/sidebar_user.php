<!-- =========================================
     SIDEBAR
========================================= -->

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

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
                    Room Booking
                </small>

            </div>

        </div>

        <!-- MENU -->
        <div class="sidebar-menu">

            <!-- DASHBOARD -->
            <a href="/utsuas-cloud-project/smart-room/user/dashboard.php"
            class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>

            <!-- ROOMS -->
            <a href="/utsuas-cloud-project/smart-room/user/rooms.php"
            class="<?= ($current_page == 'rooms.php') ? 'active' : '' ?>">

                <i class="fa-solid fa-door-open"></i>

                <span>Rooms</span>

            </a>

            <!-- BOOK ROOM -->
            <a href="/utsuas-cloud-project/smart-room/user/booking.php"
            class="<?= ($current_page == 'booking.php') ? 'active' : '' ?>">

                <i class="fa-solid fa-calendar-check"></i>

                <span>Book Room</span>

            </a>

            <!-- HISTORY -->
            <a href="/utsuas-cloud-project/smart-room/user/history.php"
            class="<?= ($current_page == 'history.php') ? 'active' : '' ?>">

                <i class="fa-solid fa-clock-rotate-left"></i>

                <span>Booking History</span>

            </a>

            <!-- PROFILE -->
            <a href="/utsuas-cloud-project/smart-room/user/profile.php"
            class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>">

                <i class="fa-solid fa-user"></i>

                <span>Profile</span>

            </a>

            <!-- HELP -->
            <a href="/utsuas-cloud-project/smart-room/user/help.php"
            class="<?= ($current_page == 'help.php') ? 'active' : '' ?>">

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