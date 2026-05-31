<?php
$host = "localhost";
$user = "root";
$pass = "kasir.program01";
$database = "kasir";

$koneksi = mysqli_connect ($host, $user, $pass, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
