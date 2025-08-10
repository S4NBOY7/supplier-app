<?php
$host = "localhost";
$user = "root";
$pass = ""; // default password XAMPP biasanya kosong
$db   = "db_supplier";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
