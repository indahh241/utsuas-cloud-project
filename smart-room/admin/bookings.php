<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$success = "";
$error   = "";

/*
|--------------------------------------------------------------------------
| APPROVE
|--------------------------------------------------------------------------
*/
if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE bookings SET status='Approved' WHERE id='$id'");
    $success = "Booking berhasil diapprove!";
}

/*
|--------------------------------------------------------------------------
| REJECT — bisa dengan catatan admin
|--------------------------------------------------------------------------
*/
if(isset($_POST['reject_booking'])){
    $id      = (int)$_POST['id'];
    $catatan = mysqli_real_escape_string($conn, trim($_POST['catatan_admin']));
    mysqli_query($conn, "UPDATE bookings SET status='Rejected', catatan_admin='$catatan' WHERE id='$id'");
    $success = "Booking berhasil direject!";
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id'");
    $success = "Booking berhasil dihapus!";
}

/*
|--------------------------------------------------------------------------
| READ — Filter & Search
|--------------------------------------------------------------------------
*/
$where = "WHERE 1=1";

if(isset($_GET['status']) && in_array($_GET['status'], ['Pending','Approved','Rejected'])){
    $st     = $_GET['status'];
    $where .= " AND b.status='$st'";
}

if(isset($_GET['search']) && !empty($_GET['search'])){
    $s      = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (u.nama LIKE '%$s%' OR r.nama_ruangan LIKE '%$s%' OR b.tujuan LIKE '%$s%')";
}

$bookings = mysqli_query($conn,
    "SELECT b.*, u.nama as nama_user, u.email, r.nama_ruangan, r.gambar, r.lokasi
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN rooms r ON b.room_id = r.id
     $where
     ORDER BY b.created_at DESC"
);

// Hitung per status untuk badge counter
$count_pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bookings WHERE status='Pending'"))['c'];
$count_approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bookings WHERE status='Approved'"))['c'];
$count_rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bookings WHERE status='Rejected'"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_admin.php'; ?>

    <div class="main-content">

        <?php include '../layout/navbar.php'; ?>

        <!-- ALERT -->
        <?php if($success): ?>
            <div style="background:#dcfce7;color:#16a34a;padding:14px;border-radius:12px;margin-bottom:20px;">
                <i class="fa-solid fa-circle-check"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <!-- FILTER TABS -->
        <div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
            <a href="bookings.php"
                class="btn <?= !isset($_GET['status']) ? 'btn-primary' : '' ?>"
                style="<?= !isset($_GET['status']) ? '' : 'background:#f1f5f9;color:#334155;' ?>">
                Semua
            </a>
            <a href="bookings.php?status=Pending"
                class="btn <?= (isset($_GET['status']) && $_GET['status']=='Pending') ? 'btn-primary' : '' ?>"
                style="<?= (isset($_GET['status']) && $_GET['status']=='Pending') ? '' : 'background:#fef9c3;color:#854d0e;' ?>">
                Pending <span style="background:#f59e0b;color:#fff;border-radius:20px;padding:1px 8px;font-size:12px;margin-left:5px;"><?= $count_pending ?></span>
            </a>
            <a href="bookings.php?status=Approved"
                class="btn <?= (isset($_GET['status']) && $_GET['status']=='Approved') ? 'btn-primary' : '' ?>"
                style="<?= (isset($_GET['status']) && $_GET['status']=='Approved') ? '' : 'background:#dcfce7;color:#166534;' ?>">
                Approved <span style="background:#10b981;color:#fff;border-radius:20px;padding:1px 8px;font-size:12px;margin-left:5px;"><?= $count_approved ?></span>
            </a>
            <a href="bookings.php?status=Rejected"
                class="btn <?= (isset($_GET['status']) && $_GET['status']=='Rejected') ? 'btn-primary' : '' ?>"
                style="<?= (isset($_GET['status']) && $_GET['status']=='Rejected') ? '' : 'background:#fee2e2;color:#991b1b;' ?>">
                Rejected <span style="background:#dc2626;color:#fff;border-radius:20px;padding:1px 8px;font-size:12px;margin-left:5px;"><?= $count_rejected ?></span>
            </a>
        </div>

        <!-- SEARCH -->
        <form method="GET" style="margin-bottom:25px;">
            <?php if(isset($_GET['status'])): ?>
                <input type="hidden" name="status" value="<?= $_GET['status'] ?>">
            <?php endif; ?>
            <div class="card" style="display:flex;gap:10px;align-items:center;">
                <div style="flex:1;position:relative;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position:absolute;top:50%;left:16px;transform:translateY(-50%);color:#94a3b8;"></i>
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama user, ruangan, atau tujuan..."
                        style="padding-left:45px;"
                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="bookings.php" class="btn" style="background:#f1f5f9;color:#334155;">Reset</a>
            </div>
        </form>

        <!-- BOOKING CARDS -->
        <div class="room-grid">

            <?php if(mysqli_num_rows($bookings) > 0): ?>
                <?php while($b = mysqli_fetch_assoc($bookings)): ?>

                <div class="card room-card">

                    <?php
                        $src = (!empty($b['gambar']) && file_exists('../assets/uploads/'.$b['gambar']))
                            ? '../assets/uploads/' . $b['gambar']
                            : 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?q=80&w=800';
                    ?>
                    <img src="<?= $src ?>" alt="">

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                        <h3><?= htmlspecialchars($b['nama_ruangan']) ?></h3>
                        <?php if($b['status'] == 'Approved'): ?>
                            <span class="badge badge-success">Approved</span>
                        <?php elseif($b['status'] == 'Pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Rejected</span>
                        <?php endif; ?>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">

                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;"><i class="fa-solid fa-user"></i> User</span>
                            <strong><?= htmlspecialchars($b['nama_user']) ?></strong>
                        </div>

                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;"><i class="fa-solid fa-calendar"></i> Tanggal</span>
                            <strong><?= date('d M Y', strtotime($b['tanggal'])) ?></strong>
                        </div>

                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;"><i class="fa-solid fa-clock"></i> Jam</span>
                            <strong><?= substr($b['jam'],0,5) ?> - <?= substr($b['jam_selesai'],0,5) ?></strong>
                        </div>

                        <?php if(!empty($b['lokasi'])): ?>
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;"><i class="fa-solid fa-location-dot"></i> Lokasi</span>
                            <strong><?= htmlspecialchars($b['lokasi']) ?></strong>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($b['tujuan'])): ?>
                        <div style="background:#f8fafc;padding:10px;border-radius:8px;font-size:14px;">
                            <span style="color:#64748b;">Tujuan:</span><br>
                            <?= htmlspecialchars($b['tujuan']) ?>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($b['catatan_admin'])): ?>
                        <div style="background:#fef2f2;padding:10px;border-radius:8px;font-size:14px;">
                            <span style="color:#dc2626;">Catatan Admin:</span><br>
                            <?= htmlspecialchars($b['catatan_admin']) ?>
                        </div>
                        <?php endif; ?>

                    </div>

                    <!-- TOMBOL AKSI -->
                    <?php if($b['status'] == 'Pending'): ?>

                        <a href="bookings.php?approve=<?= $b['id'] ?>"
                            class="btn btn-primary" style="width:100%;text-align:center;margin-bottom:8px;"
                            onclick="return confirm('Approve booking ini?')">
                            <i class="fa-solid fa-check"></i> Approve
                        </a>

                        <!-- Form Reject dengan catatan -->
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <textarea name="catatan_admin" class="form-control"
                                placeholder="Alasan penolakan (opsional)..."
                                rows="2" style="margin-bottom:8px;font-size:13px;"></textarea>
                            <button type="submit" name="reject_booking"
                                class="btn" style="width:100%;background:#fee2e2;color:#dc2626;"
                                onclick="return confirm('Reject booking ini?')">
                                <i class="fa-solid fa-xmark"></i> Reject
                            </button>
                        </form>

                    <?php else: ?>

                        <a href="bookings.php?delete=<?= $b['id'] ?>"
                            class="btn" style="width:100%;background:#fee2e2;color:#dc2626;text-align:center;"
                            onclick="return confirm('Hapus booking ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>

                    <?php endif; ?>

                </div>

                <?php endwhile; ?>

            <?php else: ?>
                <div style="grid-column:span 3;text-align:center;padding:40px;color:#64748b;">
                    <i class="fa-solid fa-calendar-xmark" style="font-size:40px;margin-bottom:15px;display:block;"></i>
                    Tidak ada booking ditemukan.
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>