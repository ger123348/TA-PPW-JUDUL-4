<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: kontak.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pw    = trim($_POST['password']);

    if ($email === "" || $pw === "") {
        $error = "Email dan Password wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {

        $_SESSION['login'] = true;
        $_SESSION['email'] = $email;
        $_SESSION['last_activity'] = time();

        if (!isset($_SESSION['kontak'])) {
            $_SESSION['kontak'] = [];
        }

        header("Location: kontak.php");
        exit;
    }
}

$timeout_msg = "";
if (isset($_GET['timeout'])) {
    $timeout_msg = "Session berakhir karena tidak ada aktivitas. Silakan login kembali.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Login Sistem Kontak</h2>

        <?php if (!empty($timeout_msg)): ?>
            <div class="alert alert-info"><?= $timeout_msg; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="contoh: ger@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button class="btn btn-primary" name="login">Login</button>
        </form>

        </p>
    </div>
</div>

</body>
</html>
