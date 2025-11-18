<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$timeout = 60;

if (time() - $_SESSION['last_activity'] > $timeout) {
    session_destroy();
    header("Location: index.php?timeout=1");
    exit;
}

$_SESSION['last_activity'] = time();
?>
