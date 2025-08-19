<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "koneksi.php";

function require_login()
{
    if (empty($_SESSION['user'])) {
        header("Location: index.php");
        exit;
    }
}

function require_role($roles)
{
    require_login();
    $roles = is_array($roles) ? $roles : [$roles];

    if (!in_array($_SESSION['user']['role'], $roles)) {
        http_response_code(403);
        echo "<p style='font:14px system-ui'>Akses ditolak.</p>";
        exit;
    }
}

function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function rupiah($number)
{
    return "Rp " . number_format((float)$number, 0, ',', '.');
}
