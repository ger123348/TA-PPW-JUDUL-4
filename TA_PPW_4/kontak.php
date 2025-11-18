<?php include "session_check.php"; ?>

<?php
$kontak = $_SESSION['kontak'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <div class="top-bar">
            <h2 style="margin:0;">Halo, <?= htmlspecialchars($_SESSION['email']); ?>!</h2>
        <p class="text-muted" style="margin:0;">Manajemen Kontak</p>
    </div>

    <div class="top-bar-right">
        <a href="tambah.php" class="btn btn-primary">+ Tambah Kontak</a>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
        <p class="text-muted">Session akan otomatis berakhir jika tidak ada aktivitas selama beberapa menit.</p>

        <?php if (empty($kontak)): ?>
            <p>Belum ada kontak yang disimpan.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach ($kontak as $id => $k): ?>
                    <tr>
                        <td><?= htmlspecialchars($k['nama']); ?></td>
                        <td><?= htmlspecialchars($k['telp']); ?></td>
                        <td>
                            <div class="actions">
                                <a href="edit.php?id=<?= $id; ?>" class="btn btn-secondary">Edit</a>
                                <a href="hapus.php?id=<?= $id; ?>" class="btn btn-danger"
                                   onclick="return confirm('Hapus kontak ini?');">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
