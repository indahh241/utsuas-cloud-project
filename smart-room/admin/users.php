<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Users Management | Smart Campus Admin</title>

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

                <h1>Student Verification</h1>

                <p>
                    Verify registered student accounts using NIM.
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
             STATISTIC CARDS
        ========================================== -->

        <div class="dashboard-grid">

            <!-- TOTAL -->
            <div class="card stat-card">

                <div>

                    <div class="stat-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>245</h3>

                    <p>Total Registered Students</p>

                </div>

            </div>

            <!-- VERIFIED -->
            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#ecfeff;
                    color:#0891b2;">

                        <i class="fa-solid fa-user-check"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>210</h3>

                    <p>Verified Accounts</p>

                </div>

            </div>

            <!-- PENDING -->
            <div class="card stat-card">

                <div>

                    <div class="stat-icon"
                    style="
                    background:#fff7ed;
                    color:#ea580c;">

                        <i class="fa-solid fa-user-clock"></i>

                    </div>

                </div>

                <div class="stat-info">

                    <h3>35</h3>

                    <p>Pending Verification</p>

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
                placeholder="Search student by name or NIM..."
                style="padding-left:45px;">

            </div>

            <!-- FILTER -->
            <select class="form-control"
            style="width:220px;">

                <option>All Status</option>
                <option>Verified</option>
                <option>Pending</option>

            </select>

        </div>

        <!-- =========================================
             USERS TABLE
        ========================================== -->

        <div class="table-container">

            <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;">

                <h2 style="font-size:22px;">

                    Student Accounts

                </h2>

            </div>

            <table>

                <tr>

                    <th>Student</th>
                    <th>NIM</th>
                    <th>Faculty</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

                <!-- USER 1 -->
                <tr>

                    <td>

                        <div style="
                        display:flex;
                        align-items:center;
                        gap:12px;">

                            <img src="https://i.pravatar.cc/100?img=1"
                            alt=""
                            style="
                            width:45px;
                            height:45px;
                            border-radius:50%;
                            object-fit:cover;">

                            <div>

                                <strong>
                                    Indah Haerunnisa
                                </strong>

                                <p style="
                                color:#64748b;
                                font-size:13px;
                                margin-top:4px;">

                                    Informatics Student

                                </p>

                            </div>

                        </div>

                    </td>

                    <td>
                        F16123045
                    </td>

                    <td>
                        Informatics
                    </td>

                    <td>
                        indah@gmail.com
                    </td>

                    <td>

                        <span class="badge badge-warning">

                            Pending

                        </span>

                    </td>

                    <td>

                        <div style="
                        display:flex;
                        gap:10px;">

                            <!-- APPROVE -->
                            <button class="btn"
                            style="
                            background:#dcfce7;
                            color:#16a34a;
                            padding:10px 16px;">

                                <i class="fa-solid fa-check"></i>

                                Approve

                            </button>

                            <!-- REJECT -->
                            <button class="btn"
                            style="
                            background:#fee2e2;
                            color:#dc2626;
                            padding:10px 16px;">

                                <i class="fa-solid fa-xmark"></i>

                                Reject

                            </button>

                        </div>

                    </td>

                </tr>

                <!-- USER 2 -->
                <tr>

                    <td>

                        <div style="
                        display:flex;
                        align-items:center;
                        gap:12px;">

                            <img src="https://i.pravatar.cc/100?img=5"
                            alt=""
                            style="
                            width:45px;
                            height:45px;
                            border-radius:50%;
                            object-fit:cover;">

                            <div>

                                <strong>
                                    Sarah Amanda
                                </strong>

                                <p style="
                                color:#64748b;
                                font-size:13px;
                                margin-top:4px;">

                                    Information System

                                </p>

                            </div>

                        </div>

                    </td>

                    <td>
                        F16123051
                    </td>

                    <td>
                        Information System
                    </td>

                    <td>
                        sarah@gmail.com
                    </td>

                    <td>

                        <span class="badge badge-success">

                            Verified

                        </span>

                    </td>

                    <td>

                        <div style="
                        display:flex;
                        gap:10px;">

                            <button class="btn"
                            style="
                            background:#dcfce7;
                            color:#16a34a;
                            padding:10px 16px;">

                                <i class="fa-solid fa-check"></i>

                                Approve

                            </button>

                            <button class="btn"
                            style="
                            background:#fee2e2;
                            color:#dc2626;
                            padding:10px 16px;">

                                <i class="fa-solid fa-xmark"></i>

                                Reject

                            </button>

                        </div>

                    </td>

                </tr>

                <!-- USER 3 -->
                <tr>

                    <td>

                        <div style="
                        display:flex;
                        align-items:center;
                        gap:12px;">

                            <img src="https://i.pravatar.cc/100?img=8"
                            alt=""
                            style="
                            width:45px;
                            height:45px;
                            border-radius:50%;
                            object-fit:cover;">

                            <div>

                                <strong>
                                    Michael Jordan
                                </strong>

                                <p style="
                                color:#64748b;
                                font-size:13px;
                                margin-top:4px;">

                                    Computer Science

                                </p>

                            </div>

                        </div>

                    </td>

                    <td>
                        F16123070
                    </td>

                    <td>
                        Computer Science
                    </td>

                    <td>
                        michael@gmail.com
                    </td>

                    <td>

                        <span class="badge badge-warning">

                            Pending

                        </span>

                    </td>

                    <td>

                        <div style="
                        display:flex;
                        gap:10px;">

                            <button class="btn"
                            style="
                            background:#dcfce7;
                            color:#16a34a;
                            padding:10px 16px;">

                                <i class="fa-solid fa-check"></i>

                                Approve

                            </button>

                            <button class="btn"
                            style="
                            background:#fee2e2;
                            color:#dc2626;
                            padding:10px 16px;">

                                <i class="fa-solid fa-xmark"></i>

                                Reject

                            </button>

                        </div>

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>