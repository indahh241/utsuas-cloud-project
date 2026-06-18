<?php

session_start();
include '../config/database.php';

function getRoomImage($nama_ruangan, $gambar_db)
{
    if (!empty($gambar_db) && file_exists('../assets/uploads/' . $gambar_db)) {
        return '../assets/uploads/' . $gambar_db;
    }

    $nama = strtolower($nama_ruangan);

    if (str_contains($nama, 'lab komputer')) {
        if (str_contains($nama, '1')) return 'https://images.unsplash.com/photo-1580894732444-8ecded7900cd?w=800';
        if (str_contains($nama, '2')) return 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800';
        if (str_contains($nama, '3')) return 'https://images.unsplash.com/photo-1571786256017-aee7a0c009b6?w=800';
    }

    if (str_contains($nama, 'seminar')) {
        return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800';
    }

    if (str_contains($nama, 'kelas')) {
        return 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800';
    }

    return 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800';
}

$search = isset($_GET['search'])
    ? mysqli_real_escape_string($conn, $_GET['search'])
    : '';

$rooms = mysqli_query(
    $conn,
    "SELECT * FROM rooms
     WHERE nama_ruangan LIKE '%$search%'
     OR lokasi LIKE '%$search%'
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Rooms | Smart Room Booking</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

.room-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:20px;
}

.room-card{
    overflow:hidden;
}

.room-card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:14px;
    margin-bottom:15px;
    transition:.3s;
}

.room-card:hover img{
    transform:scale(1.03);
}

</style>

</head>
<body>

<div class="main-container">

```
<?php include '../layout/sidebar_user.php'; ?>

<div class="main-content">

    <div class="topbar">

        <div class="topbar-title">

            <h1>Available Rooms</h1>

            <p>
                Find and reserve campus rooms easily.
            </p>

        </div>

        <div class="profile-box">

            <i class="fa-regular fa-bell"
            style="font-size:20px;color:#64748b;"></i>

            <img src="https://i.pravatar.cc/100" alt="">

            <div>

                <strong>User</strong>

                <p style="
                font-size:13px;
                color:#64748b;
                margin-top:3px;">
                    Student
                </p>

            </div>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET" style="margin-bottom:20px;">

        <div class="card"
        style="
        display:flex;
        gap:10px;
        align-items:center;">

            <div style="
            flex:1;
            position:relative;">

                <i class="fa-solid fa-magnifying-glass"
                style="
                position:absolute;
                top:50%;
                left:16px;
                transform:translateY(-50%);
                color:#94a3b8;">
                </i>

                <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari ruangan..."
                style="padding-left:45px;"
                value="<?= htmlspecialchars($search) ?>">

            </div>

            <button
            type="submit"
            class="btn btn-primary">

                Cari

            </button>

        </div>

    </form>

    <!-- ROOM GRID -->

    <div class="room-grid">

        <?php if(mysqli_num_rows($rooms) > 0): ?>

            <?php while($room = mysqli_fetch_assoc($rooms)): ?>

            <div class="card room-card">

                <img
                src="<?= getRoomImage($room['nama_ruangan'], $room['gambar']) ?>"
                alt="<?= htmlspecialchars($room['nama_ruangan']) ?>">

                <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:10px;">

                    <h3>
                        <?= htmlspecialchars($room['nama_ruangan']) ?>
                    </h3>

                    <?php if($room['status']=='Tersedia'): ?>

                        <span class="badge badge-success">
                            Available
                        </span>

                    <?php else: ?>

                        <span class="badge badge-warning">
                            In Use
                        </span>

                    <?php endif; ?>

                </div>

                <p style="
                color:#64748b;
                font-size:13px;
                line-height:1.5;
                margin-bottom:15px;">

                    <?=
                    !empty($room['deskripsi'])
                    ? htmlspecialchars(substr($room['deskripsi'],0,100))
                    : 'Belum ada deskripsi'
                    ?>

                </p>

                <div style="
                display:flex;
                justify-content:space-between;
                padding:10px 0;
                border-top:1px solid #f1f5f9;
                border-bottom:1px solid #f1f5f9;
                margin-bottom:15px;">

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    font-size:13px;
                    color:#64748b;">

                        <i class="fa-solid fa-users"
                        style="color:#0f9d74;"></i>

                        <?= $room['kapasitas'] ?> Orang

                    </div>

                    <div style="
                    display:flex;
                    gap:6px;
                    align-items:center;
                    font-size:13px;
                    color:#64748b;">

                        <i class="fa-solid fa-location-dot"
                        style="color:#0f9d74;"></i>

                        <?= !empty($room['lokasi'])
                        ? htmlspecialchars($room['lokasi'])
                        : '-' ?>

                    </div>

                </div>

                <a
                href="booking.php?room_id=<?= $room['id'] ?>"
                class="btn btn-primary"
                style="
                width:100%;
                text-align:center;
                text-decoration:none;">

                    <i class="fa-solid fa-calendar-check"></i>
                    Book Room

                </a>

            </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div style="
            grid-column:span 4;
            text-align:center;
            padding:50px;">

                <i class="fa-solid fa-box-open"
                style="
                font-size:48px;
                color:#cbd5e1;
                margin-bottom:15px;
                display:block;">
                </i>

                <p>
                    Tidak ada ruangan ditemukan.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>
```

</div>

</body>
</html>
