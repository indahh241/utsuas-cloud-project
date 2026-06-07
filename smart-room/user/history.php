<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Booking History | Smart Campus</title>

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

                <h1>Booking History</h1>

                <p>
                    View all your room booking activities.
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
             SUMMARY CARDS
        ========================================== -->

        <div class="dashboard-grid">

            <!-- TOTAL -->
            <div class="card stat-card">

                <div class="stat-icon">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>

                <div class="stat-info">

                    <h3>12</h3>

                    <p>Total Bookings</p>

                </div>

            </div>

            <!-- APPROVED -->
            <div class="card stat-card">

                <div class="stat-icon"
                style="
                background:#ecfdf5;
                color:#10b981;">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div class="stat-info">

                    <h3>8</h3>

                    <p>Approved</p>

                </div>

            </div>

            <!-- PENDING -->
            <div class="card stat-card">

                <div class="stat-icon"
                style="
                background:#fffbeb;
                color:#f59e0b;">

                    <i class="fa-solid fa-clock"></i>

                </div>

                <div class="stat-info">

                    <h3>3</h3>

                    <p>Pending</p>

                </div>

            </div>

        </div>

        <!-- =========================================
             HISTORY TABLE
        ========================================== -->

        <div class="table-container">

            <!-- HEADER -->
            <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
            flex-wrap:wrap;
            gap:15px;">

                <div>

                    <h2 style="
                    font-size:24px;
                    margin-bottom:6px;">

                        Recent Booking History

                    </h2>

                    <p style="color:#64748b;">

                        Track your latest room reservations.

                    </p>

                </div>

                <button class="btn btn-primary">

                    <i class="fa-solid fa-download"></i>
                    Download Report

                </button>

            </div>

            <!-- SEARCH -->
            <div style="
            margin-bottom:20px;
            position:relative;">

                <i class="fa-solid fa-magnifying-glass"
                style="
                position:absolute;
                top:50%;
                left:18px;
                transform:translateY(-50%);
                color:#94a3b8;"></i>

                <input type="text"
                class="form-control"
                placeholder="Search booking history..."
                style="padding-left:50px;">

            </div>

            <!-- TABLE -->
            <table>

                <tr>

                    <th>Room</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

                <!-- ROW 1 -->
                <tr>

                    <td>Conference Room A</td>

                    <td>20 May 2026</td>

                    <td>10:00 - 12:00</td>

                    <td>Project Meeting</td>

                    <td>

                        <span class="badge badge-success">
                            Approved
                        </span>

                    </td>

                    <td>

                        <button class="btn"
                        style="
                        background:#ecfdf5;
                        color:#10b981;
                        padding:10px 16px;
                        font-size:13px;">

                            Details

                        </button>

                    </td>

                </tr>

                <!-- ROW 2 -->
                <tr>

                    <td>Study Room B</td>

                    <td>18 May 2026</td>

                    <td>13:00 - 15:00</td>

                    <td>Study Group</td>

                    <td>

                        <span class="badge badge-warning">
                            Pending
                        </span>

                    </td>

                    <td>

                        <button class="btn"
                        style="
                        background:#fef3c7;
                        color:#d97706;
                        padding:10px 16px;
                        font-size:13px;">

                            Waiting

                        </button>

                    </td>

                </tr>

                <!-- ROW 3 -->
                <tr>

                    <td>Seminar Hall</td>

                    <td>15 May 2026</td>

                    <td>09:00 - 11:00</td>

                    <td>Campus Workshop</td>

                    <td>

                        <span class="badge badge-danger">
                            Rejected
                        </span>

                    </td>

                    <td>

                        <button class="btn"
                        style="
                        background:#fee2e2;
                        color:#dc2626;
                        padding:10px 16px;
                        font-size:13px;">

                            Rejected

                        </button>

                    </td>

                </tr>

                <!-- ROW 4 -->
                <tr>

                    <td>Discussion Room</td>

                    <td>12 May 2026</td>

                    <td>14:00 - 16:00</td>

                    <td>Research Discussion</td>

                    <td>

                        <span class="badge badge-success">
                            Approved
                        </span>

                    </td>

                    <td>

                        <button class="btn"
                        style="
                        background:#ecfdf5;
                        color:#10b981;
                        padding:10px 16px;
                        font-size:13px;">

                            Details

                        </button>

                    </td>

                </tr>

            </table>

        </div>

    </div>

</div>

</body>
</html>