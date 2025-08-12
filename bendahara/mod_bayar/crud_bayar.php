<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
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
                    'id_user'       => $_SESSION['id_user'],
                    'verifikasi'    => 1,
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
if ($pg == 'tambah11') {
    $today = date("Ymd");

    // cari id transaksi terakhir yang berawalan tanggal hari ini
    $query = "SELECT max(id_bayar) AS last FROM bayar WHERE id_bayar LIKE '$today%'";
    $hasil = mysqli_query($koneksi, $query);
    $data  = mysqli_fetch_array($hasil);
    $lastNoTransaksi = $data['last'];
    $lastNoUrut = substr($lastNoTransaksi, 8, 4);
    $nextNoUrut = $lastNoUrut + 1;
    $nextNoTransaksi = $today . sprintf('%04s', $nextNoUrut);
    $data = [
        'id_bayar'      => $nextNoTransaksi,
        'id_santri'     => $_POST['id'],
        'jumlah'        => str_replace(",", "", $_POST['jumlah']),
        'tgl_bayar'     => $_POST['tgl'],
        'keterangan'     => $_POST['keterangan'],
        'id_user'       => $_SESSION['id_user']

    ];
    $exec = insert($koneksi, 'bayar', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    $id_bayar = $_POST['id_bayar'];
    delete($koneksi, 'bayar', ['id_bayar' => $id_bayar]);
}
if ($pg == 'verifikasi') {
    $id_bayar = $_POST['id_bayar'];

    $data = [
        'verifikasi' => 1,
    ];


    $query = mysqli_query($koneksi, "select * from bayar a join santri b ON a.id_santri=b.id_santri where a.id_bayar='$id_bayar'");
    while ($data0 = mysqli_fetch_array($query)) {

        $namasantri = $data0['nama_santri'];
        $namauser = $user['nama_user'];
        $noHP   = $data0['no_hp'];
        $id = $data0['id_bayar'];
    }

    $pesanWA    .= "Assalamulaikum wr wb.\nYth.*$namasantri*\nBerikut Kami Informasikan Bahwa Status Pembayaran Anda dengan no transaksi *$id_bayar* *Sudah Di Verifikasi* oleh *Panitia PPDB*.\n\n";
    $pesanWA    .= "*Kwitansi Pembayaran*: http://$_SERVER[HTTP_HOST]/ppdb/content/pdf2_kwitansi.php?id=$id\n\n";
    $pesanWA    .= "Salam kami,\n";
    $dataWA = [
        'api_key' => $setting['apikey'],
        'sender'  => $setting['sender'],
        'number'  => $noHP, //MASUKAN VARIABEL $noHP disini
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
    echo $response;
    update($koneksi, 'bayar', $data, ['id_bayar' => $id_bayar]);
}

if ($pg == 'batalverifikasi') {
    $id_bayar = $_POST['id_bayar'];
    $data = [
        'verifikasi' => 0
    ];
    update($koneksi, 'bayar', $data, ['id_bayar' => $id_bayar]);
}
