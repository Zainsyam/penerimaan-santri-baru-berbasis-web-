<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $data = [
        'nama_sesi'     => $_POST['nama_sesi'],
        'waktu_mulai'   => $_POST['waktu_mulai'],
        'waktu_selesai'   => $_POST['waktu_selesai']

    ];
    $id = $_POST['id'];
    update($koneksi, 'sesi', $data, ['id' => $id]);
}
if ($pg == 'tambah') {
    $data = [

        'nama_sesi'      => $_POST['nama_sesi'],
        'waktu_mulai'    => $_POST['waktu_mulai'],
        'waktu_selesai'  => $_POST['waktu_selesai']
    ];
    $exec = insert($koneksi, 'sesi', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    $id = $_POST['id'];
    delete($koneksi, 'sesi', ['id' => $id]);
}
