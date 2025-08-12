<?php
require("../../config/excel_reader.php");
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_santri'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'hapus') {
    $id = $_POST['id'];

    // 1. Ambil jadwal_id dari data yang akan dihapus
    $query = mysqli_query($koneksi, "SELECT jadwal_id FROM santri_sowan WHERE id = '$id'");
    if (mysqli_num_rows($query) == 0) {
        die("Data tidak ditemukan");
    }
    $data = mysqli_fetch_assoc($query);
    $jadwal_id = $data['jadwal_id'];

    // 2. Hapus data santri_sowan
    $delete = mysqli_query($koneksi, "DELETE FROM santri_sowan WHERE id = '$id'");
    if (!$delete) {
        die("Gagal menghapus: " . mysqli_error($koneksi));
    }

    // 3. Kembalikan kuota (+1)
    mysqli_query($koneksi, "
        UPDATE jadwal_harian 
        SET limit_sowan = limit_sowan + 1 
        WHERE id = '$jadwal_id'
    ");

    echo "Data dihapus dan kuota dikembalikan!";
    exit;
}
