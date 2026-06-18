<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$admin_id = (int)$_SESSION['id'];
$success_msg = '';
$error_msg   = '';

// =========================================
// AMBIL SETTINGS DARI DB
// =========================================
$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));

// Jika belum ada row settings, insert default
if(!$settings){
    mysqli_query($conn,
        "INSERT INTO settings (system_name, campus_name, description, max_booking_duration, max_participants, opening_time, closing_time)
         VALUES ('Smart Room Booking Room Booking','Halu Oleo University','Smart Room Booking Room Booking Management System',4,50,'08:00:00','18:00:00')"
    );
    $settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));
}

// AMBIL DATA ADMIN
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$admin_id"));

// =========================================
// HANDLE SAVE GENERAL + BOOKING SETTINGS
// =========================================
if(isset($_POST['save_settings'])){
    $system_name   = mysqli_real_escape_string($conn, trim($_POST['system_name']));
    $campus_name   = mysqli_real_escape_string($conn, trim($_POST['campus_name']));
    $description   = mysqli_real_escape_string($conn, trim($_POST['description']));
    $max_duration  = (int)$_POST['max_booking_duration'];
    $max_part      = (int)$_POST['max_participants'];
    $opening_time  = mysqli_real_escape_string($conn, $_POST['opening_time']);
    $closing_time  = mysqli_real_escape_string($conn, $_POST['closing_time']);
    $notif_new     = isset($_POST['email_notification_new_booking']) ? 1 : 0;
    $notif_approve = isset($_POST['email_notification_approval']) ? 1 : 0;
    $daily_report  = isset($_POST['daily_activity_report']) ? 1 : 0;

    mysqli_query($conn,
        "UPDATE settings SET
            system_name='$system_name',
            campus_name='$campus_name',
            description='$description',
            max_booking_duration=$max_duration,
            max_participants=$max_part,
            opening_time='$opening_time',
            closing_time='$closing_time',
            email_notification_new_booking=$notif_new,
            email_notification_approval=$notif_approve,
            daily_activity_report=$daily_report
         WHERE id={$settings['id']}"
    );

    $success_msg = 'Settings berhasil disimpan.';
    $settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings LIMIT 1"));
}

// =========================================
// HANDLE UPDATE ADMIN ACCOUNT
// =========================================
if(isset($_POST['save_account'])){
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $new_pass = trim($_POST['new_password']);
    $confirm  = trim($_POST['confirm_password']);

    // Cek email duplikat
    $cek = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM users WHERE email='$email' AND id != $admin_id"
    ));

    if($cek){
        $error_msg = 'Email sudah digunakan akun lain.';
    } else {
        // Update email
        mysqli_query($conn, "UPDATE users SET email='$email' WHERE id=$admin_id");

        // Update password jika diisi
        if(!empty($new_pass)){
            if(strlen($new_pass) < 6){
                $error_msg = 'Password baru minimal 6 karakter.';
            } elseif($new_pass !== $confirm){
                $error_msg = 'Konfirmasi password tidak cocok.';
            } else {
                $pass_esc = mysqli_real_escape_string($conn, $new_pass);
                mysqli_query($conn, "UPDATE users SET password='$pass_esc' WHERE id=$admin_id");
                $success_msg = 'Akun berhasil diperbarui.';
            }
        } else {
            $success_msg = 'Email berhasil diperbarui.';
        }

        // Refresh admin data
        $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$admin_id"));
    }
}

// Cek koneksi DB
$db_status = $conn ? true : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin:0; padding:0; width:100%; min-height:100vh; }
        .main-container { display:flex; min-height:100vh; width:100%; }
        .sidebar { position:fixed; left:0; top:0; bottom:0; width:250px; z-index:100; }
        .main-content { margin-left:250px; width:calc(100% - 250px); min-height:100vh; padding:28px; box-sizing:border-box; }
        toggle-row { display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid #f1f5f9; }
        .toggle-row:last-child { border-bottom:none; }
        .toggle-row label { font-size:14px; color:#1e293b; cursor:pointer; display:flex; align-items:center; gap:10px; }
        /* Toggle switch */
        .switch { position:relative; display:inline-block; width:44px; height:24px; }
        .switch input { opacity:0; width:0; height:0; }
        .slider { position:absolute; cursor:pointer; inset:0; background:#cbd5e1; border-radius:24px; transition:.3s; }
        .slider:before { position:absolute; content:""; height:18px; width:18px; left:3px; bottom:3px; background:white; border-radius:50%; transition:.3s; }
        input:checked + .slider { background:#0f9d74; }
        input:checked + .slider:before { transform:translateX(20px); }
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
                <h1>System Settings</h1>
                <p>Configure Smart Room Booking.</p>
            </div>
            <div class="profile-box">
                <i class="fa-regular fa-bell" style="font-size:20px;color:#64748b;"></i>
                <img src="https://i.pravatar.cc/100?img=47" alt="">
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

        <!-- =========================================
             FORM: GENERAL + BOOKING + NOTIFICATION
        ========================================== -->
        <form method="POST">

            <!-- GENERAL SETTINGS -->
            <div class="card" style="margin-bottom:25px;">
                <h2 style="margin-bottom:20px;">General Settings</h2>

                <div class="form-group">
                    <label>System Name</label>
                    <input type="text" name="system_name" class="form-control"
                        value="<?= htmlspecialchars($settings['system_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Campus Name</label>
                    <input type="text" name="campus_name" class="form-control"
                        value="<?= htmlspecialchars($settings['campus_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>System Description</label>
                    <textarea name="description" class="form-control" rows="3" style="resize:none;"><?= htmlspecialchars($settings['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- BOOKING SETTINGS -->
            <div class="card" style="margin-bottom:25px;">
                <h2 style="margin-bottom:20px;">Booking Settings</h2>

                <div class="dashboard-grid">
                    <div class="form-group">
                        <label>Maximum Booking Duration (Hours)</label>
                        <input type="number" name="max_booking_duration" class="form-control"
                            min="1" max="24"
                            value="<?= (int)$settings['max_booking_duration'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Maximum Participants</label>
                        <input type="number" name="max_participants" class="form-control"
                            min="1"
                            value="<?= (int)$settings['max_participants'] ?>">
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="form-group">
                        <label>Opening Time</label>
                        <input type="time" name="opening_time" class="form-control"
                            value="<?= substr($settings['opening_time'], 0, 5) ?>">
                    </div>
                    <div class="form-group">
                        <label>Closing Time</label>
                        <input type="time" name="closing_time" class="form-control"
                            value="<?= substr($settings['closing_time'], 0, 5) ?>">
                    </div>
                </div>
            </div>

            <!-- NOTIFICATION SETTINGS -->
            <div class="card" style="margin-bottom:25px;">
                <h2 style="margin-bottom:20px;">Notification Settings</h2>

                <div style="display:flex;flex-direction:column;gap:0;">

                    <div class="toggle-row" style="display:flex;justify-content:space-between;align-items:center;padding:14px 0;border-bottom:1px solid #f1f5f9;">
                        <div>
                            <p style="font-weight:600;font-size:14px;">Email Notification for New Booking</p>
                            <p style="font-size:13px;color:#64748b;margin-top:3px;">Kirim email saat ada booking baru masuk</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="email_notification_new_booking"
                                <?= $settings['email_notification_new_booking'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="toggle-row" style="display:flex;justify-content:space-between;align-items:center;padding:14px 0;border-bottom:1px solid #f1f5f9;">
                        <div>
                            <p style="font-weight:600;font-size:14px;">Email Notification for Booking Approval</p>
                            <p style="font-size:13px;color:#64748b;margin-top:3px;">Kirim email saat booking disetujui/ditolak</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="email_notification_approval"
                                <?= $settings['email_notification_approval'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="toggle-row" style="display:flex;justify-content:space-between;align-items:center;padding:14px 0;">
                        <div>
                            <p style="font-weight:600;font-size:14px;">Daily Activity Report</p>
                            <p style="font-size:13px;color:#64748b;margin-top:3px;">Kirim laporan harian aktivitas booking</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="daily_activity_report"
                                <?= $settings['daily_activity_report'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                    </div>

                </div>
            </div>

            <!-- SAVE SETTINGS BUTTON -->
            <div style="display:flex;justify-content:flex-end;margin-bottom:25px;">
                <button type="submit" name="save_settings" class="btn btn-primary" style="padding:14px 30px;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right:8px;"></i>Save Settings
                </button>
            </div>

        </form>

        <!-- =========================================
             FORM: ADMIN ACCOUNT (form terpisah)
        ========================================== -->
        <form method="POST">
            <div class="card" style="margin-bottom:25px;">
                <h2 style="margin-bottom:20px;">Admin Account</h2>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($admin['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label>New Password <span style="color:#94a3b8;font-weight:400;">(kosongkan jika tidak ingin ubah)</span></label>
                    <input type="password" name="new_password" class="form-control"
                        placeholder="Enter new password" minlength="6">
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control"
                        placeholder="Confirm password">
                </div>

                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" name="save_account" class="btn btn-primary" style="padding:14px 30px;">
                        <i class="fa-solid fa-user-shield" style="margin-right:8px;"></i>Update Account
                    </button>
                </div>
            </div>
        </form>

        <!-- SYSTEM INFO -->
        <div class="card" style="margin-bottom:25px;">
            <h2 style="margin-bottom:20px;">System Information</h2>
            <div style="display:flex;flex-direction:column;gap:15px;">

                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#64748b;">Application Version</span>
                    <strong>v1.0.0</strong>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #f1f5f9;padding-top:15px;">
                    <span style="color:#64748b;">Database Status</span>
                    <?php if($db_status): ?>
                        <span class="badge badge-success"><i class="fa-solid fa-circle" style="font-size:8px;margin-right:5px;"></i>Connected</span>
                    <?php else: ?>
                        <span class="badge badge-danger"><i class="fa-solid fa-circle" style="font-size:8px;margin-right:5px;"></i>Disconnected</span>
                    <?php endif; ?>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #f1f5f9;padding-top:15px;">
                    <span style="color:#64748b;">Server Status</span>
                    <span class="badge badge-success"><i class="fa-solid fa-circle" style="font-size:8px;margin-right:5px;"></i>Online</span>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #f1f5f9;padding-top:15px;">
                    <span style="color:#64748b;">Last Updated</span>
                    <strong><?= $settings['updated_at'] ? date('d M Y, H:i', strtotime($settings['updated_at'])) : '-' ?></strong>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>