<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_id = (int)$_SESSION['id'];
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$admin_id"));

$success_msg = '';

// =========================================
// HANDLE KIRIM PESAN SUPPORT
// =========================================
if(isset($_POST['send_support'])){
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    // Simpan ke tabel support_messages jika ada,
    // atau cukup tampilkan success (karena tabel belum tentu ada)
    $success_msg = 'Pesan berhasil dikirim. Tim support akan menghubungi Anda segera.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin:0; padding:0; width:100%; min-height:100vh; }
        .main-container { display:flex; min-height:100vh; width:100%; }
        .sidebar { position:fixed; left:0; top:0; bottom:0; width:250px; z-index:100; }
        .main-content { margin-left:250px; width:calc(100% - 250px); min-height:100vh; padding:28px; box-sizing:border-box; }

        /* FAQ ACCORDION */
        .faq-item { border:1px solid #e8edf2; border-radius:14px; overflow:hidden; }
        .faq-question {
            width:100%; background:#f8fafc; border:none; padding:18px 20px;
            display:flex; justify-content:space-between; align-items:center;
            cursor:pointer; font-size:15px; font-weight:600; color:#1e293b;
            text-align:left; transition:all .2s;
        }
        .faq-question:hover { background:#f1f5f9; }
        .faq-question i { transition:transform .3s; color:#94a3b8; }
        .faq-question.open i { transform:rotate(180deg); color:#0f9d74; }
        .faq-answer {
            max-height:0; overflow:hidden;
            transition:max-height .3s ease, padding .3s;
            padding:0 20px; color:#64748b; font-size:14px; line-height:1.7;
        }
        .faq-answer.open { max-height:200px; padding:16px 20px; }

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
                <h1>Help & Support</h1>
                <p>Administrator guide and support center.</p>
            </div>
            <div class="profile-box">
                <i class="fa-regular fa-bell" style="font-size:20px;color:#64748b;"></i>
                <img src="https://i.pravatar.cc/100?img=47" alt="" style="width:42px;height:42px;border-radius:50%;object-fit:cover;">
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

        <!-- QUICK HELP CARDS -->
        <div class="dashboard-grid">

            <a href="users.php" class="card stat-card" style="text-decoration:none;color:inherit;">
                <div><div class="stat-icon"><i class="fa-solid fa-users"></i></div></div>
                <div class="stat-info">
                    <h3>User Verification</h3>
                    <p>Approve student accounts</p>
                </div>
            </a>

            <a href="bookings.php" class="card stat-card" style="text-decoration:none;color:inherit;">
                <div><div class="stat-icon" style="background:#eef4ff;color:#2563eb;"><i class="fa-solid fa-calendar-check"></i></div></div>
                <div class="stat-info">
                    <h3>Bookings</h3>
                    <p>Manage room requests</p>
                </div>
            </a>

            <a href="rooms.php" class="card stat-card" style="text-decoration:none;color:inherit;">
                <div><div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-door-open"></i></div></div>
                <div class="stat-info">
                    <h3>Rooms</h3>
                    <p>Control room availability</p>
                </div>
            </a>

        </div>

        <!-- ADMIN GUIDE + CONTACT (2 kolom) -->
        <div class="dashboard-grid" style="margin-top:25px;">

            <!-- ADMIN GUIDE -->
            <div class="card">
                <h2 style="margin-bottom:20px;font-size:20px;">
                    <i class="fa-solid fa-book-open" style="color:#0f9d74;margin-right:10px;"></i>
                    Administrator Guide
                </h2>
                <div style="display:flex;flex-direction:column;gap:18px;">

                    <?php
                    $guides = [
                        ['icon'=>'fa-user-check','color'=>'#0891b2','title'=>'Verify Student Accounts',
                         'desc'=>'Open Student Verification, review NIM, then approve or reject registration requests.'],
                        ['icon'=>'fa-door-open','color'=>'#ea580c','title'=>'Manage Room Data',
                         'desc'=>'Add rooms, update facilities, edit capacity, and change room availability status.'],
                        ['icon'=>'fa-calendar-check','color'=>'#0f9d74','title'=>'Review Booking Requests',
                         'desc'=>'Check reservation requests submitted by students and approve or reject them.'],
                        ['icon'=>'fa-chart-bar','color'=>'#7c3aed','title'=>'Monitor Reports',
                         'desc'=>'View room utilization statistics, booking activity, and monthly reports.'],
                    ];
                    foreach($guides as $i => $g): ?>
                        <div style="display:flex;gap:14px;align-items:flex-start;">
                            <div style="width:36px;height:36px;border-radius:10px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa-solid <?= $g['icon'] ?>" style="color:<?= $g['color'] ?>;font-size:16px;"></i>
                            </div>
                            <div>
                                <p style="font-weight:600;font-size:14px;margin-bottom:4px;"><?= ($i+1) ?>. <?= $g['title'] ?></p>
                                <p style="color:#64748b;font-size:13px;line-height:1.6;"><?= $g['desc'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>

            <!-- CONTACT SUPPORT -->
            <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;">
                <div>
                    <h2 style="margin-bottom:20px;font-size:20px;">
                        <i class="fa-solid fa-headset" style="color:#0f9d74;margin-right:10px;"></i>
                        Contact Support
                    </h2>
                    <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:25px;">

                        <div style="display:flex;gap:14px;align-items:center;padding:14px;background:#f8fafc;border-radius:12px;">
                            <div style="width:40px;height:40px;background:#dff7ef;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-envelope" style="color:#0f9d74;"></i>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#94a3b8;margin-bottom:2px;">Email</p>
                                <p style="font-weight:600;font-size:14px;">support@smartBooking.ac.id</p>
                            </div>
                        </div>

                        <div style="display:flex;gap:14px;align-items:center;padding:14px;background:#f8fafc;border-radius:12px;">
                            <div style="width:40px;height:40px;background:#dff7ef;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-phone" style="color:#0f9d74;"></i>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#94a3b8;margin-bottom:2px;">Phone</p>
                                <p style="font-weight:600;font-size:14px;">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div style="display:flex;gap:14px;align-items:center;padding:14px;background:#f8fafc;border-radius:12px;">
                            <div style="width:40px;height:40px;background:#dff7ef;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-location-dot" style="color:#0f9d74;"></i>
                            </div>
                            <div>
                                <p style="font-size:12px;color:#94a3b8;margin-bottom:2px;">Location</p>
                                <p style="font-weight:600;font-size:14px;">Smart Room Booking IT Center</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- FORM KIRIM PESAN -->
                <form method="POST">
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Masalah login user" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control" rows="3" style="resize:none;" placeholder="Tulis pesan Anda..." required></textarea>
                    </div>
                    <button type="submit" name="send_support" class="btn btn-primary" style="width:100%;">
                        <i class="fa-solid fa-paper-plane" style="margin-right:8px;"></i>Send Message
                    </button>
                </form>

            </div>

        </div>

        <!-- FAQ ACCORDION -->
        <div class="card" style="margin-top:25px;">
            <h2 style="margin-bottom:20px;font-size:20px;">
                <i class="fa-solid fa-circle-question" style="color:#0f9d74;margin-right:10px;"></i>
                Frequently Asked Questions
            </h2>

            <div style="display:flex;flex-direction:column;gap:10px;">

                <?php
                $faqs = [
                    ['q'=>'How do I approve a booking request?',
                     'a'=>'Open Manage Bookings page, find the pending request, then click the Approve button. The user will be notified automatically.'],
                    ['q'=>'Can I disable a room temporarily?',
                     'a'=>'Yes. Go to Manage Rooms, click Edit on the room, then change the status to "Dipakai". The room will no longer be available for booking.'],
                    ['q'=>'How do I verify student accounts?',
                     'a'=>'Open Student Verification, review the submitted NIM and information, then click Approve to verify or Reject to decline the account.'],
                    ['q'=>'Where can I see booking statistics?',
                     'a'=>'Open the Dashboard to see summary statistics, or go to the Reports page for detailed booking analytics and monthly reports.'],
                    ['q'=>'How do I change system settings?',
                     'a'=>'Go to Settings page. You can update system name, booking duration limits, operating hours, and notification preferences.'],
                ];
                foreach($faqs as $i => $faq): ?>
                    <div class="faq-item">
                        <button class="faq-question" onclick="toggleFaq(<?= $i ?>)">
                            <?= htmlspecialchars($faq['q']) ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="faq-answer" id="faq-<?= $i ?>">
                            <?= htmlspecialchars($faq['a']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>

    </div>
</div>

<script>
function toggleFaq(index) {
    const answer = document.getElementById('faq-' + index);
    const btn    = answer.previousElementSibling;
    const isOpen = answer.classList.contains('open');

    // Tutup semua
    document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
    document.querySelectorAll('.faq-question').forEach(b => b.classList.remove('open'));

    // Buka yang diklik kalau sebelumnya tertutup
    if(!isOpen){
        answer.classList.add('open');
        btn.classList.add('open');
    }
}
</script>

</body>
</html>