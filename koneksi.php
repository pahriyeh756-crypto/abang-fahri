<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "serkom_abangfahri"; // database utama proyek serkom_abangfahri

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>