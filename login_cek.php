<?php
session_start();
require "config/database.php";
require "config/function.php";

header('Content-Type: application/json'); // Set header JSON

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username' LIMIT 1");
$ceklogin = mysqli_num_rows($query);

if ($ceklogin === 1) {
    $user = mysqli_fetch_array($query);

    if (!password_verify($password, $user['password'])) {
        echo json_encode(["status" => "salah", "message" => "Password Salah"]);
        exit;
    }

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['rolers']  = $user['rolers'];

    $statusMap = [
        'admin'           => 'admin',
        'panitia'         => 'panitia',
        'bendahara'       => 'bendahara',
        'asistenpengasuh' => 'asisten'
    ];

    if (!isset($statusMap[$user['rolers']])) {
        echo json_encode(["status" => "noakses", "message" => "Tidak ada akses"]);
        exit;
    }

    echo json_encode([
        "status" => "ok",
        "redirect" => $statusMap[$user['rolers']]
    ]);
} else {
    echo json_encode(["status" => "oo", "message" => "Username Tidak Ditemukan"]);
}
