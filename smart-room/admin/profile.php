<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_id = $_SESSION['id'];

// =========================================
// AMBIL DATA ADMIN
// =========================================
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$admin_id' AND role = 'admin'");
$admin  = mysqli_fetch_assoc($result);

if(!$admin){
    header('Location: ../auth/login.php');
    exit;
}

// =========================================
// STATISTIK
// =========================================
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM bookings WHERE status IN ('Approved','Rejected')"
))['total'];

$total_students = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users WHERE role = 'user'"
))['total'];

$total_rooms = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM rooms"
))['total'];

// =========================================
// RECENT ACTIVITY
// =========================================
$recent = mysqli_query($conn,
    "SELECT b.created_at, b.status, u.nama AS nama_user, r.nama_ruangan
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN rooms r ON b.room_id = r.id
     ORDER BY b.created_at DESC
     LIMIT 5"
);

// =========================================
// HANDLE FORM POST
// =========================================
$success_msg = '';
$error_msg   = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // UPDATE PROFILE
    if(isset($_POST['update_profile'])){
        $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

        // Cek email duplikat
        $cek = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM users WHERE email = '$email' AND id != '$admin_id'"
        ));

        if($cek){
            $error_msg = 'Email sudah digunakan oleh akun lain.';
        } else {
            mysqli_query($conn,
                "UPDATE users SET nama='$nama', email='$email', no_hp='$no_hp' WHERE id='$admin_id'"
            );
            $success_msg = 'Profil berhasil diperbarui.';

            // Refresh data
            $result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$admin_id'");
            $admin  = mysqli_fetch_assoc($result);
        }
    }

    // GANTI PASSWORD
    if(isset($_POST['change_password'])){
        $current  = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm  = $_POST['confirm_password'];

        if($current !== $admin['password']){
            $error_msg = 'Password saat ini tidak sesuai.';
        } elseif(strlen($new_pass) < 6){
            $error_msg = 'Password baru minimal 6 karakter.';
        } elseif($new_pass !== $confirm){
            $error_msg = 'Konfirmasi password tidak cocok.';
        } else {
            $new_pass_esc = mysqli_real_escape_string($conn, $new_pass);
            mysqli_query($conn, "UPDATE users SET password='$new_pass_esc' WHERE id='$admin_id'");
            $success_msg = 'Password berhasil diubah.';
            $admin['password'] = $new_pass;
        }
    }
}

$foto_src = !empty($admin['foto'])
    ? '../uploads/' . htmlspecialchars($admin['foto'])
    : 'https://i.pravatar.cc/150?img=47';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Smart Room Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin:0; padding:0; width:100%; min-height:100vh; }
        .main-container { display:flex; min-height:100vh; width:100%; }
        .sidebar { position:fixed; left:0; top:0; bottom:0; width:250px; z-index:100; }
        .main-content { margin-left:250px; width:calc(100% - 250px); min-height:100vh; padding:28px; box-sizing:border-box; }
        @media(max-width:992px){
            .sidebar { width:80px; }
            .main-content { margin-left:80px; width:calc(100% - 80px); }
        }
        @media(max-width:768px){
            .sidebar { width:70px; }
            .main-content { margin-left:70px; width:calc(100% - 70px); padding:16px; }
        }
    </style>
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_admin.php'; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-title">
                <h1>Administrator Profile</h1>
                <p>Manage your administrator account information.</p>
            </div>
            <div class="profile-box">
                <i class="fa-regular fa-bell" style="font-size:20px;color:#64748b;"></i>
                <img src="<?= $foto_src ?>" alt="">
                <div>
                    <strong><?= htmlspecialchars($admin['nama']) ?></strong>
                    <p style="font-size:13px;color:#64748b;margin-top:3px;">Smart Room Booking Admin</p>
                </div>
            </div>
        </div>

        <!-- ALERT -->
        <?php if($success_msg): ?>
            <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success_msg) ?>
            </div>
        <?php endif; ?>
        <?php if($error_msg): ?>
            <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:12px 18px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error_msg) ?>
            </div>
        <?php endif; ?>

        <!-- PROFILE CARD -->
        <div class="card" style="margin-bottom:25px;display:flex;gap:30px;align-items:center;flex-wrap:wrap;">
            <img src="<?= $foto_src ?>" alt="" style="width:130px;height:130px;border-radius:50%;object-fit:cover;">
            <div>
                <h2 style="font-size:28px;margin-bottom:10px;"><?= htmlspecialchars($admin['nama']) ?></h2>
                <p style="color:#64748b;margin-bottom:10px;">System Administrator</p>
                <span class="badge badge-success">Active Account</span>
                <p style="color:#94a3b8;font-size:13px;margin-top:8px;">
                    <i class="fa-regular fa-envelope" style="margin-right:5px;"></i>
                    <?= htmlspecialchars($admin['email']) ?>
                </p>
                <p style="color:#94a3b8;font-size:13px;margin-top:4px;">
                    <i class="fa-regular fa-clock" style="margin-right:5px;"></i>
                    Bergabung: <?= date('d M Y', strtotime($admin['created_at'])) ?>
                </p>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="dashboard-grid">

            <div class="card stat-card">
                <div><div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_bookings) ?></h3>
                    <p>Total Bookings Managed</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#eef4ff;color:#2563eb;"><i class="fa-solid fa-users"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_students) ?></h3>
                    <p>Students Registered</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-door-open"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_rooms) ?></h3>
                    <p>Rooms Managed</p>
                </div>
            </div>

        </div>

        <!-- FORMS -->
        <div class="dashboard-grid">

            <!-- UPDATE PROFILE -->
            <div class="card">
                <h2 style="font-size:22px;margin-bottom:20px;">Personal Information</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($admin['nama']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($admin['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="no_hp" class="form-control"
                            value="<?= htmlspecialchars($admin['no_hp'] ?? '') ?>"
                            placeholder="Belum diisi">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk" style="margin-right:6px;"></i> Update Profile
                    </button>
                </form>
            </div>

            <!-- CHANGE PASSWORD -->
            <div class="card">
                <h2 style="font-size:22px;margin-bottom:20px;">Security Settings</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" minlength="6" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fa-solid fa-lock" style="margin-right:6px;"></i> Change Password
                    </button>
                </form>
            </div>

        </div>

        <!-- RECENT ACTIVITY -->
        <div class="table-container">
            <h2 style="font-size:22px;margin-bottom:20px;">Recent Activity</h2>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Status</th>
                </tr>
                <?php if(mysqli_num_rows($recent) == 0): ?>
                    <tr>
                        <td colspan="3" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada aktivitas.</td>
                    </tr>
                <?php else: ?>
                    <?php while($act = mysqli_fetch_assoc($recent)): ?>
                        <?php
                            if($act['status'] == 'Approved')      { $badge = 'badge-success'; }
                            elseif($act['status'] == 'Rejected')  { $badge = 'badge-danger';  }
                            else                                   { $badge = 'badge-warning'; }
                        ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($act['created_at'])) ?></td>
                            <td>
                                Booking ruangan <strong><?= htmlspecialchars($act['nama_ruangan']) ?></strong>
                                oleh <strong><?= htmlspecialchars($act['nama_user']) ?></strong>
                            </td>
                            <td><span class="badge <?= $badge ?>"><?= $act['status'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>