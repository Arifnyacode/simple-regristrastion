<?php

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === 'admin' && $password === 'admin123') {
    session_start();
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Login gagal! Periksa username dan password Anda.'); window.location.href='login.php';</script>";
}
?>