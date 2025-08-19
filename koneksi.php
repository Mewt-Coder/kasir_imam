<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "aplikasi_kasir_imam";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
date_default_timezone_set("Asia/Jakarta");
