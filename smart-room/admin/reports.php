<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Reports | Smart Campus Admin</title>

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
         MAIN CONTENT
    ========================================== -->

    <div class="main-content">

        <!-- =========================================
             TOPBAR
        ========================================== -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>Reports & Analytics</h1>

                <p>
                    Monitor room booking statistics and campus activity.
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
             REPORT STATISTIC
        ========================================== -->

        <div class="dashboard-grid">

            <!-- TOTAL BOOKINGS -->
            <div class="card stat-card">

                <div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>1,240</h3>

                    <p>Total Bookings</p>

                </div>

            </div>

            <!-- ACTIVE USERS -->
            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#ecfeff;
                    color:#0891b2;">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>245</h3>

                    <p>Active Students</p>

                </div>

            </div>

            <!-- MOST USED ROOM -->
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

                    <h3>Room A</h3>

                    <p>Most Used Room</p>

                </div>

            </div>

        </div>

        <!-- =========================================
             REPORT SUMMARY CARDS
        ========================================== -->

        <div class="dashboard-grid">

            <!-- MONTHLY REPORT -->
            <div class="card">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:20px;">

                    <h3 style="font-size:20px;">

                        Monthly Booking

                    </h3>

                    <i class="fa-solid fa-chart-column"
                    style="
                    color:#10b981;
                    font-size:22px;"></i>

                </div>

                <div style="
                display:flex;
                flex-direction:column;
                gap:18px;">

                    <!-- JAN -->
                    <div>

                        <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:8px;">

                            <span style="color:#64748b;">
                                January
                            </span>

                            <strong>120</strong>

                        </div>

                        <div style="
                        width:100%;
                        height:10px;
                        background:#e2e8f0;
                        border-radius:20px;">

                            <div style="
                            width:70%;
                            height:100%;
                            background:#10b981;
                            border-radius:20px;"></div>

                        </div>

                    </div>

                    <!-- FEB -->
                    <div>

                        <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:8px;">

                            <span style="color:#64748b;">
                                February
                            </span>

                            <strong>180</strong>

                        </div>

                        <div style="
                        width:100%;
                        height:10px;
                        background:#e2e8f0;
                        border-radius:20px;">

                            <div style="
                            width:85%;
                            height:100%;
                            background:#10b981;
                            border-radius:20px;"></div>

                        </div>

                    </div>

                    <!-- MARCH -->
                    <div>

                        <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:8px;">

                            <span style="color:#64748b;">
                                March
                            </span>

                            <strong>210</strong>

                        </div>

                        <div style="
                        width:100%;
                        height:10px;
                        background:#e2e8f0;
                        border-radius:20px;">

                            <div style="
                            width:95%;
                            height:100%;
                            background:#10b981;
                            border-radius:20px;"></div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- REPORT SUMMARY -->
            <div class="card">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:20px;">

                    <h3 style="font-size:20px;">

                        Usage Summary

                    </h3>

                    <i class="fa-solid fa-chart-pie"
                    style="
                    color:#10b981;
                    font-size:22px;"></i>

                </div>

                <div style="
                display:flex;
                flex-direction:column;
                gap:18px;">

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Approved Booking
                        </span>

                        <strong>
                            980
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Pending Booking
                        </span>

                        <strong>
                            170
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Rejected Booking
                        </span>

                        <strong>
                            90
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Average Daily Usage
                        </span>

                        <strong>
                            35 Rooms
                        </strong>

                    </div>

                </div>

            </div>

        </div>

        <!-- =========================================
             REPORT TABLE
        ========================================== -->

        <div class="table-container">

            <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;">

                <h2 style="font-size:22px;">

                    Recent Report Activity

                </h2>

                <button class="btn btn-primary">

                    Export Report

                </button>

            </div>

            <table>

                <tr>

                    <th>Room</th>
                    <th>Date</th>
                    <th>User</th>
                    <th>Purpose</th>
                    <th>Status</th>

                </tr>

                <!-- ROW 1 -->
                <tr>

                    <td>
                        Conference Room A
                    </td>

                    <td>
                        20 May 2026
                    </td>

                    <td>
                        Indah Haerunnisa
                    </td>

                    <td>
                        Project Meeting
                    </td>

                    <td>

                        <span class="badge badge-success">

                            Approved

                        </span>

                    </td>

                </tr>

                <!-- ROW 2 -->
                <tr>

                    <td>
                        Seminar Hall
                    </td>

                    <td>
                        18 May 2026
                    </td>

                    <td>
                        Sarah Amanda
                    </td>

                    <td>
                        Campus Workshop
                    </td>

                    <td>

                        <span class="badge badge-warning">

                            Pending

                        </span>

                    </td>

                </tr>

                <!-- ROW 3 -->
                <tr>

                    <td>
                        Study Room B
                    </td>

                    <td>
                        17 May 2026
                    </td>

                    <td>
                        Michael Jordan
                    </td>

                    <td>
                        Group Discussion
                    </td>

                    <td>

                        <span class="badge badge-danger">

                            Rejected

                        </span>

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>