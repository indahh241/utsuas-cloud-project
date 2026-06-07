<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Admin Profile | Smart Campus</title>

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

        <!-- TOPBAR -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>Administrator Profile</h1>

                <p>
                    Manage your administrator account information.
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

        <!-- PROFILE CARD -->

        <div class="card"
        style="
        margin-bottom:25px;
        display:flex;
        gap:30px;
        align-items:center;
        flex-wrap:wrap;">

            <img src="https://i.pravatar.cc/150?img=12"
            alt=""
            style="
            width:130px;
            height:130px;
            border-radius:50%;
            object-fit:cover;">

            <div>

                <h2 style="
                font-size:28px;
                margin-bottom:10px;">

                    Administrator

                </h2>

                <p style="
                color:#64748b;
                margin-bottom:10px;">

                    System Administrator

                </p>

                <span class="badge badge-success">

                    Active Account

                </span>

            </div>

        </div>

        <!-- STATISTICS -->

        <div class="dashboard-grid">

            <div class="card stat-card">

                <div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>1,240</h3>

                    <p>Total Bookings Managed</p>

                </div>

            </div>

            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#eef4ff;
                    color:#2563eb;">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>245</h3>

                    <p>Students Verified</p>

                </div>

            </div>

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

                    <h3>24</h3>

                    <p>Rooms Managed</p>

                </div>

            </div>

        </div>

        <!-- PROFILE INFORMATION -->

        <div class="dashboard-grid">

            <!-- LEFT -->

            <div class="card">

                <h2 style="
                font-size:22px;
                margin-bottom:20px;">

                    Personal Information

                </h2>

                <div class="form-group">

                    <label>Full Name</label>

                    <input type="text"
                    class="form-control"
                    value="Administrator">

                </div>

                <div class="form-group">

                    <label>Email Address</label>

                    <input type="email"
                    class="form-control"
                    value="admin@smartcampus.ac.id">

                </div>

                <div class="form-group">

                    <label>Phone Number</label>

                    <input type="text"
                    class="form-control"
                    value="+62 812 3456 7890">

                </div>

                <button class="btn btn-primary">

                    Update Profile

                </button>

            </div>

            <!-- RIGHT -->

            <div class="card">

                <h2 style="
                font-size:22px;
                margin-bottom:20px;">

                    Security Settings

                </h2>

                <div class="form-group">

                    <label>Current Password</label>

                    <input type="password"
                    class="form-control">

                </div>

                <div class="form-group">

                    <label>New Password</label>

                    <input type="password"
                    class="form-control">

                </div>

                <div class="form-group">

                    <label>Confirm Password</label>

                    <input type="password"
                    class="form-control">

                </div>

                <button class="btn btn-primary">

                    Change Password

                </button>

            </div>

        </div>

        <!-- RECENT ACTIVITY -->

        <div class="table-container">

            <h2 style="
            font-size:22px;
            margin-bottom:20px;">

                Recent Activity

            </h2>

            <table>

                <tr>

                    <th>Date</th>
                    <th>Activity</th>
                    <th>Status</th>

                </tr>

                <tr>

                    <td>25 May 2026</td>

                    <td>
                        Approved room booking request
                    </td>

                    <td>

                        <span class="badge badge-success">

                            Completed

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>24 May 2026</td>

                    <td>
                        Verified student account
                    </td>

                    <td>

                        <span class="badge badge-success">

                            Completed

                        </span>

                    </td>

                </tr>

                <tr>

                    <td>23 May 2026</td>

                    <td>
                        Updated room information
                    </td>

                    <td>

                        <span class="badge badge-success">

                            Completed

                        </span>

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>