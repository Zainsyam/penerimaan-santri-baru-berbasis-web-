<?php
require "../../config/database.php";
require "../../config/function.php";
require "../../config/functions.crud.php";
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_kiai' => $_POST['nama_kiai'],
        'statuss'      => $_POST['statuss']
    ];
    $id = $_POST['id'];
    update($koneksi, 'kiai', $data, ['id' => $id]);
}
if ($pg == 'tambah') {
    $data = [
        'nama_kiai'   => $_POST['nama_kiai'],
        'statuss'       => $_POST['statuss']

    ];
    $exec = insert($koneksi, 'kiai', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    $id = $_POST['id'];
    delete($koneksi, 'kiai', ['id' => $id]);
}
