<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "smart_room_db"
);

if(!$conn){
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>