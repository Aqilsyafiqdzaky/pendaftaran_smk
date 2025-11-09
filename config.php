<?php
$server = "localhost";
$user = "root";        // default user XAMPP
$password = "";        // default kosong di XAMPP
$database = "pendaftaran_siswa";

$conn = mysqli_connect($server, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
