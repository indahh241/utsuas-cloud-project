<?php
session_start();
include '../config/database.php';

// Cek session user
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Ambil data user untuk topbar
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user   = mysqli_fetch_assoc($result);

// Cek room_id
// Ambil semua ruangan tersedia untuk dropdown pilih ruangan
$all_rooms_q = mysqli_query($conn, "SELECT * FROM rooms WHERE status = 'Tersedia' ORDER BY nama_ruangan ASC");

$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
$room    = $room_id ? mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id = '$room_id'")) : null;

// Ambil error & data lama dari session (jika redirect dari process_booking)
$booking_errors = $_SESSION['booking_errors'] ?? [];
$booking_old    = $_SESSION['booking_old']    ?? [];
unset($_SESSION['booking_errors'], $_SESSION['booking_old']);

// Avatar otomatis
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
    <title>Book Room | Smart Room Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin: 0; padding: 0; width: 100%; min-height: 100vh; }
        .main-container { display: flex; min-height: 100vh; width: 100%; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; padding: 28px; box-sizing: border-box; }
        @media(max-width: 992px) { .sidebar { width: 80px; } .main-content { margin-left: 80px; width: calc(100% - 80px); } }
        @media(max-width: 768px) { .sidebar { width: 70px; } .main-content { margin-left: 70px; width: calc(100% - 70px); padding: 16px; } }
    </style>
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_user.php'; ?>

    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-title">
                <h1>Book a Room</h1>
                <p>Reservasi ruangan kampus dengan cepat dan mudah.</p>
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

        <!-- ERROR ALERT -->
        <?php if (!empty($booking_errors)): ?>
            <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:14px 18px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <strong>Booking gagal, periksa kembali:</strong>
                </div>
                <ul style="margin:0 0 0 20px;padding:0;">
                    <?php foreach ($booking_errors as $e): ?>
                        <li style="margin-bottom:4px;"><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- CONTENT -->
        <div class="dashboard-grid">

            <!-- FORM BOOKING -->
            <div class="card">
                <div style="margin-bottom:25px;">
                    <h2 style="font-size:22px;margin-bottom:8px;">Formulir Booking</h2>
                    <p style="color:#64748b;font-size:14px;">Isi form di bawah untuk melakukan reservasi ruangan.</p>
                </div>

                <form action="process_booking.php" method="POST">
                    <?php if ($room): ?>
                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                    <!-- RUANGAN (readonly jika sudah dipilih) -->
                    <div class="form-group">
                        <label>Ruangan Dipilih</label>
                        <input type="text" class="form-control"
                            value="<?= htmlspecialchars($room['nama_ruangan']) ?>"
                            readonly style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                    </div>
                    <?php else: ?>
                    <!-- DROPDOWN pilih ruangan jika akses langsung dari sidebar -->
                    <div class="form-group">
                        <label>Pilih Ruangan</label>
                        <select name="room_id" class="form-control" required
                            onchange="if(this.value) window.location.href='book_room.php?room_id='+this.value">
                            <option value="">-- Pilih Ruangan --</option>
                            <?php while($r = mysqli_fetch_assoc($all_rooms_q)): ?>
                                <option value="<?= $r['id'] ?>" <?= ($booking_old['room_id'] ?? 0) == $r['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r['nama_ruangan']) ?> (Kapasitas: <?= $r['kapasitas'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <small style="color:#94a3b8;margin-top:5px;display:block;">
                            <i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>
                            Pilih ruangan untuk melihat detailnya dan melanjutkan booking.
                        </small>
                    </div>
                    <?php endif; ?>

                    <!-- TANGGAL -->
                    <div class="form-group">
                        <label>Tanggal Booking</label>
                        <input type="date" name="tanggal" class="form-control" required
                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                            value="<?= htmlspecialchars($booking_old['tanggal'] ?? '') ?>">
                    </div>

                    <!-- JAM MULAI & SELESAI -->
                    <div class="dashboard-grid">
                        <div class="form-group">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam" class="form-control" required
                                value="<?= htmlspecialchars($booking_old['jam'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required
                                value="<?= htmlspecialchars($booking_old['jam_selesai'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- TUJUAN -->
                    <div class="form-group">
                        <label>Tujuan / Keperluan</label>
                        <textarea name="tujuan" class="form-control" rows="5"
                            placeholder="Jelaskan tujuan penggunaan ruangan..."
                            style="resize:none;" required><?= htmlspecialchars($booking_old['tujuan'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;margin-top:10px;">
                        <i class="fa-solid fa-calendar-check" style="margin-right:6px;"></i>
                        Kirim Booking
                    </button>
                </form>
            </div>

            <!-- KANAN: INFO + RULES -->
            <div style="display:flex;flex-direction:column;gap:25px;">

                <!-- ROOM INFO -->
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                        <h3 style="font-size:20px;">Informasi Ruangan</h3>
                        <i class="fa-solid fa-circle-info" style="color:#10b981;font-size:20px;"></i>
                    </div>
                    <?php if (!$room): ?>
                    <div style="text-align:center;padding:20px;color:#94a3b8;">
                        <i class="fa-solid fa-door-open" style="font-size:36px;margin-bottom:10px;display:block;"></i>
                        Pilih ruangan untuk melihat detail informasinya.
                    </div>
                    <?php else: ?>

                    <div style="display:flex;flex-direction:column;gap:16px;">

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#64748b;">Nama Ruangan</span>
                            <strong><?= htmlspecialchars($room['nama_ruangan']) ?></strong>
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#64748b;">Kapasitas</span>
                            <strong><?= $room['kapasitas'] ?> Orang</strong>
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#64748b;">Lokasi</span>
                            <strong><?= htmlspecialchars($room['lokasi'] ?? '-') ?></strong>
                        </div>

                        <?php if (!empty($room['deskripsi'])): ?>
                        <div style="display:flex;justify-content:space-between;gap:10px;">
                            <span style="color:#64748b;flex-shrink:0;">Deskripsi</span>
                            <strong style="text-align:right;"><?= htmlspecialchars($room['deskripsi']) ?></strong>
                        </div>
                        <?php endif; ?>

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#64748b;">Status</span>
                            <?php if ($room['status'] == 'Tersedia'): ?>
                                <span class="badge badge-success">Tersedia</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Sedang Digunakan</span>
                            <?php endif; ?>
                        </div>

                    </div>
                    <?php endif; ?>
                </div>

                <!-- BOOKING RULES -->
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                        <h3 style="font-size:20px;">Peraturan Booking</h3>
                        <i class="fa-solid fa-book" style="color:#10b981;font-size:20px;"></i>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <?php
                        $rules = [
                            'Booking harus dilakukan minimal 1 hari sebelum penggunaan.',
                            'Durasi booking maksimal 4 jam.',
                            'Jaga kebersihan ruangan setelah digunakan.',
                            'Booking yang tidak hadir 2x akan diblokir.',
                            'Batalkan booking jika tidak jadi digunakan.',
                        ];
                        foreach ($rules as $rule): ?>
                        <div style="display:flex;gap:12px;align-items:flex-start;">
                            <i class="fa-solid fa-check" style="color:#10b981;margin-top:3px;flex-shrink:0;"></i>
                            <p style="color:#64748b;margin:0;font-size:14px;line-height:1.6;"><?= $rule ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
