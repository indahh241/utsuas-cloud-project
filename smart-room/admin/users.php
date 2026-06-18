<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$success_msg = '';
$error_msg   = '';

// =========================================
// HANDLE CRUD
// =========================================

// APPROVE
if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    mysqli_query($conn, "UPDATE users SET status='Verified' WHERE id=$id AND role='user'");
    header("Location: users.php?success=approved");
    exit;
}

// REJECT
if(isset($_GET['reject'])){
    $id = (int)$_GET['reject'];
    mysqli_query($conn, "UPDATE users SET status='Pending' WHERE id=$id AND role='user'");
    header("Location: users.php?success=rejected");
    exit;
}

// DELETE
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='user'");
    header("Location: users.php?success=deleted");
    exit;
}

// ADD USER
if(isset($_POST['add_user'])){
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nim      = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $fakultas = mysqli_real_escape_string($conn, trim($_POST['fakultas']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // Cek duplikat email
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='$email'"));
    if($cek){
        $error_msg = 'Email sudah terdaftar.';
    } else {
        mysqli_query($conn,
            "INSERT INTO users (nama, nim, fakultas, email, password, role, status, created_at)
             VALUES ('$nama','$nim','$fakultas','$email','$password','user','Pending',NOW())"
        );
        header("Location: users.php?success=added");
        exit;
    }
}

// EDIT USER
if(isset($_POST['edit_user'])){
    $id       = (int)$_POST['edit_id'];
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nim      = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $fakultas = mysqli_real_escape_string($conn, trim($_POST['fakultas']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));

    // Cek duplikat email selain diri sendiri
    $cek = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM users WHERE email='$email' AND id != $id"
    ));
    if($cek){
        $error_msg = 'Email sudah digunakan akun lain.';
    } else {
        mysqli_query($conn,
            "UPDATE users SET nama='$nama', nim='$nim', fakultas='$fakultas', email='$email'
             WHERE id=$id AND role='user'"
        );
        header("Location: users.php?success=updated");
        exit;
    }
}

// FLASH MESSAGE
if(isset($_GET['success'])){
    $msgs = [
        'approved' => 'Akun berhasil diverifikasi.',
        'rejected' => 'Akun berhasil di-reject.',
        'deleted'  => 'Akun berhasil dihapus.',
        'added'    => 'Akun berhasil ditambahkan.',
        'updated'  => 'Akun berhasil diperbarui.',
    ];
    $success_msg = $msgs[$_GET['success']] ?? '';
}

// =========================================
// SEARCH & FILTER
// =========================================
$search = mysqli_real_escape_string($conn, trim($_GET['search'] ?? ''));
$filter = mysqli_real_escape_string($conn, trim($_GET['filter'] ?? ''));

$where = "WHERE role='user'";
if($search) $where .= " AND (nama LIKE '%$search%' OR nim LIKE '%$search%' OR email LIKE '%$search%')";
if($filter && $filter !== 'All Status') $where .= " AND status='$filter'";

$users = mysqli_query($conn, "SELECT * FROM users $where ORDER BY created_at DESC");

// =========================================
// STATISTIK
// =========================================
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users WHERE role='user'"))['t'];
$total_verified = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users WHERE role='user' AND status='Verified'"))['t'];
$total_pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users WHERE role='user' AND status='Pending'"))['t'];

// Data untuk modal edit
$edit_user = null;
if(isset($_GET['edit'])){
    $eid = (int)$_GET['edit'];
    $edit_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$eid AND role='user'"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin:0; padding:0; width:100%; min-height:100vh; }
        .main-container { display:flex; min-height:100vh; width:100%; }
        .sidebar { position:fixed; left:0; top:0; bottom:0; width:250px; z-index:100; }
        .main-content { margin-left:250px; width:calc(100% - 250px); min-height:100vh; padding:28px; box-sizing:border-box; }

        /* MODAL */
        .modal-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.45); z-index:999;
            align-items:center; justify-content:center;
        }
        .modal-overlay.active { display:flex; }
        .modal-box {
            background:#fff; border-radius:20px;
            padding:32px; width:100%; max-width:480px;
            box-shadow:0 20px 60px rgba(0,0,0,0.15);
        }
        .modal-box h2 { font-size:20px; margin-bottom:20px; }
        .modal-close {
            float:right; background:none; border:none;
            font-size:20px; cursor:pointer; color:#64748b;
        }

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

    <?php include '../layout/navbar.php'; ?>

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

        <!-- STATISTIC CARDS -->
        <div class="dashboard-grid">

            <div class="card stat-card">
                <div><div class="stat-icon"><i class="fa-solid fa-users"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_students ?></h3>
                    <p>Total Registered Students</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#ecfeff;color:#0891b2;"><i class="fa-solid fa-user-check"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_verified ?></h3>
                    <p>Verified Accounts</p>
                </div>
            </div>

            <div class="card stat-card">
                <div><div class="stat-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-user-clock"></i></div></div>
                <div class="stat-info">
                    <h3><?= $total_pending ?></h3>
                    <p>Pending Verification</p>
                </div>
            </div>

        </div>

        <!-- SEARCH, FILTER, ADD -->
        <div class="card" style="margin-bottom:25px;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">

            <form method="GET" style="display:flex;gap:12px;flex:1;flex-wrap:wrap;align-items:center;">

                <div style="flex:1;min-width:220px;position:relative;">
                    <i class="fa-solid fa-magnifying-glass" style="position:absolute;top:50%;left:16px;transform:translateY(-50%);color:#94a3b8;"></i>
                    <input type="text" name="search" class="form-control"
                        placeholder="Search name, NIM, or email..."
                        style="padding-left:45px;"
                        value="<?= htmlspecialchars($search) ?>">
                </div>

                <select name="filter" class="form-control" style="width:180px;" onchange="this.form.submit()">
                    <option <?= $filter == '' || $filter == 'All Status' ? 'selected' : '' ?>>All Status</option>
                    <option <?= $filter == 'Verified' ? 'selected' : '' ?>>Verified</option>
                    <option <?= $filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>

            </form>

            <!-- TOMBOL ADD -->
            <button class="btn btn-primary" onclick="document.getElementById('modalAdd').classList.add('active')">
                <i class="fa-solid fa-user-plus"></i> Add Student
            </button>

        </div>

        <!-- TABLE -->
        <div class="table-container">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2 style="font-size:22px;">Student Accounts</h2>
                <span style="color:#64748b;font-size:14px;"><?= mysqli_num_rows($users) ?> students found</span>
            </div>

            <table>
                <tr>
                    <th>Student</th>
                    <th>NIM</th>
                    <th>Faculty</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if(mysqli_num_rows($users) == 0): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;color:#64748b;padding:30px;">No students found.</td>
                    </tr>
                <?php else: ?>
                    <?php while($row = mysqli_fetch_assoc($users)): ?>
                        <?php
                            $avatar_num = (($row['id'] - 1) % 10) + 1;
                            $avatar = "https://i.pravatar.cc/100?img=" . $avatar_num;
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <img src="<?= $avatar ?>" alt="" style="width:45px;height:45px;border-radius:50%;object-fit:cover;">
                                    <div>
                                        <strong><?= htmlspecialchars($row['nama']) ?></strong>
                                        <p style="color:#64748b;font-size:13px;margin-top:4px;"><?= htmlspecialchars($row['fakultas'] ?? '-') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($row['nim'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['fakultas'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <?php if($row['status'] == 'Verified'): ?>
                                    <span class="badge badge-success">Verified</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;">

                                    <?php if($row['status'] != 'Verified'): ?>
                                        <a href="?approve=<?= $row['id'] ?>"
                                            onclick="return confirm('Approve akun ini?')"
                                            class="btn" style="background:#dcfce7;color:#16a34a;padding:8px 14px;font-size:13px;">
                                            <i class="fa-solid fa-check"></i> Approve
                                        </a>
                                    <?php else: ?>
                                        <a href="?reject=<?= $row['id'] ?>"
                                            onclick="return confirm('Reject akun ini?')"
                                            class="btn" style="background:#fef3c7;color:#b45309;padding:8px 14px;font-size:13px;">
                                            <i class="fa-solid fa-rotate-left"></i> Revoke
                                        </a>
                                    <?php endif; ?>

                                    <a href="?edit=<?= $row['id'] ?>"
                                        class="btn" style="background:#eef4ff;color:#2563eb;padding:8px 14px;font-size:13px;">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <a href="?delete=<?= $row['id'] ?>"
                                        onclick="return confirm('Hapus akun <?= htmlspecialchars($row['nama']) ?>? Data tidak bisa dikembalikan.')"
                                        class="btn" style="background:#fee2e2;color:#dc2626;padding:8px 14px;font-size:13px;">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>

                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>

            </table>

        </div>

    </div>
</div>

<!-- =========================================
     MODAL ADD STUDENT
========================================== -->
<div class="modal-overlay" id="modalAdd">
    <div class="modal-box">
        <button class="modal-close" onclick="document.getElementById('modalAdd').classList.remove('active')">&times;</button>
        <h2><i class="fa-solid fa-user-plus" style="color:#0f9d74;margin-right:8px;"></i>Add New Student</h2>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap">
            </div>
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" required placeholder="e.g. F16123001">
            </div>
            <div class="form-group">
                <label>Faculty / Program</label>
                <input type="text" name="fakultas" class="form-control" placeholder="e.g. Informatics">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="email@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min. 6 karakter">
            </div>
            <div style="display:flex;gap:10px;margin-top:5px;">
                <button type="submit" name="add_user" class="btn btn-primary" style="flex:1;">
                    <i class="fa-solid fa-plus"></i> Add Student
                </button>
                <button type="button" class="btn" style="background:#f1f5f9;color:#64748b;flex:1;"
                    onclick="document.getElementById('modalAdd').classList.remove('active')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================
     MODAL EDIT STUDENT
========================================== -->
<?php if($edit_user): ?>
<div class="modal-overlay active" id="modalEdit">
    <div class="modal-box">
        <button class="modal-close" onclick="window.location='users.php'">&times;</button>
        <h2><i class="fa-solid fa-pen" style="color:#2563eb;margin-right:8px;"></i>Edit Student</h2>
        <form method="POST">
            <input type="hidden" name="edit_id" value="<?= $edit_user['id'] ?>">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="nama" class="form-control" required
                    value="<?= htmlspecialchars($edit_user['nama']) ?>">
            </div>
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control"
                    value="<?= htmlspecialchars($edit_user['nim'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Faculty / Program</label>
                <input type="text" name="fakultas" class="form-control"
                    value="<?= htmlspecialchars($edit_user['fakultas'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required
                    value="<?= htmlspecialchars($edit_user['email']) ?>">
            </div>
            <div style="display:flex;gap:10px;margin-top:5px;">
                <button type="submit" name="edit_user" class="btn btn-primary" style="flex:1;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
                <a href="users.php" class="btn" style="background:#f1f5f9;color:#64748b;flex:1;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

</body>
</html>