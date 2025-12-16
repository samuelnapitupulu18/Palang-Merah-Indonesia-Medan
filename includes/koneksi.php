<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "dbdonordarah";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$GLOBALS['conn'] = $conn;
?>