<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$success = "";
$error   = "";

function getRoomImage($nama_ruangan, $gambar_db) {
    if(!empty($gambar_db) && file_exists('../assets/uploads/' . $gambar_db)){
        return '../assets/uploads/' . $gambar_db;
    }

    $nama = strtolower($nama_ruangan);

    if(str_contains($nama, 'lab komputer') || str_contains($nama, 'lab computer')){
        if(str_contains($nama, '1')) return 'https://images.unsplash.com/photo-1580894732444-8ecded7900cd?w=800';
        if(str_contains($nama, '2')) return 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800';
        if(str_contains($nama, '3')) return 'https://images.unsplash.com/photo-1571786256017-aee7a0c009b6?w=800';
        return 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800';
    }
    if(str_contains($nama, 'lab jaringan') || str_contains($nama, 'network')){
        return 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800';
    }
    if(str_contains($nama, 'seminar')){
        if(str_contains($nama, 'a') || str_contains($nama, '1'))
            return 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800';
        return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800';
    }
    if(str_contains($nama, 'aula')){
        return 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800';
    }
    if(str_contains($nama, 'kelas')){
        if(str_contains($nama, 'a101') || str_contains($nama, '101'))
            return 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800';
        if(str_contains($nama, 'a102') || str_contains($nama, '102'))
            return 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800';
        return 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800';
    }
    if(str_contains($nama, 'rapat') || str_contains($nama, 'meeting')){
        if(str_contains($nama, 'kecil') || str_contains($nama, 'small'))
            return 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800';
        return 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800';
    }
    if(str_contains($nama, 'multimedia')){
        return 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=800';
    }
    if(str_contains($nama, 'perpustakaan') || str_contains($nama, 'library')){
        return 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800';
    }
    if(str_contains($nama, 'diskusi') || str_contains($nama, 'discussion')){
        return 'https://images.unsplash.com/photo-1531545514256-b1400bc00f31?w=800';
    }
    return 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800';
}

// CREATE
if(isset($_POST['add_room'])){
    $nama_ruangan = mysqli_real_escape_string($conn, trim($_POST['nama_ruangan']));
    $kapasitas    = (int)$_POST['kapasitas'];
    $lokasi       = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $deskripsi    = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $status       = $_POST['status'];

    $gambar = "";
    if(!empty($_FILES['gambar']['name'])){
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = uniqid('room_') . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/uploads/' . $gambar);
    }

    $q = mysqli_query($conn,
        "INSERT INTO rooms (nama_ruangan, kapasitas, lokasi, deskripsi, gambar, status)
         VALUES ('$nama_ruangan','$kapasitas','$lokasi','$deskripsi','$gambar','$status')"
    );
    $success = $q ? "Room berhasil ditambahkan!" : "Gagal menambahkan room.";
    if(!$q) $error = mysqli_error($conn);
}

// UPDATE
if(isset($_POST['edit_room'])){
    $id           = (int)$_POST['id'];
    $nama_ruangan = mysqli_real_escape_string($conn, trim($_POST['nama_ruangan']));
    $kapasitas    = (int)$_POST['kapasitas'];
    $lokasi       = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $deskripsi    = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $status       = $_POST['status'];
    $gambar_lama  = $_POST['gambar_lama'];

    $gambar = $gambar_lama;
    if(!empty($_FILES['gambar']['name'])){
        $ext    = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = uniqid('room_') . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/uploads/' . $gambar);
    }

    $q = mysqli_query($conn,
        "UPDATE rooms SET
         nama_ruangan='$nama_ruangan',
         kapasitas='$kapasitas',
         lokasi='$lokasi',
         deskripsi='$deskripsi',
         gambar='$gambar',
         status='$status'
         WHERE id='$id'"
    );
    $success = $q ? "Room berhasil diupdate!" : "Gagal update room.";
    if(!$q) $error = mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $q  = mysqli_query($conn, "DELETE FROM rooms WHERE id='$id'");
    $success = $q ? "Room berhasil dihapus!" : "Gagal menghapus room.";
}

// READ
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$rooms  = mysqli_query($conn,
    "SELECT * FROM rooms
     WHERE nama_ruangan LIKE '%$search%'
     OR lokasi LIKE '%$search%'
     ORDER BY id DESC"
);

$edit_room = null;
if(isset($_GET['edit'])){
    $edit_id   = (int)$_GET['edit'];
    $edit_room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id='$edit_id'"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms | Smart Room Booking Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html, body { margin:0; padding:0; width:100%; min-height:100vh; }
        .main-container { display:flex; min-height:100vh; width:100%; }
        .sidebar { position:fixed; left:0; top:0; bottom:0; width:250px; z-index:100; }
        .main-content { margin-left:250px; width:calc(100% - 250px); min-height:100vh; padding:28px; box-sizing:border-box; }
        .room-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px,1fr)); gap:20px; }
        .room-card { overflow:hidden; }
        .room-card img { width:100%; height:170px; object-fit:cover; border-radius:14px; margin-bottom:14px; transition:transform .3s; }
        .room-card:hover img { transform:scale(1.03); }
        @media(max-width:992px){
            .sidebar { width:80px; }
            .main-content { margin-left:80px; width:calc(100% - 80px); }
        }
        @media(max-width:768px){
            .sidebar { width:70px; }
            .main-content { margin-left:70px; width:calc(100% - 70px); padding:16px; }
            .room-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="main-container">

    <?php include '../layout/sidebar_admin.php'; ?>

    <div class="main-content">

        <?php include '../layout/navbar.php'; ?>

        <!-- ALERT -->
        <?php if($success): ?>
            <div style="background:#dcfce7;color:#16a34a;padding:14px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-check"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div style="background:#fee2e2;color:#b91c1c;padding:14px;border-radius:12px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-xmark"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- FORM ADD / EDIT -->
        <div class="card" style="margin-bottom:25px;">

            <h3 style="font-size:20px;margin-bottom:20px;">
                <i class="fa-solid fa-<?= $edit_room ? 'pen' : 'plus' ?>" style="color:#0f9d74;margin-right:8px;"></i>
                <?= $edit_room ? 'Edit Room' : 'Add New Room' ?>
            </h3>

            <form method="POST" enctype="multipart/form-data">

                <?php if($edit_room): ?>
                    <input type="hidden" name="id" value="<?= $edit_room['id'] ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $edit_room['gambar'] ?>">
                <?php endif; ?>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">

                    <div class="form-group">
                        <label>Nama Ruangan</label>
                        <input type="text" name="nama_ruangan" class="form-control"
                            placeholder="e.g. Lab Komputer 1"
                            value="<?= $edit_room ? htmlspecialchars($edit_room['nama_ruangan']) : '' ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control"
                            placeholder="e.g. 40"
                            value="<?= $edit_room ? $edit_room['kapasitas'] : '' ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control"
                            placeholder="e.g. Gedung A - Lantai 1"
                            value="<?= $edit_room ? htmlspecialchars($edit_room['lokasi'] ?? '') : '' ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Tersedia" <?= ($edit_room && $edit_room['status']=='Tersedia') ? 'selected' : '' ?>>Tersedia</option>
                            <option value="Dipakai"  <?= ($edit_room && $edit_room['status']=='Dipakai')  ? 'selected' : '' ?>>Dipakai</option>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:span 2;">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi ruangan...">
                        <?= htmlspecialchars($edit_room['deskripsi'] ?? '') ?>
                        </textarea>
                    </div>

                    <div class="form-group" style="grid-column:span 2;">
                        <label>Gambar <span style="color:#94a3b8;font-weight:400;">(opsional — otomatis jika dikosongkan)</span></label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <?php if($edit_room && !empty($edit_room['gambar'])): ?>
                            <small style="color:#64748b;margin-top:5px;display:block;">
                                <i class="fa-solid fa-image"></i> Gambar saat ini: <?= htmlspecialchars($edit_room['gambar']) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                </div>

                <div style="display:flex;gap:10px;margin-top:10px;">
                    <button type="submit"
                        name="<?= $edit_room ? 'edit_room' : 'add_room' ?>"
                        class="btn btn-primary">
                        <i class="fa-solid fa-<?= $edit_room ? 'floppy-disk' : 'plus' ?>" style="margin-right:6px;"></i>
                        <?= $edit_room ? 'Update Room' : 'Tambah Room' ?>
                    </button>
                    <?php if($edit_room): ?>
                        <a href="rooms.php" class="btn" style="background:#f1f5f9;color:#334155;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-xmark"></i> Batal
                        </a>
                    <?php endif; ?>
                </div>

            </form>

        </div>

        <!-- SEARCH -->
        <form method="GET" style="margin-bottom:20px;">
            <div class="card" style="display:flex;gap:10px;align-items:center;">
                <div style="flex:1;position:relative;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position:absolute;top:50%;left:16px;transform:translateY(-50%);color:#94a3b8;"></i>
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama ruangan atau lokasi..."
                        style="padding-left:45px;"
                        value="<?= htmlspecialchars($search) ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>
                <?php if($search): ?>
                    <a href="rooms.php" class="btn" style="background:#f1f5f9;color:#334155;text-decoration:none;">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- ROOM GRID -->
        <div class="room-grid">

            <?php if(mysqli_num_rows($rooms) > 0): ?>
                <?php while($room = mysqli_fetch_assoc($rooms)): ?>

                <div class="card room-card">

                    <img src="<?= getRoomImage($room['nama_ruangan'], $room['gambar']) ?>"
                         alt="<?= htmlspecialchars($room['nama_ruangan']) ?>">

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <h3 style="font-size:16px;"><?= htmlspecialchars($room['nama_ruangan']) ?></h3>
                        <?php if($room['status'] == 'Tersedia'): ?>
                            <span class="badge badge-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Dipakai</span>
                        <?php endif; ?>
                    </div>

                    <!-- FIX: tidak pakai htmlspecialchars agar <em> bisa render -->
                    <p style="color:#64748b;font-size:13px;margin-bottom:12px;line-height:1.5;">
                        <?php
                            if(!empty($room['deskripsi'])){
                                echo htmlspecialchars(substr($room['deskripsi'], 0, 80));
                                if(strlen($room['deskripsi']) > 80) echo '...';
                            } else {
                                echo '<em style="color:#cbd5e1;">Belum ada deskripsi</em>';
                            }
                        ?>
                    </p>

                    <div style="display:flex;justify-content:space-between;padding:10px 0;border-top:1px solid #f1f5f9;border-bottom:1px solid #f1f5f9;margin-bottom:14px;">
                        <div style="display:flex;gap:6px;align-items:center;color:#64748b;font-size:13px;">
                            <i class="fa-solid fa-users" style="color:#0f9d74;"></i>
                            <?= $room['kapasitas'] ?> Orang
                        </div>
                        <div style="display:flex;gap:6px;align-items:center;color:#64748b;font-size:13px;">
                            <i class="fa-solid fa-location-dot" style="color:#0f9d74;"></i>
                            <?= !empty($room['lokasi']) ? htmlspecialchars($room['lokasi']) : '-' ?>
                        </div>
                    </div>

                    <div style="display:flex;gap:10px;">
                        <a href="rooms.php?edit=<?= $room['id'] ?>"
                            class="btn btn-primary" style="flex:1;text-align:center;font-size:13px;text-decoration:none;">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <a href="rooms.php?delete=<?= $room['id'] ?>"
                            class="btn" style="flex:1;background:#fee2e2;color:#dc2626;text-align:center;font-size:13px;text-decoration:none;"
                            onclick="return confirm('Hapus ruangan ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    </div>

                </div>

                <?php endwhile; ?>

            <?php else: ?>
                <div style="grid-column:span 4;text-align:center;padding:50px;color:#64748b;">
                    <i class="fa-solid fa-box-open" style="font-size:48px;margin-bottom:15px;display:block;color:#cbd5e1;"></i>
                    <p style="font-size:16px;">Tidak ada ruangan ditemukan.</p>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>