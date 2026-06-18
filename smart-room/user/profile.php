<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

// =========================================
// AMBIL DATA USER
// =========================================
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' AND role = 'user'");
$user   = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

// =========================================
// STATISTIK PERSONAL USER
// =========================================
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id'"
))['total'];

$total_approved = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id' AND status = 'Approved'"
))['total'];

$total_pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id' AND status = 'Pending'"
))['total'];

$total_rejected = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM bookings WHERE user_id = '$user_id' AND status = 'Rejected'"
))['total'];

// =========================================
// RIWAYAT BOOKING TERBARU
// =========================================
$recent = mysqli_query($conn,
    "SELECT b.created_at, b.tanggal, b.status, r.nama_ruangan
     FROM bookings b
     JOIN rooms r ON b.room_id = r.id
     WHERE b.user_id = '$user_id'
     ORDER BY b.created_at DESC
     LIMIT 5"
);

// =========================================
// HANDLE FORM POST
// =========================================
$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // UPDATE PROFILE
    if (isset($_POST['update_profile'])) {
        $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
        $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
        $no_hp    = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
        $nim      = mysqli_real_escape_string($conn, trim($_POST['nim'] ?? ''));
        $jurusan  = mysqli_real_escape_string($conn, trim($_POST['jurusan'] ?? ''));

        // Cek email duplikat
        $cek = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM users WHERE email = '$email' AND id != '$user_id'"
        ));

        if ($cek) {
            $error_msg = 'Email sudah digunakan oleh akun lain.';
        } else {
            mysqli_query($conn,
                "UPDATE users
                 SET nama='$nama', email='$email', no_hp='$no_hp', nim='$nim', jurusan='$jurusan'
                 WHERE id='$user_id'"
            );
            $success_msg = 'Profil berhasil diperbarui.';

            // Refresh data
            $result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
            $user   = mysqli_fetch_assoc($result);
        }
    }

    // GANTI PASSWORD
    if (isset($_POST['change_password'])) {
        $current  = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm  = $_POST['confirm_password'];

        if ($current !== $user['password']) {
            $error_msg = 'Password saat ini tidak sesuai.';
        } elseif (strlen($new_pass) < 6) {
            $error_msg = 'Password baru minimal 6 karakter.';
        } elseif ($new_pass !== $confirm) {
            $error_msg = 'Konfirmasi password tidak cocok.';
        } else {
            $new_pass_esc = mysqli_real_escape_string($conn, $new_pass);
            mysqli_query($conn, "UPDATE users SET password='$new_pass_esc' WHERE id='$user_id'");
            $success_msg = 'Password berhasil diubah.';
            $user['password'] = $new_pass;
        }
    }
}

// Avatar otomatis berdasarkan ID user (konsisten per user)
$avatar_index = ($user_id % 70) + 1;
$foto_src = !empty($user['foto'])
    ? '../uploads/' . htmlspecialchars($user['foto'])
    : 'https://i.pravatar.cc/150?img=' . $avatar_index;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Smart Room Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin: 0; padding: 0; width: 100%; min-height: 100vh; }
        .main-container { display: flex; min-height: 100vh; width: 100%; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; padding: 28px; box-sizing: border-box; }

        /* Progress bar booking */
        .booking-progress { display: flex; gap: 8px; align-items: center; margin-top: 10px; flex-wrap: wrap; }
        .progress-bar-wrap { flex: 1; min-width: 120px; background: #f1f5f9; border-radius: 999px; height: 8px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 999px; transition: width 0.4s ease; }
        .progress-label { font-size: 12px; color: #64748b; white-space: nowrap; }

        /* Info chip */
        .info-chip { display: inline-flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 12px; font-size: 13px; color: #475569; margin-right: 8px; margin-top: 6px; }
        .info-chip i { color: #94a3b8; font-size: 13px; }

        /* Avatar wrapper dengan ring */
        .avatar-ring { width: 130px; height: 130px; border-radius: 50%; padding: 3px; background: linear-gradient(135deg, #6366f1, #38bdf8); flex-shrink: 0; }
        .avatar-ring img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid #fff; display: block; }

        @media(max-width: 992px) {
            .sidebar { width: 80px; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
        }
        @media(max-width: 768px) {
            .sidebar { width: 70px; }
            .main-content { margin-left: 70px; width: calc(100% - 70px); padding: 16px; }
        }
    </style>
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_user.php'; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-title">
                <h1>My Profile</h1>
                <p>Kelola informasi akun dan keamanan Anda.</p>
            </div>
            <div class="profile-box">
                <i class="fa-regular fa-bell" style="font-size:20px;color:#64748b;"></i>
                <img src="<?= $foto_src ?>" alt="">
                <div>
                    <strong><?= htmlspecialchars($user['nama']) ?></strong>
                    <p style="font-size:13px;color:#64748b;margin-top:3px;">
                        <?= htmlspecialchars($user['jurusan'] ?? 'Mahasiswa') ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- ALERT -->
        <?php if ($success_msg): ?>
            <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success_msg) ?>
            </div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:12px 18px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error_msg) ?>
            </div>
        <?php endif; ?>

        <!-- PROFILE CARD -->
        <div class="card" style="margin-bottom:25px;display:flex;gap:28px;align-items:center;flex-wrap:wrap;">
            <div class="avatar-ring">
                <img src="<?= $foto_src ?>" alt="<?= htmlspecialchars($user['nama']) ?>">
            </div>
            <div style="flex:1;min-width:200px;">
                <h2 style="font-size:26px;margin-bottom:6px;"><?= htmlspecialchars($user['nama']) ?></h2>
                <span class="badge badge-success" style="margin-bottom:10px;display:inline-block;">Active Student</span>

                <div style="margin-top:8px;">
                    <span class="info-chip">
                        <i class="fa-regular fa-envelope"></i>
                        <?= htmlspecialchars($user['email']) ?>
                    </span>
                    <?php if (!empty($user['no_hp'])): ?>
                    <span class="info-chip">
                        <i class="fa-solid fa-phone"></i>
                        <?= htmlspecialchars($user['no_hp']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($user['nim'])): ?>
                    <span class="info-chip">
                        <i class="fa-solid fa-id-card"></i>
                        NIM: <?= htmlspecialchars($user['nim']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($user['jurusan'])): ?>
                    <span class="info-chip">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <?= htmlspecialchars($user['jurusan']) ?>
                    </span>
                    <?php endif; ?>
                    <span class="info-chip">
                        <i class="fa-regular fa-clock"></i>
                        Bergabung: <?= date('d M Y', strtotime($user['created_at'])) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- STATISTIK BOOKING PRIBADI -->
        <div class="dashboard-grid" style="margin-bottom:25px;">

            <div class="card stat-card">
                <div><div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_bookings) ?></h3>
                    <p>Total Booking Saya</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#f0fdf4;color:#16a34a;"><i class="fa-solid fa-calendar-check"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_approved) ?></h3>
                    <p>Booking Disetujui</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fefce8;color:#ca8a04;"><i class="fa-solid fa-clock-rotate-left"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_pending) ?></h3>
                    <p>Menunggu Persetujuan</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fef2f2;color:#dc2626;"><i class="fa-solid fa-calendar-xmark"></i></div></div>
                <div class="stat-info">
                    <h3><?= number_format($total_rejected) ?></h3>
                    <p>Booking Ditolak</p>
                </div>
            </div>

        </div>

        <!-- PROGRESS BOOKING -->
        <?php if ($total_bookings > 0): ?>
        <div class="card" style="margin-bottom:25px;">
            <h2 style="font-size:18px;margin-bottom:16px;">Ringkasan Status Booking</h2>
            <?php
                $pct_approved = round($total_approved / $total_bookings * 100);
                $pct_pending  = round($total_pending  / $total_bookings * 100);
                $pct_rejected = round($total_rejected / $total_bookings * 100);
            ?>
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#475569;margin-bottom:4px;">
                    <span><i class="fa-solid fa-circle" style="color:#16a34a;margin-right:5px;font-size:10px;"></i>Disetujui</span>
                    <span><?= $pct_approved ?>% (<?= $total_approved ?>)</span>
                </div>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:<?= $pct_approved ?>%;background:#22c55e;"></div>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#475569;margin-bottom:4px;">
                    <span><i class="fa-solid fa-circle" style="color:#ca8a04;margin-right:5px;font-size:10px;"></i>Menunggu</span>
                    <span><?= $pct_pending ?>% (<?= $total_pending ?>)</span>
                </div>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:<?= $pct_pending ?>%;background:#eab308;"></div>
                </div>
            </div>
            <div>
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#475569;margin-bottom:4px;">
                    <span><i class="fa-solid fa-circle" style="color:#dc2626;margin-right:5px;font-size:10px;"></i>Ditolak</span>
                    <span><?= $pct_rejected ?>% (<?= $total_rejected ?>)</span>
                </div>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:<?= $pct_rejected ?>%;background:#ef4444;"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- FORMS -->
        <div class="dashboard-grid">

            <!-- UPDATE PROFILE -->
            <div class="card">
                <h2 style="font-size:22px;margin-bottom:20px;">Informasi Pribadi</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($user['nama']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp" class="form-control"
                            value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>"
                            placeholder="Contoh: 08123456789">
                    </div>
                    <div class="form-group">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control"
                            value="<?= htmlspecialchars($user['nim'] ?? '') ?>"
                            placeholder="Nomor Induk Mahasiswa">
                    </div>
                    <div class="form-group">
                        <label>Jurusan / Program Studi</label>
                        <input type="text" name="jurusan" class="form-control"
                            value="<?= htmlspecialchars($user['jurusan'] ?? '') ?>"
                            placeholder="Contoh: Teknik Informatika">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk" style="margin-right:6px;"></i> Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- CHANGE PASSWORD -->
            <div class="card">
                <h2 style="font-size:22px;margin-bottom:20px;">Keamanan Akun</h2>
                <p style="color:#64748b;font-size:14px;margin-bottom:20px;">
                    Gunakan password yang kuat dan unik untuk melindungi akun Anda.
                </p>
                <form method="POST">
                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" class="form-control"
                            minlength="6" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control"
                            minlength="6" required>
                    </div>

                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;color:#64748b;">
                        <i class="fa-solid fa-shield-halved" style="color:#6366f1;margin-right:6px;"></i>
                        Tips: Kombinasikan huruf besar, kecil, angka, dan simbol.
                    </div>

                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fa-solid fa-lock" style="margin-right:6px;"></i> Ubah Password
                    </button>
                </form>
            </div>

        </div>

       

    </div>
</div>

</body>
</html>