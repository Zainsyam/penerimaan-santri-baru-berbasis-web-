<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}


$id_santri = $_POST['id_santri'];
$data = [

    'status'         => 1
];

update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
$query = mysqli_query($koneksi, "select * from santri WHERE id_santri='$id_santri'");
while ($data0 = mysqli_fetch_array($query)) {

    $namasantri = $data0['nama_santri'];
    $noHP   = $data0['no_hp'];
    $no_daftar = $data0['no_daftar'];
}
$pesanWA    .= "Assalamaulaikum wr wb.\nYth.*$namasantri*\nBerikut Kami Informasikan Bahwa Status Pendaftaran Anda  dengn no Pendaftaran *$no_daftar* Sudah Di Terima di *$setting[nama_sekolah]* .\n\n";
$pesanWA    .= "Salam kami,\n";
$pesanWA    .= "*$setting[nama_sekolah]*\n";

$dataWA = [
    'api_key' => 'FUBCAbEw4TEWpvW3zzYtQUDlQhm3VJ',
    'sender'  => '6285852163483',
    'number'  => $setting['nolivechat'],
    'message' => $pesanWA
];

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://notif.alfalah.or.id/send-message',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode($dataWA),
    CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
