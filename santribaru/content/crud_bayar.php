<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
$id = $_SESSION['id_santri'];

if ($pg == 'ubah') {
    $verifikasi = (isset($_POST['verifikasi'])) ? 1 : 0;
    $data = [
        'nama_bayar' => $_POST['nama'],
        'verifikasi' => $verifikasi
    ];
    $id_bayar = $_POST['id_bayar'];
    $excec = update($koneksi, 'bayar', $data, ['id_bayar' => $id_bayar]);
    echo $exec;
}
if ($pg == 'tambah') {
    $santri = $_POST['nama_santri'];
    $today = date("Ymd");
    $query = "SELECT max(id_bayar) AS last FROM bayar WHERE id_bayar LIKE '$today%'";
    $hasil = mysqli_query($koneksi, $query);
    $data  = mysqli_fetch_array($hasil);
    $lastNoTransaksi = $data['last'];
    $lastNoUrut = substr($lastNoTransaksi, 8, 4);
    $nextNoUrut = $lastNoUrut + 1;
    $nextNoTransaksi = $today . sprintf('%04s', $nextNoUrut);
    $ektensi = ['jpg', 'jpeg', 'png'];
    if ($_FILES['bukti']['name'] <> '') {
        $bukti = $_FILES['bukti']['name'];
        $temp = $_FILES['bukti']['tmp_name'];
        $ext = explode('.', $bukti);
        $ext = end($ext);
        //$santri = fetch($koneksi, 'santri', ['id_santri' => $id]);
        if (in_array($ext, $ektensi)) {
            // Membuat nama file dengan format: Bukti_[NoTransaksi]_[NamaSantri].[ext]
            $namaSantriFormatted = str_replace(' ', '_', strtolower($santri)); // Format nama santri untuk nama file
            $dest = 'assets/upload/bukti_transaksi/Bukti_' . $namaSantriFormatted . '_' . $nextNoTransaksi . '.' . $ext;

            $upload = move_uploaded_file($temp, '../../' . $dest);
            if ($upload) {
                $data = [
                    'id_bayar'      => $nextNoTransaksi,
                    'id_santri'     => $_POST['id'],
                    'jumlah'        => str_replace(",", "", $_POST['jumlah']),
                    'ket_bayar'     => $_POST['ket_bayar'],
                    'tahap'         => $_POST['tahap'],
                    'tgl_bayar'     => $_POST['tgl'],
                    'id_user'       => 106,
                    'bukti'         => $dest
                ];

                $exec = insert($koneksi, 'bayar', $data);
                if ($exec) {
                    echo 'ok';
                } else {
                    echo "pembayaran tidak tersimpan ulangi lagi yak";
                }
            } else {
                echo "pembayaran tidak tersimpan ulangi lagi yak";
            }
        }
    }
}

if ($pg == 'tambah1') {


    $pesanWA    = "Assalamualaikum *$santri*....\n\nStatus Pembayaran Anda Sudah Terkirim*\n\n";
    $pesanWA    .= "Tanggal: *$_POST[tgl]*\n";
    $pesanWA    .= "Jumlah: *Rp.$_POST[jumlah]*\n";
    $pesanWA    .= "Kode Transaksi*: *$nextNoTransaksi*\n";
    $pesanWA    .= "*Bukti Transaksi*: https://$_SERVER[HTTP_HOST]/psb/content/$dest\n\n";
    $pesanWA    .= "Salam kami,\n";
    $pesanWA    .= "*$setting[nama_pondok]*\n";
    $pesanWA    .= "*$setting[klikchat]*\n";
    $pesanWA2    = "Assalamualaikum Admin....\n\nsantri Atas Nama *$santri* telah melakukan Pembayaran di  *$setting[nama_pondok]*\n\n";
    $pesanWA2    .= "Tanggal: *$_POST[tgl]*\n";
    $pesanWA2    .= "Jumlah: *Rp.$_POST[jumlah]*\n";
    $pesanWA2    .= "Kode Transaksi*: *$nextNoTransaksi*\n";
    $pesanWA2    .= "*Bukti Transaksi*: https://$_SERVER[HTTP_HOST]/psb/content/$dest\n\n";
    $pesanWA2    .= "Salam kami,\n";
    $pesanWA2    .= "*$setting[nama_pondok]*\n";


    $dataWAadmin = [
        'api_key' => $setting['apikey'],
        'sender'  => $setting['sender'],
        'number'  => $setting['nolivechat'],
        'message' => $pesanWA2
    ];

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "$setting[server]",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($dataWAadmin),
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
    ));

    $response = curl_exec($curl);

    curl_close($curl);

    $dataWA = [
        'api_key' => $setting['apikey'],
        'sender'  => $setting['sender'],
        'number'  => $_POST['no_hp'],
        'message' => $pesanWA
    ];


    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "$setting[server]",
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
}


// if ($pg == 'hapus') {
//     $id_bayar = $_POST['id_bayar'];

//     $bayar = fetch($koneksi, 'bayar', ['id_bayar' => $id_bayar]);
//     if (file_exists($bayar['bukti'])) {
//         if (unlink($bayar['bukti'])) {
//             delete($koneksi, 'bayar', ['id_bayar' => $id_bayar]);
//         }
//     }
// }
if ($pg == 'hapus') {
    $id_bayar = $_POST['id_bayar'];
    $bayar = fetch($koneksi, 'bayar', ['id_bayar' => $id_bayar]);

    if ($bayar) {
        $file = '../assets/upload/bukti_transaksi/' . $bayar['bukti'];
        if (file_exists($file)) {
            unlink($file);
        }
        delete($koneksi, 'bayar', ['id_bayar' => $id_bayar]);
    }
}
