<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// STATISTIK
$total_bookings  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
$total_approved  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='Approved'"))['total'];
$total_pending   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='Pending'"))['total'];
$total_rejected  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='Rejected'"))['total'];
$total_users     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];

// MOST USED ROOM
$most_used = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT r.nama_ruangan, COUNT(b.id) as total
     FROM bookings b
     JOIN rooms r ON b.room_id = r.id
     WHERE b.status='Approved'
     GROUP BY b.room_id
     ORDER BY total DESC
     LIMIT 1"
));

// MONTHLY DATA
$monthly     = mysqli_query($conn,
    "SELECT MONTH(tanggal) as bulan, COUNT(*) as total
     FROM bookings
     WHERE YEAR(tanggal) = YEAR(NOW())
     GROUP BY MONTH(tanggal)
     ORDER BY bulan ASC"
);
$monthly_data = array_fill(1, 12, 0);
while($m = mysqli_fetch_assoc($monthly)){
    $monthly_data[(int)$m['bulan']] = (int)$m['total'];
}
$max_monthly  = max($monthly_data) ?: 1;
$bulan_names  = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

// RECENT ACTIVITY
$recent = mysqli_query($conn,
    "SELECT b.*, u.nama, r.nama_ruangan
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN rooms r ON b.room_id = r.id
     ORDER BY b.created_at DESC
     LIMIT 10"
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | Smart Room Booking Admin</title>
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
                <div><div class="stat-icon" style="background:#ecfeff;color:#0891b2;"><i class="fa-solid fa-users"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_users ?></h3>
                    <p>Active Students</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-door-open"></i></div></div>
                <div class="stat-info">
                    <h3><?= $most_used ? htmlspecialchars($most_used['nama_ruangan']) : '-' ?></h3>
                    <p>Most Used Room</p>
                </div>
            </div>

        </div>

        <!-- CHARTS & SUMMARY -->
        <div class="dashboard-grid">

            <!-- MONTHLY BAR -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <h3 style="font-size:20px;">Monthly Booking (<?= date('Y') ?>)</h3>
                    <i class="fa-solid fa-chart-column" style="color:#10b981;font-size:22px;"></i>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <?php foreach($monthly_data as $bulan => $total): ?>
                    <div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span style="color:#64748b;"><?= $bulan_names[$bulan] ?></span>
                            <strong><?= $total ?></strong>
                        </div>
                        <div style="width:100%;height:10px;background:#e2e8f0;border-radius:20px;">
                            <div style="width:<?= round(($total/$max_monthly)*100) ?>%;height:100%;background:#10b981;border-radius:20px;transition:width .3s;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <h3 style="font-size:20px;">Usage Summary</h3>
                    <i class="fa-solid fa-chart-pie" style="color:#10b981;font-size:22px;"></i>
                </div>
                <div style="display:flex;flex-direction:column;gap:18px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Approved</span>
                        <strong style="color:#16a34a;"><?= $total_approved ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Pending</span>
                        <strong style="color:#d97706;"><?= $total_pending ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Rejected</span>
                        <strong style="color:#dc2626;"><?= $total_rejected ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;border-top:1px solid #e2e8f0;padding-top:16px;">
                        <span style="color:#64748b;">Approval Rate</span>
                        <strong><?= $total_bookings > 0 ? round(($total_approved/$total_bookings)*100) : 0 ?>%</strong>
                    </div>
                </div>
            </div>

        </div>

        <!-- REPORT TABLE -->
        <div class="table-container">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2 style="font-size:22px;">Recent Activity</h2>
                <a href="export_report.php" class="btn btn-primary">
                    <i class="fa-solid fa-file-export"></i> Export
                </a>
            </div>

            <table>
                <tr>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>User</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                </tr>

                <?php if(mysqli_num_rows($recent) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_ruangan']) ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= substr($row['jam'],0,5) ?> - <?= substr($row['jam_selesai'],0,5) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['tujuan'] ?? '-') ?></td>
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
                        <td colspan="6" style="text-align:center;color:#64748b;padding:30px;">
                            Belum ada data.
                        </td>
                    </tr>
                <?php endif; ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>