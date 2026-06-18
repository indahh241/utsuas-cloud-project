<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Ambil data user untuk topbar
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user   = mysqli_fetch_assoc($result);

// Avatar otomatis
$avatar_index = ($user_id % 70) + 1;
$foto_src = !empty($user['foto'])
    ? '../uploads/' . htmlspecialchars($user['foto'])
    : 'https://i.pravatar.cc/150?img=' . $avatar_index;

// Cek apakah ada room_id
$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
$room    = null;

if ($room_id) {
    $room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id = '$room_id'"));
    if (!$room) $room_id = 0; // reset kalau tidak ketemu
}

// Ambil semua ruangan (untuk tampilan pilih ruangan)
$rooms_query = mysqli_query($conn, "SELECT * FROM rooms ORDER BY nama_ruangan ASC");

// Error dari process_booking
$booking_errors = $_SESSION['booking_errors'] ?? [];
$booking_old    = $_SESSION['booking_old']    ?? [];
unset($_SESSION['booking_errors'], $_SESSION['booking_old']);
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

        /* Room select cards */
        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; margin-top: 10px; }
        .room-select-card { border: 2px solid #e2e8f0; border-radius: 16px; padding: 20px; cursor: pointer; transition: all 0.2s; }
        .room-select-card:hover { border-color: #6366f1; box-shadow: 0 4px 20px rgba(99,102,241,0.1); transform: translateY(-2px); }
        .room-select-card.unavailable { opacity: 0.55; cursor: not-allowed; }
        .room-select-card.unavailable:hover { border-color: #e2e8f0; transform: none; box-shadow: none; }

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
                <p><?= $room ? 'Isi form untuk melanjutkan reservasi.' : 'Pilih ruangan yang ingin Anda booking.' ?></p>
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

        <?php if (!$room): ?>
        <!-- =============================================
             STEP 1: PILIH RUANGAN (dropdown)
        ============================================== -->

        <!-- Breadcrumb -->
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:14px;color:#94a3b8;">
            <span style="background:#6366f1;color:#fff;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">1</span>
            <span style="color:#6366f1;font-weight:600;">Pilih Ruangan</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>2</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>Isi Form</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>3</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>Selesai</span>
        </div>

        <div class="dashboard-grid" style="align-items:start;">

            <!-- FORM PILIH -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <h2 style="font-size:22px;">Pilih Ruangan</h2>
                    <div class="stat-icon" style="background:#eef4ff;color:#2563eb;">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                </div>
                <p style="color:#64748b;font-size:14px;margin-bottom:24px;">
                    Pilih ruangan dari daftar di bawah, lalu klik <strong>Lanjutkan</strong> untuk mengisi form booking.
                </p>

                <div class="form-group">
                    <label>Ruangan yang Tersedia</label>
                    <select id="room_select" class="form-control" style="cursor:pointer;">
                        <option value="">-- Pilih Ruangan --</option>
                        <?php
                        $rooms_list = [];
                        while ($r = mysqli_fetch_assoc($rooms_query)) $rooms_list[] = $r;
                        foreach ($rooms_list as $r):
                            $tersedia = $r['status'] == 'Tersedia';
                        ?>
                        <option value="<?= $r['id'] ?>"
                            data-kapasitas="<?= $r['kapasitas'] ?>"
                            data-lokasi="<?= htmlspecialchars($r['lokasi'] ?? '-') ?>"
                            data-deskripsi="<?= htmlspecialchars($r['deskripsi'] ?? '-') ?>"
                            data-status="<?= $r['status'] ?>"
                            <?= !$tersedia ? 'disabled' : '' ?>>
                            <?= htmlspecialchars($r['nama_ruangan']) ?>
                            <?= !$tersedia ? '(Tidak Tersedia)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- PREVIEW RUANGAN -->
                <div id="room_preview" style="display:none;background:#f8fafc;border-radius:14px;padding:18px;margin-bottom:20px;">
                    <h4 style="font-size:15px;margin-bottom:14px;color:#1e293b;">
                        <i class="fa-solid fa-circle-info" style="color:#6366f1;margin-right:6px;"></i>
                        Detail Ruangan
                    </h4>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <div style="display:flex;justify-content:space-between;font-size:14px;">
                            <span style="color:#64748b;">Kapasitas</span>
                            <strong id="prev_kapasitas">-</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;">
                            <span style="color:#64748b;">Lokasi</span>
                            <strong id="prev_lokasi">-</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;gap:10px;">
                            <span style="color:#64748b;flex-shrink:0;">Deskripsi</span>
                            <strong id="prev_deskripsi" style="text-align:right;">-</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;">
                            <span style="color:#64748b;">Status</span>
                            <span id="prev_status"></span>
                        </div>
                    </div>
                </div>

                <button id="btn_lanjut" onclick="lanjutkanBooking()"
                    class="btn btn-primary" style="width:100%;" disabled>
                    <i class="fa-solid fa-arrow-right" style="margin-right:6px;"></i>
                    Lanjutkan Booking
                </button>
            </div>

            <!-- RULES -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <h3 style="font-size:20px;">Peraturan Booking</h3>
                    <div class="stat-icon" style="background:#ecfdf5;color:#10b981;">
                        <i class="fa-solid fa-book"></i>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <?php foreach ([
                        ['icon'=>'fa-calendar-day',    'text'=>'Booking minimal 1 hari sebelum penggunaan.'],
                        ['icon'=>'fa-clock',           'text'=>'Durasi booking maksimal 4 jam.'],
                        ['icon'=>'fa-broom',           'text'=>'Jaga kebersihan ruangan setelah digunakan.'],
                        ['icon'=>'fa-calendar-xmark',  'text'=>'Batalkan booking jika tidak jadi digunakan.'],
                        ['icon'=>'fa-shield-halved',   'text'=>'Booking yang tidak hadir 2x berturut-turut akan ditinjau.'],
                    ] as $rule): ?>
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <div style="background:#ecfdf5;color:#10b981;width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid <?= $rule['icon'] ?>" style="font-size:13px;"></i>
                        </div>
                        <p style="color:#64748b;margin:0;font-size:14px;line-height:1.6;padding-top:6px;"><?= $rule['text'] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top:24px;padding:14px;background:#fefce8;border-radius:12px;border:1px solid #fde68a;">
                    <p style="color:#92400e;font-size:13px;margin:0;line-height:1.6;">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>
                        Booking yang sudah disetujui admin tidak dapat dibatalkan kurang dari 2 jam sebelum waktu penggunaan.
                    </p>
                </div>
            </div>

        </div>

        <script>
        const select = document.getElementById('room_select');
        const preview = document.getElementById('room_preview');
        const btnLanjut = document.getElementById('btn_lanjut');

        select.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            if (!this.value) {
                preview.style.display = 'none';
                btnLanjut.disabled = true;
                return;
            }
            document.getElementById('prev_kapasitas').textContent = opt.dataset.kapasitas + ' orang';
            document.getElementById('prev_lokasi').textContent    = opt.dataset.lokasi;
            document.getElementById('prev_deskripsi').textContent = opt.dataset.deskripsi;

            const statusEl = document.getElementById('prev_status');
            if (opt.dataset.status === 'Tersedia') {
                statusEl.innerHTML = '<span class="badge badge-success">Tersedia</span>';
            } else {
                statusEl.innerHTML = '<span class="badge badge-warning">Tidak Tersedia</span>';
            }

            preview.style.display = 'block';
            btnLanjut.disabled = false;
        });

        function lanjutkanBooking() {
            const id = select.value;
            if (id) window.location.href = 'booking.php?room_id=' + id;
        }
        </script>

        <?php else: ?>
        <!-- =============================================
             STEP 2: FORM BOOKING
        ============================================== -->

        <!-- Breadcrumb -->
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:14px;color:#94a3b8;">
            <span style="background:#e2e8f0;color:#64748b;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">1</span>
            <span>Pilih Ruangan</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span style="background:#6366f1;color:#fff;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">2</span>
            <span style="color:#6366f1;font-weight:600;">Isi Form</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>3</span>
            <i class="fa-solid fa-chevron-right" style="font-size:11px;"></i>
            <span>Selesai</span>
        </div>

        <!-- Tombol kembali -->
        <a href="booking.php" style="display:inline-flex;align-items:center;gap:8px;color:#6366f1;font-size:14px;font-weight:500;margin-bottom:20px;text-decoration:none;">
            <i class="fa-solid fa-arrow-left"></i> Ganti Ruangan
        </a>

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

        <div class="dashboard-grid">

            <!-- FORM -->
            <div class="card">
                <div style="margin-bottom:25px;">
                    <h2 style="font-size:22px;margin-bottom:8px;">Formulir Booking</h2>
                    <p style="color:#64748b;font-size:14px;">Lengkapi form di bawah untuk mengirim permintaan booking.</p>
                </div>

                <form action="process_booking.php" method="POST">
                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">

                    <!-- RUANGAN -->
                    <div class="form-group">
                        <label>Ruangan Dipilih</label>
                        <input type="text" class="form-control"
                            value="<?= htmlspecialchars($room['nama_ruangan']) ?>"
                            readonly style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                    </div>

                    <!-- TANGGAL -->
                    <div class="form-group">
                        <label>Tanggal Booking</label>
                        <input type="date" name="tanggal" class="form-control" required
                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                            value="<?= htmlspecialchars($booking_old['tanggal'] ?? '') ?>">
                    </div>

                    <!-- JAM -->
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

            <!-- KANAN -->
            <div style="display:flex;flex-direction:column;gap:25px;">

                <!-- ROOM INFO -->
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                        <h3 style="font-size:20px;">Informasi Ruangan</h3>
                        <i class="fa-solid fa-circle-info" style="color:#10b981;font-size:20px;"></i>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;">Kapasitas</span>
                            <strong><?= $room['kapasitas'] ?> Orang</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;">Lokasi</span>
                            <strong><?= htmlspecialchars($room['lokasi'] ?? '-') ?></strong>
                        </div>
                        <?php if (!empty($room['deskripsi'])): ?>
                        <div style="display:flex;justify-content:space-between;gap:10px;">
                            <span style="color:#64748b;">Deskripsi</span>
                            <strong style="text-align:right;"><?= htmlspecialchars($room['deskripsi']) ?></strong>
                        </div>
                        <?php endif; ?>
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;">Status</span>
                            <?php if ($room['status'] == 'Tersedia'): ?>
                                <span class="badge badge-success">Tersedia</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Tidak Tersedia</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- RULES -->
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                        <h3 style="font-size:20px;">Peraturan Booking</h3>
                        <i class="fa-solid fa-book" style="color:#10b981;font-size:20px;"></i>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <?php foreach ([
                            'Booking minimal 1 hari sebelum penggunaan.',
                            'Durasi booking maksimal 4 jam.',
                            'Jaga kebersihan ruangan setelah digunakan.',
                            'Batalkan booking jika tidak jadi digunakan.',
                        ] as $rule): ?>
                        <div style="display:flex;gap:12px;align-items:flex-start;">
                            <i class="fa-solid fa-check" style="color:#10b981;margin-top:3px;flex-shrink:0;"></i>
                            <p style="color:#64748b;margin:0;font-size:14px;line-height:1.6;"><?= $rule ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>