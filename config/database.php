<?php
// deklarasi parameter koneksi database
$server   = "localhost";
$username = "root";
$password = "";
$database = "psb_new";
// $url = "https://psb-v2.lubangsa.com/";
$url = "http://localhost/psb-v2/";

// koneksi database
$koneksi = mysqli_connect($server, $username, $password, $database);
// cek koneksi
if (!$koneksi) {
    die('Koneksi Database Gagal : ');
}
(isset($_GET['pg'])) ? $pg = $_GET['pg'] : $pg = '';
(isset($_GET['ac'])) ? $ac = $_GET['ac'] : $ac = '';

// SETTING WAKTU
date_default_timezone_set("Asia/Jakarta");
define('BASEPATH', dirname(__FILE__));

function cariJadwalPengganti($koneksi, $id_jadwal_lama)
{
    $query = mysqli_query($koneksi, "
        SELECT jh.id 
        FROM jadwal_harian jh
        WHERE jh.kiai_id = (
            SELECT kiai_id FROM jadwal_harian WHERE id = $id_jadwal_lama
        )
        AND jh.id != $id_jadwal_lama
        AND jh.limit_sowan > (
            SELECT COUNT(*) FROM santri_sowan 
            WHERE jadwal_id = jh.id
        )
        ORDER BY jh.tanggal ASC
        LIMIT 1
    ");

    return (mysqli_num_rows($query) > 0)
        ? mysqli_fetch_assoc($query)['id']
        : null;
}
