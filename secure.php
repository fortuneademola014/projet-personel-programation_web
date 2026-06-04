<?php
session_start();

if (!isset($_SESSION['names']) || $_SESSION['names'] === '') {
    header('Location: authantic.php');
    exit;
}

if (basename($_SERVER['PHP_SELF']) === 'acceuil.php') {
    $_SESSION['visited_acceuil'] = true;
} elseif (!isset($_SESSION['visited_acceuil']) || $_SESSION['visited_acceuil'] !== true) {
    header('Location: acceuil.php');
    exit;
}
