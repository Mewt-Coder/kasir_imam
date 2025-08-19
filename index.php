<?php
require_once "session.php";


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    $stmt = $conn->prepare("
        SELECT user_id, username, password, role
        FROM users
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'       => $user['user_id'],
                'username' => $user['username'],
                'role'     => $user['role']
            ];

            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: petugas_dashboard.php");
            }
            exit;
        }
    }

    $error_message = "Username atau password salah.";
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card" style="max-width:400px;margin:auto;">
        <center>
             <h1>Login Kasir</h1>
        </center>

        <?php if ($error_message): ?>
            <div class="notice"><?= e($error_message) ?></div>
        <?php endif; ?>

        <form method="post">
            <center>
            <label>Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password</label><br>
            <input type="password" name="password" required><br><br>

            <button class="btn" type="submit">Login</button>
        </form>

        <p class="small">
            Belum punya akun? <a href="register.php">Daftar</a>
        </p>
        </center>
    </div>
</div>
</body>
</html>
