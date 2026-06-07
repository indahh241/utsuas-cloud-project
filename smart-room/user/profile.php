<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Profile | Smart Campus</title>

    <!-- GLOBAL CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="main-container">

   
    <?php include '../layout/sidebar_user.php'; ?>

    <!-- =========================================
         MAIN CONTENT
    ========================================== -->

    <div class="main-content">

        <!-- =========================================
             TOPBAR
        ========================================== -->

        <div class="topbar">

            <div class="topbar-title">

                <h1>My Profile</h1>

                <p>
                    Manage your account information and settings.
                </p>

            </div>

            <div class="profile-box">

                <i class="fa-regular fa-bell"
                style="font-size:20px;color:#64748b;"></i>

                <img src="https://i.pravatar.cc/100"
                alt="">

                <div>

                    <strong>John Doe</strong>

                    <p style="
                    font-size:13px;
                    color:#64748b;
                    margin-top:3px;">

                        Student

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             PROFILE HEADER
        ========================================== -->

        <div class="card"
        style="
        margin-bottom:25px;
        padding:35px;">

            <div style="
            display:flex;
            align-items:center;
            gap:25px;
            flex-wrap:wrap;">

                <!-- PROFILE IMAGE -->
                <div style="position:relative;">

                    <img src="https://i.pravatar.cc/150"
                    alt=""
                    style="
                    width:120px;
                    height:120px;
                    border-radius:50%;
                    object-fit:cover;
                    border:5px solid #ecfdf5;">

                    <div style="
                    position:absolute;
                    bottom:5px;
                    right:5px;
                    width:20px;
                    height:20px;
                    border-radius:50%;
                    background:#10b981;
                    border:3px solid white;"></div>

                </div>

                <!-- PROFILE INFO -->
                <div style="flex:1;">

                    <h2 style="
                    font-size:28px;
                    margin-bottom:8px;">

                        John Doe

                    </h2>

                    <p style="
                    color:#64748b;
                    margin-bottom:18px;">

                        Computer Science Student

                    </p>

                    <div style="
                    display:flex;
                    gap:12px;
                    flex-wrap:wrap;">

                        <span class="badge badge-success">

                            Active Student

                        </span>

                        <span class="badge badge-warning">

                            Premium User

                        </span>

                    </div>

                </div>

                <!-- EDIT BUTTON -->
                <button class="btn btn-primary">

                    <i class="fa-solid fa-pen"></i>
                    Edit Profile

                </button>

            </div>

        </div>

        <!-- =========================================
             PROFILE CONTENT
        ========================================== -->

        <div class="dashboard-grid">

            <!-- LEFT SIDE -->
            <div style="
            display:flex;
            flex-direction:column;
            gap:25px;">

                <!-- PERSONAL INFO -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:25px;">

                        <h3 style="font-size:22px;">

                            Personal Information

                        </h3>

                        <i class="fa-solid fa-user"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:22px;">

                        <div>

                            <label style="
                            display:block;
                            margin-bottom:8px;
                            color:#64748b;">

                                Full Name

                            </label>

                            <input type="text"
                            class="form-control"
                            value="John Doe">

                        </div>

                        <div>

                            <label style="
                            display:block;
                            margin-bottom:8px;
                            color:#64748b;">

                                Email Address

                            </label>

                            <input type="email"
                            class="form-control"
                            value="johndoe@gmail.com">

                        </div>

                        <div>

                            <label style="
                            display:block;
                            margin-bottom:8px;
                            color:#64748b;">

                                Student ID

                            </label>

                            <input type="text"
                            class="form-control"
                            value="F16123045">

                        </div>

                        <div>

                            <label style="
                            display:block;
                            margin-bottom:8px;
                            color:#64748b;">

                                Study Program

                            </label>

                            <input type="text"
                            class="form-control"
                            value="Computer Science">

                        </div>

                    </div>

                </div>

                <!-- ACCOUNT SECURITY -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:25px;">

                        <h3 style="font-size:22px;">

                            Account Security

                        </h3>

                        <i class="fa-solid fa-lock"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:18px;">

                        <button class="btn"
                        style="
                        background:#f8fafc;
                        color:#0f172a;
                        border:1px solid #e2e8f0;
                        justify-content:flex-start;">

                            <i class="fa-solid fa-key"></i>
                            Change Password

                        </button>

                        <button class="btn"
                        style="
                        background:#f8fafc;
                        color:#0f172a;
                        border:1px solid #e2e8f0;
                        justify-content:flex-start;">

                            <i class="fa-solid fa-shield-halved"></i>
                            Two Factor Authentication

                        </button>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div style="
            display:flex;
            flex-direction:column;
            gap:25px;">

                <!-- STATISTICS -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:25px;">

                        <h3 style="font-size:22px;">

                            Booking Statistics

                        </h3>

                        <i class="fa-solid fa-chart-simple"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:18px;">

                        <!-- ITEM -->
                        <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        padding:15px;
                        border-radius:16px;
                        background:#f8fafc;">

                            <div>

                                <p style="
                                color:#64748b;
                                margin-bottom:5px;">

                                    Total Bookings

                                </p>

                                <h2>24</h2>

                            </div>

                            <div class="stat-icon">

                                <i class="fa-solid fa-calendar-check"></i>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        padding:15px;
                        border-radius:16px;
                        background:#f8fafc;">

                            <div>

                                <p style="
                                color:#64748b;
                                margin-bottom:5px;">

                                    Approved Rooms

                                </p>

                                <h2>18</h2>

                            </div>

                            <div class="stat-icon"
                            style="
                            background:#ecfdf5;
                            color:#10b981;">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                        </div>

                        <!-- ITEM -->
                        <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        padding:15px;
                        border-radius:16px;
                        background:#f8fafc;">

                            <div>

                                <p style="
                                color:#64748b;
                                margin-bottom:5px;">

                                    Pending Requests

                                </p>

                                <h2>3</h2>

                            </div>

                            <div class="stat-icon"
                            style="
                            background:#fffbeb;
                            color:#f59e0b;">

                                <i class="fa-solid fa-clock"></i>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- RECENT ACTIVITY -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:25px;">

                        <h3 style="font-size:22px;">

                            Recent Activity

                        </h3>

                        <i class="fa-solid fa-clock-rotate-left"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:20px;">

                        <!-- ACTIVITY -->
                        <div style="
                        display:flex;
                        gap:15px;
                        align-items:flex-start;">

                            <div class="stat-icon"
                            style="
                            width:45px;
                            height:45px;
                            font-size:16px;">

                                <i class="fa-solid fa-door-open"></i>

                            </div>

                            <div>

                                <h4 style="
                                margin-bottom:5px;">

                                    Booked Conference Room A

                                </h4>

                                <p style="
                                color:#64748b;
                                font-size:14px;">

                                    20 May 2026 • 10:00 AM

                                </p>

                            </div>

                        </div>

                        <!-- ACTIVITY -->
                        <div style="
                        display:flex;
                        gap:15px;
                        align-items:flex-start;">

                            <div class="stat-icon"
                            style="
                            width:45px;
                            height:45px;
                            font-size:16px;
                            background:#ecfdf5;
                            color:#10b981;">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                            <div>

                                <h4 style="
                                margin-bottom:5px;">

                                    Booking Approved

                                </h4>

                                <p style="
                                color:#64748b;
                                font-size:14px;">

                                    Seminar Hall • 18 May 2026

                                </p>

                            </div>

                        </div>

                        <!-- ACTIVITY -->
                        <div style="
                        display:flex;
                        gap:15px;
                        align-items:flex-start;">

                            <div class="stat-icon"
                            style="
                            width:45px;
                            height:45px;
                            font-size:16px;
                            background:#fee2e2;
                            color:#ef4444;">

                                <i class="fa-solid fa-xmark"></i>

                            </div>

                            <div>

                                <h4 style="
                                margin-bottom:5px;">

                                    Booking Rejected

                                </h4>

                                <p style="
                                color:#64748b;
                                font-size:14px;">

                                    Study Room B • 15 May 2026

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>