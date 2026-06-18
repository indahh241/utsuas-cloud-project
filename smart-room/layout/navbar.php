<?php
// Ambil data user yang sedang login dari database
$current_user = null;
if(isset($_SESSION['id'])){
    $uid = (int)$_SESSION['id'];
    $current_user = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT nama, foto, role FROM users WHERE id = $uid"
    ));
}

$nama_display = $current_user['nama'] ?? 'Guest';
$role_display = $current_user['role'] == 'admin' ? 'Smart Room Booking Admin' : 'Student';
$foto_display = !empty($current_user['foto'])
    ? '../uploads/' . htmlspecialchars($current_user['foto'])
    : ($current_user['role'] == 'admin'
        ? 'https://i.pravatar.cc/100?img=47'
        : 'https://i.pravatar.cc/100?img=1');
?>

<div class="topbar">

    <div class="topbar-title">
        <h1>Smart Room Booking Dashboard</h1>
        <p>Manage room bookings easily and efficiently.</p>
    </div>

    <div class="profile-box">

        <!-- NOTIFICATION BELL -->
        <div style="
            width:42px; height:42px;
            border-radius:12px;
            background:#f8fafc;
            display:flex; align-items:center; justify-content:center;
            border:1px solid #e2e8f0;
            cursor:pointer;">
            <i class="fa-regular fa-bell" style="font-size:18px;color:#64748b;"></i>
        </div>

        <!-- PROFILE -->
        <div style="display:flex;align-items:center;gap:12px;">

            <img src="<?= $foto_display ?>" alt=""
                style="width:42px;height:42px;border-radius:50%;object-fit:cover;">

            <div>
                <strong><?= htmlspecialchars($nama_display) ?></strong>
                <p style="font-size:13px;color:#64748b;margin-top:3px;">
                    <?= $role_display ?>
                </p>
            </div>

        </div>

    </div>

</div>