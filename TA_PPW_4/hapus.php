<?php include "session_check.php"; ?>

<?php
$id = $_GET['id'];

unset($_SESSION['kontak'][$id]);
$_SESSION['kontak'] = array_values($_SESSION['kontak']); // reindex

header("Location: kontak.php");
exit;
