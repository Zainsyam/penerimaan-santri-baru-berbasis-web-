<?php
// if ($_GET['id'] !== 'bFZRbFp2Wnd2QWVNek1LVDN2alVyQT09') {
//     die('IP Anda sudah tercatat di sistem ini');
// }

session_start();
require "../config/database.php";
require "../config/function.php";

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE rolers = 'asistenpengasuh' AND username = '$username'");
$ceklogin = mysqli_num_rows($query);

if ($ceklogin === 1) {
    $user = mysqli_fetch_array($query);

   

    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
        echo "salah";
    } else {
        // Login sukses
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['rolers'] = $user['rolers'];
        echo "ok";
    }
} else {
    echo "oo"; // Username tidak ditemukan
}
