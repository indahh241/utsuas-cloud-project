<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Ambil data user
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id' AND role = 'user'");
$user   = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

// Avatar otomatis konsisten per user
$avatar_index = ($user_id % 70) + 1;
$foto_src = !empty($user['foto'])
    ? '../uploads/' . htmlspecialchars($user['foto'])
    : 'https://i.pravatar.cc/150?img=' . $avatar_index;

// =========================================
// HANDLE FORM PESAN
// =========================================
$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (empty($subject) || empty($message)) {
        $error_msg = 'Subject dan pesan tidak boleh kosong.';
    } else {
        // Simpan ke tabel support_messages jika ada, atau kirim via email
        // Contoh: simpan ke DB (sesuaikan dengan struktur tabel Anda)
        // mysqli_query($conn, "INSERT INTO support_messages (user_id, subject, message, created_at)
        //     VALUES ('$user_id', '$subject', '$message', NOW())");
        $success_msg = 'Pesan berhasil dikirim! Tim support akan menghubungi Anda segera.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support | Smart Room Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin: 0; padding: 0; width: 100%; min-height: 100vh; }
        .main-container { display: flex; min-height: 100vh; width: 100%; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 250px; z-index: 100; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); min-height: 100vh; padding: 28px; box-sizing: border-box; }

        /* FAQ accordion */
        .faq-item { border-radius: 14px; background: #f8fafc; overflow: hidden; margin-bottom: 0; }
        .faq-toggle { width: 100%; background: none; border: none; padding: 18px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; text-align: left; gap: 12px; }
        .faq-toggle h4 { font-size: 15px; margin: 0; color: #1e293b; }
        .faq-toggle i { color: #94a3b8; font-size: 14px; transition: transform 0.3s; flex-shrink: 0; }
        .faq-toggle.open i { transform: rotate(180deg); color: #6366f1; }
        .faq-toggle.open h4 { color: #6366f1; }
        .faq-body { display: none; padding: 0 20px 18px; color: #64748b; line-height: 1.7; font-size: 14px; }
        .faq-body.open { display: block; }

        /* Contact item */
        .contact-item { display: flex; align-items: center; gap: 15px; padding: 16px; background: #f8fafc; border-radius: 14px; }
        .contact-item:hover { background: #f1f5f9; }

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
                <h1>Help & Support</h1>
                <p>Butuh bantuan? Temukan jawaban atau hubungi tim kami.</p>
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

        <!-- SUPPORT CARDS -->
        <div class="dashboard-grid">

            <!-- CONTACT SUPPORT -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
                    <h2 style="font-size:22px;">Contact Support</h2>
                    <div class="stat-icon"><i class="fa-solid fa-headset"></i></div>
                </div>

                <p style="color:#64748b;margin-bottom:22px;line-height:1.7;font-size:14px;">
                    Jika Anda mengalami kendala teknis atau membutuhkan bantuan dalam menggunakan sistem
                    Smart Room Booking, tim support kami siap membantu.
                </p>

                <div style="display:flex;flex-direction:column;gap:12px;">

                    <!-- EMAIL -->
                    <div class="contact-item">
                        <div class="stat-icon" style="width:48px;height:48px;font-size:17px;flex-shrink:0;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p style="color:#94a3b8;font-size:12px;margin-bottom:3px;">Email Support</p>
                            <strong style="font-size:14px;">support@smartcampus.com</strong>
                        </div>
                    </div>

                    <!-- PHONE -->
                    <div class="contact-item">
                        <div class="stat-icon" style="width:48px;height:48px;font-size:17px;flex-shrink:0;background:#eef4ff;color:#2563eb;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p style="color:#94a3b8;font-size:12px;margin-bottom:3px;">Nomor Telepon</p>
                            <strong style="font-size:14px;">+62 812 3456 7890</strong>
                        </div>
                    </div>

                    <!-- LOCATION -->
                    <div class="contact-item">
                        <div class="stat-icon" style="width:48px;height:48px;font-size:17px;flex-shrink:0;background:#fff7ed;color:#ea580c;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p style="color:#94a3b8;font-size:12px;margin-bottom:3px;">Lokasi Kantor</p>
                            <strong style="font-size:14px;">Smart Room Booking Center</strong>
                        </div>
                    </div>

                    <!-- JAM OPERASIONAL -->
                    <div class="contact-item">
                        <div class="stat-icon" style="width:48px;height:48px;font-size:17px;flex-shrink:0;background:#f0fdf4;color:#16a34a;">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p style="color:#94a3b8;font-size:12px;margin-bottom:3px;">Jam Operasional</p>
                            <strong style="font-size:14px;">Senin – Jumat, 08.00 – 16.00</strong>
                        </div>
                    </div>

                </div>
            </div>

            <!-- FAQ -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
                    <h2 style="font-size:22px;">Frequently Asked Questions</h2>
                    <div class="stat-icon" style="background:#eef4ff;color:#2563eb;">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;">

                    <div class="faq-item">
                        <button class="faq-toggle" onclick="toggleFaq(this)">
                            <h4>Bagaimana cara booking ruangan?</h4>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-body">
                            Buka halaman <strong>Book Room</strong>, pilih ruangan yang diinginkan,
                            tentukan jadwal dan keperluan, lalu kirim formulir pemesanan.
                            Booking Anda akan menunggu persetujuan admin.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-toggle" onclick="toggleFaq(this)">
                            <h4>Bagaimana cara membatalkan booking?</h4>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-body">
                            Anda dapat membatalkan booking melalui halaman <strong>Booking History</strong>
                            sebelum waktu booking dimulai. Pembatalan hanya bisa dilakukan
                            selama status masih <em>Pending</em>.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-toggle" onclick="toggleFaq(this)">
                            <h4>Kenapa status booking saya masih Pending?</h4>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-body">
                            Setiap booking memerlukan persetujuan dari admin kampus sebelum
                            resmi dikonfirmasi. Harap tunggu notifikasi dari tim kami.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-toggle" onclick="toggleFaq(this)">
                            <h4>Berapa lama proses approval booking?</h4>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-body">
                            Proses approval biasanya memakan waktu <strong>1×24 jam</strong> pada hari kerja.
                            Jika lebih dari itu, silakan hubungi tim support kami.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-toggle" onclick="toggleFaq(this)">
                            <h4>Apakah satu akun bisa booking beberapa ruangan?</h4>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-body">
                            Ya, Anda dapat mengajukan beberapa booking selama jadwal tidak bertabrakan
                            dan ruangan yang diminta tersedia pada waktu tersebut.
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- SEND MESSAGE -->
        <div class="card" style="margin-top:25px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;flex-wrap:wrap;gap:12px;">
                <div>
                    <h2 style="font-size:22px;margin-bottom:6px;">Kirim Pesan ke Support</h2>
                    <p style="color:#64748b;font-size:14px;">Hubungi tim support langsung dari sini.</p>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;color:#10b981;">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
            </div>

            <form method="POST">
                <div class="dashboard-grid">

                    <!-- NAMA (auto-filled) -->
                    <div class="form-group">
                        <label>Nama Anda</label>
                        <input type="text" class="form-control"
                            value="<?= htmlspecialchars($user['nama']) ?>"
                            readonly
                            style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                    </div>

                    <!-- EMAIL (auto-filled) -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control"
                            value="<?= htmlspecialchars($user['email']) ?>"
                            readonly
                            style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                    </div>

                </div>

                <!-- SUBJECT -->
                <div class="form-group">
                    <label>Subjek</label>
                    <input type="text" name="subject" class="form-control"
                        placeholder="Tulis subjek pesan Anda"
                        value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
                </div>

                <!-- MESSAGE -->
                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="message" class="form-control" rows="6"
                        placeholder="Tuliskan kendala atau pertanyaan Anda secara detail..."
                        style="resize:none;"><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                </div>

                <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:10px;">
                    <button type="submit" name="send_message" class="btn btn-primary" style="width:200px;">
                        <i class="fa-solid fa-paper-plane" style="margin-right:6px;"></i> Kirim Pesan
                    </button>
                    <p style="color:#94a3b8;font-size:13px;margin:0;">
                        <i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>
                        Kami biasanya membalas dalam 1×24 jam.
                    </p>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
function toggleFaq(btn) {
    const body = btn.nextElementSibling;
    const isOpen = btn.classList.contains('open');

    // Tutup semua FAQ lain
    document.querySelectorAll('.faq-toggle').forEach(b => {
        b.classList.remove('open');
        b.nextElementSibling.classList.remove('open');
    });

    // Buka yang diklik (jika sebelumnya tertutup)
    if (!isOpen) {
        btn.classList.add('open');
        body.classList.add('open');
    }
}
</script>

</body>
</html>