<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = $_POST['username'];
    if ($username === 'admin') {
        $_SESSION['role'] = 'admin';
    } else if ($username === 'voluntar') {
        $_SESSION['role'] = 'voluntar';
    } else {
        $_SESSION['role'] = 'guest';
    }
    header("Location: index.php");
    exit();
}
?>
