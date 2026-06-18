<?php
session_start();
include '../config/database.php';

// =========================================
// CEK SESSION USER
// =========================================
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// =========================================
// CEK METHOD
// =========================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: rooms.php");
    exit;
}

$user_id = $_SESSION['id'];

// =========================================
// AMBIL & SANITASI INPUT
// =========================================
$room_id      = isset($_POST['room_id'])      ? (int)$_POST['room_id']                                    : 0;
$tanggal      = isset($_POST['tanggal'])      ? mysqli_real_escape_string($conn, trim($_POST['tanggal'])) : '';
$jam          = isset($_POST['jam'])          ? mysqli_real_escape_string($conn, trim($_POST['jam']))      : '';
$jam_selesai  = isset($_POST['jam_selesai'])  ? mysqli_real_escape_string($conn, trim($_POST['jam_selesai'])) : '';
$participants = isset($_POST['participants']) ? (int)$_POST['participants']                                : 0;
$tujuan       = isset($_POST['tujuan'])       ? mysqli_real_escape_string($conn, trim($_POST['tujuan']))   : '';

// =========================================
// VALIDASI INPUT DASAR
// =========================================
$errors = [];

if ($room_id <= 0)        $errors[] = 'Ruangan tidak valid.';
if (empty($tanggal))      $errors[] = 'Tanggal booking wajib diisi.';
if (empty($jam))          $errors[] = 'Jam mulai wajib diisi.';
if (empty($jam_selesai))  $errors[] = 'Jam selesai wajib diisi.';
if (empty($tujuan))       $errors[] = 'Tujuan booking wajib diisi.';

// Validasi tanggal minimal H+1
if (!empty($tanggal) && strtotime($tanggal) < strtotime(date('Y-m-d') . ' +1 day')) {
    $errors[] = 'Booking harus dilakukan minimal 1 hari sebelum penggunaan.';
}

// Validasi jam selesai harus setelah jam mulai
if (!empty($jam) && !empty($jam_selesai) && $jam_selesai <= $jam) {
    $errors[] = 'Jam selesai harus lebih dari jam mulai.';
}

// Validasi durasi maksimal 4 jam
if (!empty($jam) && !empty($jam_selesai)) {
    $start = strtotime($tanggal . ' ' . $jam);
    $end   = strtotime($tanggal . ' ' . $jam_selesai);
    $durasi_jam = ($end - $start) / 3600;
    if ($durasi_jam > 4) {
        $errors[] = 'Durasi booking maksimal 4 jam.';
    }
}

// =========================================
// CEK RUANGAN ADA & AMBIL DATA
// =========================================
$room_query = mysqli_query($conn, "SELECT * FROM rooms WHERE id = '$room_id'");
$room       = mysqli_fetch_assoc($room_query);

if (!$room) {
    $errors[] = 'Ruangan tidak ditemukan.';
} else {
    // Cek status ruangan
    if ($room['status'] !== 'Tersedia') {
        $errors[] = 'Ruangan sedang tidak tersedia untuk dibooking.';
    }
}

// =========================================
// CEK KONFLIK JADWAL (ruangan yang sama)
// =========================================
if (empty($errors)) {
    $konflik = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM bookings
         WHERE room_id = '$room_id'
           AND tanggal  = '$tanggal'
           AND status   IN ('Pending', 'Approved')
           AND (
               (jam < '$jam_selesai' AND jam_selesai > '$jam')
           )
         LIMIT 1"
    ));

    if ($konflik) {
        $errors[] = 'Ruangan sudah dibooking pada jadwal tersebut. Pilih waktu lain.';
    }
}

// =========================================
// JIKA ADA ERROR → REDIRECT BALIK
// =========================================
if (!empty($errors)) {
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['booking_old']    = $_POST; // simpan input lama
    header("Location: book_room.php?room_id=$room_id");
    exit;
}

// =========================================
// SIMPAN BOOKING KE DATABASE
// =========================================
$insert = mysqli_query($conn,
    "INSERT INTO bookings (user_id, room_id, tanggal, jam, jam_selesai, tujuan, status, created_at)
     VALUES ('$user_id', '$room_id', '$tanggal', '$jam', '$jam_selesai', '$tujuan', 'Pending', NOW())"
);

if (!$insert) {
    // Gagal insert
    $_SESSION['booking_errors'] = ['Terjadi kesalahan saat menyimpan booking. Silakan coba lagi.'];
    header("Location: book_room.php?room_id=$room_id");
    exit;
}

// =========================================
// BERHASIL → REDIRECT KE HISTORY
// =========================================
$_SESSION['booking_success'] = 'Booking berhasil dikirim! Menunggu persetujuan admin.';
header("Location: history.php");
exit;
?>