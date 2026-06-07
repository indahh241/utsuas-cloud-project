<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Book Room | Smart Campus</title>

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

                <h1>Book a Room</h1>

                <p>
                    Reserve campus rooms quickly and easily.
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
             BOOKING FORM
        ========================================== -->

        <div class="dashboard-grid">

            <!-- FORM -->
            <div class="card">

                <div style="
                margin-bottom:25px;">

                    <h2 style="
                    font-size:24px;
                    margin-bottom:8px;">

                        Booking Form

                    </h2>

                    <p style="color:#64748b;">

                        Complete the form below to reserve a room.

                    </p>

                </div>

                <form>

                    <!-- ROOM -->
                    <div class="form-group">

                        <label>Select Room</label>

                        <select class="form-control">

                            <option>Choose Room</option>
                            <option>Conference Room A</option>
                            <option>Study Room B</option>
                            <option>Seminar Hall</option>

                        </select>

                    </div>

                    <!-- DATE -->
                    <div class="form-group">

                        <label>Booking Date</label>

                        <input type="date"
                        class="form-control">

                    </div>

                    <!-- TIME -->
                    <div class="dashboard-grid">

                        <div class="form-group">

                            <label>Start Time</label>

                            <input type="time"
                            class="form-control">

                        </div>

                        <div class="form-group">

                            <label>End Time</label>

                            <input type="time"
                            class="form-control">

                        </div>

                    </div>

                    <!-- PARTICIPANTS -->
                    <div class="form-group">

                        <label>Total Participants</label>

                        <input type="number"
                        class="form-control"
                        placeholder="Enter total participants">

                    </div>

                    <!-- PURPOSE -->
                    <div class="form-group">

                        <label>Purpose</label>

                        <textarea
                        class="form-control"
                        rows="5"
                        placeholder="Write booking purpose..."
                        style="resize:none;"></textarea>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                    class="btn btn-primary"
                    style="
                    width:100%;
                    margin-top:10px;">

                        Submit Booking

                    </button>

                </form>

            </div>

            <!-- =========================================
                 BOOKING INFO
            ========================================== -->

            <div style="
            display:flex;
            flex-direction:column;
            gap:25px;">

                <!-- INFO CARD -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:20px;">

                        <h3 style="font-size:20px;">

                            Room Information

                        </h3>

                        <i class="fa-solid fa-circle-info"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:18px;">

                        <div style="
                        display:flex;
                        justify-content:space-between;">

                            <span style="color:#64748b;">
                                Capacity
                            </span>

                            <strong>
                                20 Persons
                            </strong>

                        </div>

                        <div style="
                        display:flex;
                        justify-content:space-between;">

                            <span style="color:#64748b;">
                                Location
                            </span>

                            <strong>
                                Building A
                            </strong>

                        </div>

                        <div style="
                        display:flex;
                        justify-content:space-between;">

                            <span style="color:#64748b;">
                                Facilities
                            </span>

                            <strong>
                                Projector, AC
                            </strong>

                        </div>

                        <div style="
                        display:flex;
                        justify-content:space-between;">

                            <span style="color:#64748b;">
                                Status
                            </span>

                            <span class="badge badge-success">

                                Available

                            </span>

                        </div>

                    </div>

                </div>

                <!-- RULES -->
                <div class="card">

                    <div style="
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    margin-bottom:20px;">

                        <h3 style="font-size:20px;">

                            Booking Rules

                        </h3>

                        <i class="fa-solid fa-book"
                        style="
                        color:#10b981;
                        font-size:20px;"></i>

                    </div>

                    <div style="
                    display:flex;
                    flex-direction:column;
                    gap:16px;">

                        <div style="
                        display:flex;
                        gap:12px;">

                            <i class="fa-solid fa-check"
                            style="
                            color:#10b981;
                            margin-top:3px;"></i>

                            <p style="color:#64748b;">

                                Booking must be made at least
                                1 day before use.

                            </p>

                        </div>

                        <div style="
                        display:flex;
                        gap:12px;">

                            <i class="fa-solid fa-check"
                            style="
                            color:#10b981;
                            margin-top:3px;"></i>

                            <p style="color:#64748b;">

                                Maximum booking duration
                                is 4 hours.

                            </p>

                        </div>

                        <div style="
                        display:flex;
                        gap:12px;">

                            <i class="fa-solid fa-check"
                            style="
                            color:#10b981;
                            margin-top:3px;"></i>

                            <p style="color:#64748b;">

                                Keep the room clean after use.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
```
