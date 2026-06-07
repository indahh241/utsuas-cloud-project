<?php include '../layout/header.php'; ?>

<?php include '../layout/sidebar_user.php'; ?>

<?php include '../layout/navbar.php'; ?>


<!-- =========================================
     DASHBOARD CONTENT
========================================= -->

<!-- =========================================
     STATISTIC CARDS
========================================= -->

<div class="dashboard-grid">

    <!-- CARD 1 -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon">
                <i class="fa-solid fa-door-open"></i>
            </div>

        </div>

        <div class="stat-info">

            <h3>24</h3>

            <p>Available Rooms</p>

        </div>

    </div>

    <!-- CARD 2 -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon"
            style="
            background:#eef4ff;
            color:#2563eb;">

                <i class="fa-solid fa-calendar-days"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>8</h3>

            <p>Active Bookings</p>

        </div>

    </div>

    <!-- CARD 3 -->
    <div class="card stat-card">

        <div>

            <div class="stat-icon"
            style="
            background:#fff7ed;
            color:#ea580c;">

                <i class="fa-regular fa-clock"></i>

            </div>

        </div>

        <div class="stat-info">

            <h3>5</h3>

            <p>Pending Requests</p>

        </div>

    </div>

</div>

<!-- =========================================
     QUICK ACTION
========================================= -->

<div class="dashboard-grid">

    <!-- BOOK ROOM -->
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

                <i class="fa-solid fa-bookmark"></i>

            </div>

            <div>

                <h3 style="
                font-size:20px;
                margin-bottom:5px;">

                    Book Room

                </h3>

                <p style="color:#64748b;">

                    Find and reserve available room

                </p>

            </div>

        </div>

        <i class="fa-solid fa-chevron-right"
        style="
        color:#64748b;
        font-size:18px;"></i>

    </div>

    <!-- HISTORY -->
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

                <i class="fa-solid fa-clock-rotate-left"></i>

            </div>

            <div>

                <h3 style="
                font-size:20px;
                margin-bottom:5px;">

                    My Bookings

                </h3>

                <p style="color:#64748b;">

                    Check your booking history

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

            Recent Bookings

        </h2>

        <button class="btn btn-primary">

            View All

        </button>

    </div>

    <table>

        <tr>

            <th>Room Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Purpose</th>
            <th>Status</th>

        </tr>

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

        </tr>

        <tr>

            <td>Seminar Hall</td>
            <td>18 May 2026</td>
            <td>13:00 - 15:00</td>
            <td>Workshop</td>

            <td>

                <span class="badge badge-warning">

                    Pending

                </span>

            </td>

        </tr>

        <tr>

            <td>Study Room 2</td>
            <td>17 May 2026</td>
            <td>09:00 - 10:00</td>
            <td>Discussion</td>

            <td>

                <span class="badge badge-danger">

                    Rejected

                </span>

            </td>

        </tr>

    </table>

</div>


<?php include '../layout/footer.php'; ?>