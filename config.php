<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "sql202.infinityfree.com";
$username   = "if0_40370214";
$password   = "Aqil01042006";
$dbname     = "if0_40370214_if0_40370214_siswa";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
