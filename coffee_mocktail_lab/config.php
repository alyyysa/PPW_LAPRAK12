<?php
$host = "localhost:3307"; 
$user = "root";
$pass = "";
$db   = "coffee_mocktail_lab";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>