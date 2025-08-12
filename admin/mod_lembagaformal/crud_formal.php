<?php
require("../../../config/database.php");
require("../../../config/function.php");
require("../../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_lembagaformal' => $_POST['nama'],
        'status'       => $status
    ];
    $id_formal = $_POST['id_formal'];
    update($koneksi, 'lembaga_formal', $data, ['id_formal' => $id_formal]);
}
if ($pg == 'tambah') {
    $data = [
        'id_formal'     => $_POST['id_formal'],
        'nama_lembagaformal'   => $_POST['nama'],
        'status'         => 1
    ];
    $exec = insert($koneksi, 'lembaga_formal', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    $id_formal = $_POST['id_formal'];
    delete($koneksi, 'lembaga_formal', ['id_formal' => $id_formal]);
}
