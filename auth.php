<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === 'user' && $password === '123') {
    session_regenerate_id(true);
    $_SESSION['authenticated'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['login_at'] = time();
    header('Location: dashboard.php');
    exit;
}

$_SESSION['login_error'] = 'Username atau password tidak sesuai.';
header('Location: login.php');
exit;
