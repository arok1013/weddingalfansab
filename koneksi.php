<?php
$host = "localhost"; // Ganti dengan host database Anda
$user = "fianwir1_admin"; //username database
$pass = "Fian130702"; //ganti dengan password database anda
$dbname = "fianwir1_weeding_invitation"; //namadatabase anda

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>