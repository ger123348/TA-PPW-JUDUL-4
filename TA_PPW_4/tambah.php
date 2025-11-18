<?php include "session_check.php"; ?>

<?php
$error = "";

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $telp = trim($_POST['telp']);

    if ($nama === "" || $telp === "") {
        $error = "Nama dan Telepon wajib diisi!";
    } else {
        $_SESSION['kontak'][] = ["nama" => $nama, "telp" => $telp];
        header("Location: kontak.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <div class="top-bar">
            <h2>Tambah Kontak</h2>
            <a href="kontak.php" class="btn btn-secondary">← Kembali</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input id="nama" type="text" name="nama">
            </div>

            <div class="form-group">
                <label for="telp">Telepon</label>
                <input id="telp" type="text" name="telp">
            </div>

            <button class="btn btn-primary" name="submit">Simpan</button>
        </form>
    </div>
</div>

</body>
</html>
