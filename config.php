<?php
$host = "localhost";
$user = "root"; // sesuaikan dengan user MySQL
$pass = "";     // sesuaikan dengan password MySQL
$db   = "dispensasi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
