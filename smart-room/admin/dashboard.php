<?php

session_start();

if(
    !isset($_SESSION['id'])
    || $_SESSION['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit;
}

?>

<?php include '../layout/header.php'; ?>

<?php include '../layout/sidebar_admin.php'; ?>

<?php include '../layout/navbar.php'; ?>

<!-- =========================================
     ADMIN DASHBOARD CONTENT
========================================= -->

<!-- =========================================
     STATISTIC CARDS
========================================= -->

<div class="dashboard-grid">

    <!-- TOTAL BOOKINGS -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>145</h3>

            <p>Total Bookings</p>

        </div>

    </div>

    <!-- AVAILABLE ROOMS -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon"
            style="
            background:#eef4ff;
            color:#2563eb;">

                <i class="fa-solid fa-door-open"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>24</h3>

            <p>Available Rooms</p>

        </div>

    </div>

    <!-- REGISTERED USERS -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon"
            style="
            background:#fff7ed;
            color:#ea580c;">

                <i class="fa-solid fa-users"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>320</h3>

            <p>Registered Users</p>

        </div>

    </div>

    <!-- PENDING REQUEST -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon"
            style="
            background:#fef2f2;
            color:#dc2626;">

                <i class="fa-regular fa-clock"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>12</h3>

            <p>Pending Requests</p>

        </div>

    </div>

</div>

<!-- =========================================
     QUICK ACTION
========================================= -->

<div class="dashboard-grid">

    <!-- MANAGE ROOMS -->
    <div class="card"
    style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f6fffb;">

        <div style="
        display:flex;
        gap:18px;
        align-items:center;">

            <div class="stat-icon">

                <i class="fa-solid fa-door-open"></i>

            </div>

            <div>

                <h3 style="
                font-size:20px;
                margin-bottom:5px;">

                    Manage Rooms

                </h3>

                <p style="color:#64748b;">

                    Add, edit, and manage room data

                </p>

            </div>

        </div>

        <i class="fa-solid fa-chevron-right"
        style="
        color:#64748b;
        font-size:18px;"></i>

    </div>

    <!-- MANAGE BOOKINGS -->
    <div class="card"
    style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f6fffb;">

        <div style="
        display:flex;
        gap:18px;
        align-items:center;">

            <div class="stat-icon">

                <i class="fa-solid fa-calendar-days"></i>

            </div>

            <div>

                <h3 style="
                font-size:20px;
                margin-bottom:5px;">

                    Manage Bookings

                </h3>

                <p style="color:#64748b;">

                    Approve or reject booking requests

                </p>

            </div>

        </div>

        <i class="fa-solid fa-chevron-right"
        style="
        color:#64748b;
        font-size:18px;"></i>

    </div>

</div>

<!-- =========================================
     RECENT BOOKINGS TABLE
========================================= -->

<div class="table-container">

    <div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;">

        <h2 style="font-size:22px;">

            Recent Booking Requests

        </h2>

        <button class="btn btn-primary">

            View All

        </button>

    </div>

    <table>

        <tr>

            <th>User</th>
            <th>Room</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>

        </tr>

        <tr>

            <td>John Doe</td>
            <td>Conference Room A</td>
            <td>20 May 2026</td>
            <td>10:00 - 12:00</td>

            <td>

                <span class="badge badge-success">

                    Approved

                </span>

            </td>

        </tr>

        <tr>

            <td>Sarah Lee</td>
            <td>Seminar Hall</td>
            <td>18 May 2026</td>
            <td>13:00 - 15:00</td>

            <td>

                <span class="badge badge-warning">

                    Pending

                </span>

            </td>

        </tr>

        <tr>

            <td>Michael</td>
            <td>Study Room B</td>
            <td>17 May 2026</td>
            <td>09:00 - 10:00</td>

            <td>

                <span class="badge badge-danger">

                    Rejected

                </span>

            </td>

        </tr>

    </table>

</div>


<!-- =========================================
     SYSTEM STATUS
========================================= -->

<div class="dashboard-grid"
style="margin-top:25px;">

    <!-- SERVER STATUS -->
    <div class="card">

        <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;">

            <h3 style="font-size:22px;">

                System Status

            </h3>

            <i class="fa-solid fa-server"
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
                    Server Status
                </span>

                <span class="badge badge-success">

                    Online

                </span>

            </div>

            <div style="
            display:flex;
            justify-content:space-between;">

                <span style="color:#64748b;">
                    Database
                </span>

                <span class="badge badge-success">

                    Connected

                </span>

            </div>

            <div style="
            display:flex;
            justify-content:space-between;">

                <span style="color:#64748b;">
                    Active Users
                </span>

                <strong>

                    86 Online

                </strong>

            </div>

        </div>

    </div>

    <!-- ADMIN NOTES -->
    <div class="card">

        <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;">

            <h3 style="font-size:22px;">

                Admin Notes

            </h3>

            <i class="fa-solid fa-note-sticky"
            style="
            color:#10b981;
            font-size:22px;"></i>

        </div>

        <div style="
        display:flex;
        flex-direction:column;
        gap:16px;">

            <div style="
            background:#f8fafc;
            padding:15px;
            border-radius:12px;">

                <strong>
                    Seminar Hall Maintenance
                </strong>

                <p style="
                color:#64748b;
                margin-top:6px;">

                    Scheduled maintenance on Friday.

                </p>

            </div>

            <div style="
            background:#f8fafc;
            padding:15px;
            border-radius:12px;">

                <strong>
                    Booking Reminder
                </strong>

                <p style="
                color:#64748b;
                margin-top:6px;">

                    Review pending requests before 5 PM.

                </p>

            </div>

        </div>

    </div>

</div>


<?php include '../layout/footer.php'; ?>