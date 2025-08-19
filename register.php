<?php
require_once "session.php";


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";
    $role     = $_POST['role'] ?? "petugas";

    // cek username sudah ada atau belum
    $stmt = $conn->prepare("
        SELECT user_id
        FROM users
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $error_message = "Username sudah digunakan.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert = $conn->prepare("
            INSERT INTO users(username, password, role)
            VALUES (?, ?, ?)
        ");
        $insert->bind_param("sss", $username, $hashed_password, $role);
        $insert->execute();

        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card" style="max-width:400px;margin:auto;">
        <center>
        <h1>Register Akun</h1>

        <?php if ($error_message): ?>
            <div class="notice"><?= e($error_message) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password</label><br>
            <input type="password" name="password" required><br><br>

            <label>Role</label><br>
            <select name="role">
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select><br><br>

            <button class="btn" type="submit">Daftar</button>
        </form>

        <p class="small">
            Sudah punya akun?<a href="index.php">login
        </p>
        </center>
    </div>
</div>
</body>
</html>
