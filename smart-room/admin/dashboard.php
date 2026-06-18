<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// STATISTIK DARI DATABASE
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
$total_rooms    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rooms WHERE status='Tersedia'"))['total'];
$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];
$total_pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='Pending'"))['total'];

// RECENT BOOKINGS
$recent = mysqli_query($conn,
    "SELECT b.*, u.nama, r.nama_ruangan
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN rooms r ON b.room_id = r.id
     ORDER BY b.created_at DESC
     LIMIT 5"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_admin.php'; ?>

    <div class="main-content">

        <?php include '../layout/navbar.php'; ?>

        <!-- STATISTIC CARDS -->
        <div class="dashboard-grid">

            <div class="card stat-card">
                <div><div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_bookings ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#eef4ff;color:#2563eb;"><i class="fa-solid fa-door-open"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_rooms ?></h3>
                    <p>Ruangan Tersedia</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-users"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_users ?></h3>
                    <p>Registered Users</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fef2f2;color:#dc2626;"><i class="fa-regular fa-clock"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_pending ?></h3>
                    <p>Pending Requests</p>
                </div>
            </div>

        </div>

        <!-- QUICK ACTION -->
        <div class="dashboard-grid">

            <a href="rooms.php" class="card" style="display:flex;justify-content:space-between;align-items:center;background:#f6fffb;text-decoration:none;color:inherit;">
                <div style="display:flex;gap:18px;align-items:center;">
                    <div class="stat-icon"><i class="fa-solid fa-door-open"></i></div>
                    <div>
                        <h3 style="font-size:20px;margin-bottom:5px;">Manage Rooms</h3>
                        <p style="color:#64748b;">Add, edit, and manage room data</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:#64748b;font-size:18px;"></i>
            </a>

            <a href="bookings.php" class="card" style="display:flex;justify-content:space-between;align-items:center;background:#f6fffb;text-decoration:none;color:inherit;">
                <div style="display:flex;gap:18px;align-items:center;">
                    <div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <div>
                        <h3 style="font-size:20px;margin-bottom:5px;">Manage Bookings</h3>
                        <p style="color:#64748b;">Approve or reject booking requests</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right" style="color:#64748b;font-size:18px;"></i>
            </a>

        </div>

        <!-- RECENT BOOKINGS TABLE -->
        <div class="table-container">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2 style="font-size:22px;">Recent Booking Requests</h2>
                <a href="bookings.php" class="btn btn-primary">View All</a>
            </div>

            <table>
                <tr>
                    <th>User</th>
                    <th>Room</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>

                <?php if(mysqli_num_rows($recent) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['nama_ruangan']) ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= substr($row['jam'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?></td>
                        <td>
                            <?php if($row['status'] == 'Approved'): ?>
                                <span class="badge badge-success">Approved</span>
                            <?php elseif($row['status'] == 'Pending'): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Rejected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;color:#64748b;padding:30px;">No bookings yet.</td>
                    </tr>
                <?php endif; ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>