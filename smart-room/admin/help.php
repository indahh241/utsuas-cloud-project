<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Help & Support | Smart Campus Admin</title>

    <!-- GLOBAL CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="main-container">

    <!-- =========================================
         SIDEBAR ADMIN
    ========================================== -->

    <?php include '../layout/sidebar_admin.php'; ?>

    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>Help & Support</h1>

                <p>
                    Administrator guide and support center.
                </p>

            </div>

            <div class="profile-box">

                <i class="fa-regular fa-bell"
                style="font-size:20px;color:#64748b;"></i>

                <img src="https://i.pravatar.cc/100?img=12"
                alt="">

                <div>

                    <strong>Administrator</strong>

                    <p style="
                    font-size:13px;
                    color:#64748b;
                    margin-top:3px;">

                        Smart Campus Admin

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             QUICK HELP
        ========================================== -->

        <div class="dashboard-grid">

            <!-- CARD 1 -->

            <div class="card stat-card">

                <div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>User Verification</h3>

                    <p>Approve student accounts</p>

                </div>

            </div>

            <!-- CARD 2 -->

            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#eef4ff;
                    color:#2563eb;">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>Bookings</h3>

                    <p>Manage room requests</p>

                </div>

            </div>

            <!-- CARD 3 -->

            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#fff7ed;
                    color:#ea580c;">

                        <i class="fa-solid fa-door-open"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>Rooms</h3>

                    <p>Control room availability</p>

                </div>

            </div>

        </div>

        <!-- =========================================
             ADMIN GUIDE
        ========================================== -->

        <div class="card"
        style="margin-top:25px;">

            <h2 style="
            margin-bottom:25px;
            font-size:24px;">

                Administrator Guide

            </h2>

            <div style="
            display:flex;
            flex-direction:column;
            gap:20px;">

                <div>

                    <h3 style="margin-bottom:10px;">

                        1. Verify Student Accounts

                    </h3>

                    <p style="color:#64748b;">

                        Open the Student Verification page,
                        review student information and NIM,
                        then approve or reject registration requests.

                    </p>

                </div>

                <div>

                    <h3 style="margin-bottom:10px;">

                        2. Manage Room Data

                    </h3>

                    <p style="color:#64748b;">

                        Add new rooms, update room facilities,
                        edit capacity, and change room availability status.

                    </p>

                </div>

                <div>

                    <h3 style="margin-bottom:10px;">

                        3. Review Booking Requests

                    </h3>

                    <p style="color:#64748b;">

                        Check room reservation requests submitted
                        by students and approve or reject them.

                    </p>

                </div>

                <div>

                    <h3 style="margin-bottom:10px;">

                        4. Monitor Reports

                    </h3>

                    <p style="color:#64748b;">

                        View room utilization statistics,
                        booking activity, and monthly reports.

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             FAQ
        ========================================== -->

        <div class="card"
        style="margin-top:25px;">

            <h2 style="
            margin-bottom:25px;
            font-size:24px;">

                Frequently Asked Questions

            </h2>

            <div style="
            display:flex;
            flex-direction:column;
            gap:20px;">

                <div>

                    <strong>
                        How do I approve a booking request?
                    </strong>

                    <p style="
                    color:#64748b;
                    margin-top:8px;">

                        Open Manage Bookings page,
                        select a request,
                        then click Approve.

                    </p>

                </div>

                <div>

                    <strong>
                        Can I disable a room temporarily?
                    </strong>

                    <p style="
                    color:#64748b;
                    margin-top:8px;">

                        Yes. Edit the room information
                        and change the status to Unavailable.

                    </p>

                </div>

                <div>

                    <strong>
                        How do I verify students?
                    </strong>

                    <p style="
                    color:#64748b;
                    margin-top:8px;">

                        Open Student Verification,
                        check the submitted NIM,
                        then approve or reject the account.

                    </p>

                </div>

                <div>

                    <strong>
                        Where can I see booking statistics?
                    </strong>

                    <p style="
                    color:#64748b;
                    margin-top:8px;">

                        Open the Reports page
                        to view all booking analytics.

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             CONTACT SUPPORT
        ========================================== -->

        <div class="card"
        style="margin-top:25px;">

            <h2 style="
            margin-bottom:25px;
            font-size:24px;">

                Contact Support

            </h2>

            <div style="
            display:flex;
            flex-direction:column;
            gap:18px;">

                <div style="
                display:flex;
                gap:12px;
                align-items:center;">

                    <i class="fa-solid fa-envelope"
                    style="
                    color:#10b981;
                    font-size:20px;"></i>

                    <span>
                        support@smartcampus.ac.id
                    </span>

                </div>

                <div style="
                display:flex;
                gap:12px;
                align-items:center;">

                    <i class="fa-solid fa-phone"
                    style="
                    color:#10b981;
                    font-size:20px;"></i>

                    <span>
                        +62 812-3456-7890
                    </span>

                </div>

                <div style="
                display:flex;
                gap:12px;
                align-items:center;">

                    <i class="fa-solid fa-location-dot"
                    style="
                    color:#10b981;
                    font-size:20px;"></i>

                    <span>
                        Smart Campus IT Center
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>