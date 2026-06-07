<?php include '../layout/sidebar_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Manage Rooms | Smart Campus Admin</title>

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

                <h1>Manage Rooms</h1>

                <p>
                    Control all campus rooms and facilities.
                </p>

            </div>

            <div class="profile-box">

                <i class="fa-regular fa-bell"
                style="font-size:20px;color:#64748b;"></i>

                <img src="https://i.pravatar.cc/100?img=12"
                alt="">

                <div>

                    <strong>Admin</strong>

                    <p style="
                    font-size:13px;
                    color:#64748b;
                    margin-top:3px;">

                        Administrator

                    </p>

                </div>

            </div>

        </div>

        <!-- =========================================
             SEARCH & ADD BUTTON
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
                placeholder="Search room..."
                style="padding-left:45px;">

            </div>

            <!-- ADD ROOM -->
            <button class="btn btn-primary">

                <i class="fa-solid fa-plus"></i>

                Add New Room

            </button>

        </div>

        <!-- =========================================
             ROOM GRID
        ========================================== -->

        <div class="room-grid">

            <!-- ROOM 1 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:10px;">

                    <h3>Conference Room A</h3>

                    <span class="badge badge-success">

                        Available

                    </span>

                </div>

                <p>
                    Modern meeting room with projector,
                    smart TV, and air conditioning.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin:18px 0;">

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-users"></i>

                        20 Persons

                    </div>

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-location-dot"></i>

                        Building A

                    </div>

                </div>

                <div style="
                display:flex;
                gap:12px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Edit

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Delete

                    </button>

                </div>

            </div>

            <!-- ROOM 2 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1517502884422-41eaead166d4?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:10px;">

                    <h3>Study Room B</h3>

                    <span class="badge badge-warning">

                        Busy

                    </span>

                </div>

                <p>
                    Comfortable discussion room
                    for students and teamwork sessions.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin:18px 0;">

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-users"></i>

                        10 Persons

                    </div>

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-location-dot"></i>

                        Building B

                    </div>

                </div>

                <div style="
                display:flex;
                gap:12px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Edit

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Delete

                    </button>

                </div>

            </div>

            <!-- ROOM 3 -->
            <div class="card room-card">

                <img src="https://images.unsplash.com/photo-1497366412874-3415097a27e7?q=80&w=1200"
                alt="">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:10px;">

                    <h3>Seminar Hall</h3>

                    <span class="badge badge-success">

                        Available

                    </span>

                </div>

                <p>
                    Large seminar hall for events,
                    workshops, and presentations.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin:18px 0;">

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-users"></i>

                        50 Persons

                    </div>

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    color:#64748b;
                    font-size:14px;">

                        <i class="fa-solid fa-location-dot"></i>

                        Building C

                    </div>

                </div>

                <div style="
                display:flex;
                gap:12px;">

                    <button class="btn btn-primary"
                    style="flex:1;">

                        Edit

                    </button>

                    <button class="btn"
                    style="
                    flex:1;
                    background:#fee2e2;
                    color:#dc2626;">

                        Delete

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>