<?php

session_start();
include '../config/database.php';

$user_id = $_SESSION['id'] ?? 0;

$search = $_GET['search'] ?? '';

$where = '';

if (!empty($search)) {

    $search = mysqli_real_escape_string($conn, $search);

    $where = "
    AND (
        r.nama_ruangan LIKE '%$search%'
        OR b.tujuan LIKE '%$search%'
        OR b.status LIKE '%$search%'
    )";
}

/* SUMMARY */

$totalBooking = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
        FROM bookings
        WHERE user_id='$user_id'"
    )
);

$totalApproved = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
        FROM bookings
        WHERE user_id='$user_id'
        AND status='Approved'"
    )
);

$totalPending = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
        FROM bookings
        WHERE user_id='$user_id'
        AND status='Pending'"
    )
);

/* HISTORY */

$history = mysqli_query(
    $conn,
    "SELECT
        b.*,
        r.nama_ruangan
    FROM bookings b
    JOIN rooms r
        ON b.room_id = r.id
    WHERE b.user_id='$user_id'
    $where
    ORDER BY b.id DESC"
);

?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

```
<title>Booking History | Smart Room Booking</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
```

</head>
<body>

<div class="main-container">

```
<?php include '../layout/sidebar_user.php'; ?>

<div class="main-content">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="topbar-title">

            <h1>Booking History</h1>

            <p>
                View all your room booking activities.
            </p>

        </div>

        <div class="profile-box">

            <i class="fa-regular fa-bell"
            style="font-size:20px;color:#64748b;"></i>

            <img src="https://i.pravatar.cc/100"
            alt="">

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

    <!-- SUMMARY -->

    <div class="dashboard-grid">

        <div class="card stat-card">

            <div class="stat-icon">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <div class="stat-info">

                <h3><?= $totalBooking ?></h3>

                <p>Total Bookings</p>

            </div>

        </div>

        <div class="card stat-card">

            <div class="stat-icon"
            style="
            background:#ecfdf5;
            color:#10b981;">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div class="stat-info">

                <h3><?= $totalApproved ?></h3>

                <p>Approved</p>

            </div>

        </div>

        <div class="card stat-card">

            <div class="stat-icon"
            style="
            background:#fffbeb;
            color:#f59e0b;">

                <i class="fa-solid fa-clock"></i>

            </div>

            <div class="stat-info">

                <h3><?= $totalPending ?></h3>

                <p>Pending</p>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:25px;
        flex-wrap:wrap;
        gap:15px;">

            <div>

                <h2 style="
                font-size:24px;
                margin-bottom:6px;">

                    Recent Booking History

                </h2>

                <p style="color:#64748b;">

                    Track your latest room reservations.

                </p>

            </div>

        </div>

        <!-- SEARCH -->

        <form method="GET">

            <div style="
            margin-bottom:20px;
            position:relative;">

                <i class="fa-solid fa-magnifying-glass"
                style="
                position:absolute;
                top:50%;
                left:18px;
                transform:translateY(-50%);
                color:#94a3b8;"></i>

                <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                class="form-control"
                placeholder="Search booking history..."
                style="padding-left:50px;">

            </div>

        </form>

        <!-- TABLE -->

        <table>

            <tr>

                <th>Room</th>
                <th>Date</th>
                <th>Time</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>

            </tr>

            <?php if(mysqli_num_rows($history) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($history)): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($row['nama_ruangan']) ?>
                    </td>

                    <td>
                        <?= date(
                            'd M Y',
                            strtotime($row['tanggal'])
                        ) ?>
                    </td>

                    <td>
                        <?= substr($row['jam'],0,5) ?>
                        -
                        <?= substr($row['jam_selesai'],0,5) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tujuan']) ?>
                    </td>

                    <td>

                        <?php if($row['status']=='Approved'): ?>

                            <span class="badge badge-success">
                                Approved
                            </span>

                        <?php elseif($row['status']=='Pending'): ?>

                            <span class="badge badge-warning">
                                Pending
                            </span>

                        <?php else: ?>

                            <span class="badge badge-danger">
                                Rejected
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?php if($row['status']=='Approved'): ?>

                            <a
                            href="booking_detail.php?id=<?= $row['id'] ?>"
                            class="btn"
                            style="
                            background:#ecfdf5;
                            color:#10b981;
                            padding:10px 16px;
                            font-size:13px;">

                                Details

                            </a>

                        <?php elseif($row['status']=='Pending'): ?>

                            <button
                            type="button"
                            class="btn"
                            style="
                            background:#fef3c7;
                            color:#d97706;
                            padding:10px 16px;
                            font-size:13px;">

                                Waiting

                            </button>

                        <?php else: ?>

                            <button
                            type="button"
                            class="btn"
                            style="
                            background:#fee2e2;
                            color:#dc2626;
                            padding:10px 16px;
                            font-size:13px;">

                                Rejected

                            </button>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6"
                    style="
                    text-align:center;
                    padding:40px;">

                        No booking history found

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>
```

</div>

</body>
</html>
