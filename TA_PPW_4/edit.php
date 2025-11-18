<?php include "session_check.php"; ?>

<?php
$id = $_GET['id'];
$k = $_SESSION['kontak'][$id];
$error = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $telp = trim($_POST['telp']);

    if ($nama === "" || $telp === "") {
        $error = "Nama dan Telepon wajib diisi!";
    } else {
        $_SESSION['kontak'][$id] = ["nama" => $nama, "telp" => $telp];
        header("Location: kontak.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <div class="top-bar">
            <h2>Edit Kontak</h2>
            <a href="kontak.php" class="btn btn-secondary">← Kembali</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($k['nama']); ?>">
            </div>

            <div class="form-group">
                <label for="telp">Telepon</label>
                <input id="telp" type="text" name="telp" value="<?= htmlspecialchars($k['telp']); ?>">
            </div>

            <button class="btn btn-primary" name="update">Update</button>
        </form>
    </div>
</div>

</body>
</html>
