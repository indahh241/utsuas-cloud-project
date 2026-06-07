<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Settings | Smart Campus Admin</title>

    <link rel="stylesheet"
    href="../assets/css/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="main-container">

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>System Settings</h1>

                <p>
                    Configure Smart Campus Room Booking System.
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

        <!-- GENERAL SETTINGS -->

        <div class="card"
        style="margin-bottom:25px;">

            <h2 style="
            margin-bottom:20px;">

                General Settings

            </h2>

            <div class="form-group">

                <label>System Name</label>

                <input type="text"
                class="form-control"
                value="Smart Campus Room Booking">

            </div>

            <div class="form-group">

                <label>Campus Name</label>

                <input type="text"
                class="form-control"
                value="Halu Oleo University">

            </div>

            <div class="form-group">

                <label>System Description</label>

                <textarea
                class="form-control"
                rows="4"
                style="resize:none;">Smart Campus Room Booking Management System</textarea>

            </div>

        </div>

        <!-- BOOKING SETTINGS -->

        <div class="card"
        style="margin-bottom:25px;">

            <h2 style="
            margin-bottom:20px;">

                Booking Settings

            </h2>

            <div class="dashboard-grid">

                <div class="form-group">

                    <label>Maximum Booking Duration (Hours)</label>

                    <input type="number"
                    class="form-control"
                    value="4">

                </div>

                <div class="form-group">

                    <label>Maximum Participants</label>

                    <input type="number"
                    class="form-control"
                    value="50">

                </div>

            </div>

            <div class="dashboard-grid">

                <div class="form-group">

                    <label>Opening Time</label>

                    <input type="time"
                    class="form-control"
                    value="08:00">

                </div>

                <div class="form-group">

                    <label>Closing Time</label>

                    <input type="time"
                    class="form-control"
                    value="18:00">

                </div>

            </div>

        </div>

        <!-- ADMIN ACCOUNT -->

        <div class="card"
        style="margin-bottom:25px;">

            <h2 style="
            margin-bottom:20px;">

                Admin Account

            </h2>

            <div class="form-group">

                <label>Email Address</label>

                <input type="email"
                class="form-control"
                value="admin@smartcampus.ac.id">

            </div>

            <div class="form-group">

                <label>New Password</label>

                <input type="password"
                class="form-control"
                placeholder="Enter new password">

            </div>

            <div class="form-group">

                <label>Confirm Password</label>

                <input type="password"
                class="form-control"
                placeholder="Confirm password">

            </div>

        </div>

        <!-- NOTIFICATION SETTINGS -->

        <div class="card"
        style="margin-bottom:25px;">

            <h2 style="
            margin-bottom:20px;">

                Notification Settings

            </h2>

            <div style="
            display:flex;
            flex-direction:column;
            gap:18px;">

                <label>

                    <input type="checkbox"
                    checked>

                    Email Notification for New Booking

                </label>

                <label>

                    <input type="checkbox"
                    checked>

                    Email Notification for Booking Approval

                </label>

                <label>

                    <input type="checkbox">

                    Daily Activity Report

                </label>

            </div>

        </div>


        <!-- SYSTEM INFO -->

        <div class="card"
        style="margin-bottom:25px;">

            <h2 style="
            margin-bottom:20px;">

                System Information

            </h2>

            <div style="
            display:flex;
            flex-direction:column;
            gap:15px;">

                <div style="
                display:flex;
                justify-content:space-between;">

                    <span>Application Version</span>

                    <strong>v1.0.0</strong>

                </div>

                <div style="
                display:flex;
                justify-content:space-between;">

                    <span>Database Status</span>

                    <span class="badge badge-success">

                        Connected

                    </span>

                </div>

                <div style="
                display:flex;
                justify-content:space-between;">

                    <span>Server Status</span>

                    <span class="badge badge-success">

                        Online

                    </span>

                </div>

            </div>

        </div>

        <!-- SAVE BUTTON -->

        <div style="
        display:flex;
        justify-content:flex-end;">

            <button class="btn btn-primary"
            style="
            padding:14px 30px;">

                <i class="fa-solid fa-floppy-disk"></i>
                Save Changes

            </button>

        </div>

    </div>

</div>

</body>
</html>