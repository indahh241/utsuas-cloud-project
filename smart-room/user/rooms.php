<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Rooms | Smart Campus</title>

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

                <h1>Available Rooms</h1>

                <p>
                    Find and reserve campus rooms easily.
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
             SEARCH & FILTER
        ========================================== -->

        <div class="card"
        style="
        margin-bottom:25px;
        display:flex;
        justify-content:space-between;
        gap:15px;
        flex-wrap:wrap;
        align-items:center;">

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

            <!-- FILTER -->
            <select class="form-control"
            style="
            width:220px;">

                <option>All Capacity</option>
                <option>10 Persons</option>
                <option>20 Persons</option>
                <option>50 Persons</option>

            </select>

        </div>

        <!-- =========================================
             ROOM GRID
        ========================================== -->

        <div class="room-grid">

            <!-- ROOM CARD 1 -->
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
                    Modern room for meetings,
                    discussions, and presentations.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:18px;">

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

                <button class="btn btn-primary"
                style="width:100%;">

                    Book Now

                </button>

            </div>

            <!-- ROOM CARD 2 -->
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
                    Comfortable study room
                    for group discussions.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:18px;">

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

                <button class="btn"
                style="
                width:100%;
                background:#e2e8f0;
                color:#475569;">

                    Unavailable

                </button>

            </div>

            <!-- ROOM CARD 3 -->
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
                    Large seminar room
                    for campus events and workshops.
                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:18px;">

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

                <button class="btn btn-primary"
                style="width:100%;">

                    Book Now

                </button>

            </div>

        </div>

    </div>

</div>

</body>
</html>