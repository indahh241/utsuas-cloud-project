<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Manage Bookings | Smart Campus Admin</title>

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

                <h1>Manage Bookings</h1>

                <p>
                    Monitor and manage all room booking requests.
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
             SEARCH & FILTER
        ========================================== -->

        <div class="card"
        style="
        margin-bottom:25px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:15px;
        flex-wrap:wrap;">

            <!-- SEARCH -->
            <div style="
            flex:1;
            min-width:250px;
            position:relative;">

                <i class="fa-solid fa-magnifying-glass"
                style="
                position:absolute;
                top:50%;
                left:16px;
                transform:translateY(-50%);
                color:#94a3b8;"></i>

                <input type="text"
                class="form-control"
                placeholder="Search booking..."
                style="padding-left:45px;">

            </div>

            <!-- FILTER -->
            <select class="form-control"
            style="width:220px;">

                <option>All Status</option>
                <option>Approved</option>
                <option>Pending</option>
                <option>Rejected</option>

            </select>

        </div>

        <!-- =========================================
             BOOKING CARDS
        ========================================== -->

        <div class="room-grid">

            <!-- BOOKING CARD 1 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:12px;">

                    <h3>Conference Room A</h3>

                    <span class="badge badge-success">
                        Approved
                    </span>

                </div>

                <p style="
                margin-bottom:14px;
                color:#64748b;">

                    Booking request for project meeting presentation.

                </p>

                <!-- BOOKING INFO -->
                <div style="
                display:flex;
                flex-direction:column;
                gap:12px;
                margin-bottom:18px;">

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Student
                        </span>

                        <strong>
                            John Doe
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Date
                        </span>

                        <strong>
                            20 May 2026
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Time
                        </span>

                        <strong>
                            10:00 - 12:00
                        </strong>

                    </div>

                </div>

                <!-- BUTTON -->
                <div style="
                display:flex;
                gap:10px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Approve

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Reject

                    </button>

                </div>

            </div>

            <!-- BOOKING CARD 2 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1517502884422-41eaead166d4?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:12px;">

                    <h3>Study Room B</h3>

                    <span class="badge badge-warning">
                        Pending
                    </span>

                </div>

                <p style="
                margin-bottom:14px;
                color:#64748b;">

                    Group discussion for database assignment.

                </p>

                <!-- BOOKING INFO -->
                <div style="
                display:flex;
                flex-direction:column;
                gap:12px;
                margin-bottom:18px;">

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Student
                        </span>

                        <strong>
                            Sarah Smith
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Date
                        </span>

                        <strong>
                            21 May 2026
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Time
                        </span>

                        <strong>
                            13:00 - 15:00
                        </strong>

                    </div>

                </div>

                <!-- BUTTON -->
                <div style="
                display:flex;
                gap:10px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Approve

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Reject

                    </button>

                </div>

            </div>

            <!-- BOOKING CARD 3 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1497366412874-3415097a27e7?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:12px;">

                    <h3>Seminar Hall</h3>

                    <span class="badge badge-danger">
                        Rejected
                    </span>

                </div>

                <p style="
                margin-bottom:14px;
                color:#64748b;">

                    Seminar event booking request for workshop.

                </p>

                <!-- BOOKING INFO -->
                <div style="
                display:flex;
                flex-direction:column;
                gap:12px;
                margin-bottom:18px;">

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Student
                        </span>

                        <strong>
                            Michael Lee
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Date
                        </span>

                        <strong>
                            22 May 2026
                        </strong>

                    </div>

                    <div style="
                    display:flex;
                    justify-content:space-between;">

                        <span style="color:#64748b;">
                            Time
                        </span>

                        <strong>
                            08:00 - 11:00
                        </strong>

                    </div>

                </div>

                <!-- BUTTON -->
                <div style="
                display:flex;
                gap:10px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Approve

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Reject

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>