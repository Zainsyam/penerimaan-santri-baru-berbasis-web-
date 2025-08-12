<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_orda' => $_POST['nama_orda'],
        'kode' => $_POST['kode'],
        'status' => $status
    ];
    $id_orda = $_POST['id_orda'];
    update($koneksi, 'orda', $data, ['id_orda' => $id_orda]);
}
if ($pg == 'tambah') {
    $data = [
        'kode'     => $_POST['kode'],
        'nama_orda'   => $_POST['nama_orda'],
        'status'         => 1
    ];
    $exec = insert($koneksi, 'orda', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    $id_orda = $_POST['id_orda'];
    delete($koneksi, 'orda', ['id_orda' => $id_orda]);
}
if ($pg == 'tdk') {
    $data2 = [
        'kode'     => $_POST['kode'],
        'id_kelassantri'   => $_POST['id_kelassantri'],
        'id_santri'   => $_POST['id_santri'],
        'status'         => 1
    ];
    $exec = insert($koneksi, 'kelas', $data, $data2);
    echo $exec;
}
if ($pg == 'kelas') {
    $kode = $_POST['kode'];
    $kelas = $_POST['kelas'];
    $query = mysqli_query($koneksi, "UPDATE santri SET kelas='$kelas' WHERE id_santri in (" . $kode . ")");

    if ($query) {
        echo 1;
    } else {
        echo 0;
    }
}

if ($pg == 'kelasku') {
    $for_query = '';
    if (!empty($_POST["kode"])) {
        foreach ($_POST["kode"] as $kode) {
            $for_query .= $kode . ', ';
        }
        $for_query = substr($for_query, 0, -2);
        $kelas = $_POST['kelas'];
        $query = mysqli_query($koneksi, "UPDATE santri SET kelas='$kelas' WHERE id_santri in (" . $for_query . ")");
    }

    if (mysqli_query($koneksi, $query)) {

        echo 1;
    } else {
        echo 0;
    }
}
if ($pg == 'siaktif') {
    $for_query = '';
    if (!empty($_POST["kode"])) {
        foreach ($_POST["kode"] as $kode) {
            $for_query .= $kode . ', ';
        }
        $for_query = substr($for_query, 0, -2);
        $status = 1;
        $query = mysqli_query($koneksi, "UPDATE santri SET status='$status' WHERE id_santri in (" . $for_query . ")");
    }

    if (mysqli_query($koneksi, $query)) {

        echo 1;
    } else {
        echo 0;
    }
}

if ($pg == 'resetkelas') {
    $for_query = '';
    if (!empty($_POST["kode"])) {
        foreach ($_POST["kode"] as $kode) {
            $for_query .= $kode . ', ';
        }
        $for_query = substr($for_query, 0, -2);
        $kelas = null;
        $query = mysqli_query($koneksi, "UPDATE santri SET kelas='$kelas' WHERE id_santri in (" . $for_query . ")");
    }

    if (mysqli_query($koneksi, $query)) {

        echo 1;
    } else {
        echo 0;
    }
}
