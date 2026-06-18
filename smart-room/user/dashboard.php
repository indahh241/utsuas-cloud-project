<?php
include '../config/database.php';

session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Statistik
$total_rooms = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms WHERE status='Tersedia'")
)['total'];

$total_approved = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE user_id='$user_id' AND status='Approved'")
)['total'];

$total_pending = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE user_id='$user_id' AND status='Pending'")
)['total'];

$recent_bookings = mysqli_query($conn, "
    SELECT
        bookings.*,
        rooms.nama_ruangan
    FROM bookings
    JOIN rooms ON bookings.room_id = rooms.id
    WHERE bookings.user_id='$user_id'
    ORDER BY bookings.created_at DESC
    LIMIT 5
");
?>

<?php include '../layout/header.php'; ?>
<?php include '../layout/sidebar_user.php'; ?>
<?php include '../layout/navbar.php'; ?>

<!-- =========================================
     STATISTIC CARDS
========================================= -->

<div class="dashboard-grid">

    <div class="card stat-card">

        <div>
            <div class="stat-icon">
                <i class="fa-solid fa-door-open"></i>
            </div>
        </div>

        <div class="stat-info">
            <h3><?= $total_rooms ?></h3>
            <p>Available Rooms</p>
        </div>

    </div>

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
            <h3><?= $total_approved ?></h3>
            <p>Approved Bookings</p>
        </div>

    </div>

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
            <h3><?= $total_pending ?></h3>
            <p>Pending Requests</p>
        </div>

    </div>

</div>

<!-- =========================================
     QUICK ACTION
========================================= -->

<div class="dashboard-grid">

    <a href="book_room.php"
       style="text-decoration:none;color:inherit;">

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

    </a>

    <a href="my_bookings.php"
       style="text-decoration:none;color:inherit;">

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

    </a>

</div>

<!-- =========================================
     RECENT BOOKINGS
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

        <a href="history.php" class="btn btn-primary">
            View All
        </a>

    </div>

    <table>

        <tr>
            <th>Room Name</th>
            <th>Date</th>
            <th>Time</th>
            <th>Purpose</th>
            <th>Status</th>
        </tr>

        <?php if(mysqli_num_rows($recent_bookings) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($recent_bookings)): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($row['nama_ruangan']) ?>
                </td>

                <td>
                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                </td>

                <td>
                    <?= substr($row['jam'],0,5) ?>
                    -
                    <?= substr($row['jam_selesai'],0,5) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['tujuan']) ?>
                </td>

                <td>

                    <?php if($row['status'] == 'Approved'): ?>

                        <span class="badge badge-success">
                            Approved
                        </span>

                    <?php elseif($row['status'] == 'Rejected'): ?>

                        <span class="badge badge-danger">
                            Rejected
                        </span>

                    <?php else: ?>

                        <span class="badge badge-warning">
                            Pending
                        </span>

                    <?php endif; ?>

                </td>

            </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>

                <td colspan="5"
                    style="
                    text-align:center;
                    padding:20px;">

                    Belum ada data booking

                </td>

            </tr>

        <?php endif; ?>

    </table>

</div>

<?php include '../layout/footer.php'; ?>