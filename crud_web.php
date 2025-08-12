<?php
require "config/database.php";
require "config/function.php";
require "config/functions.crud.php";
session_start();



if ($pg == 'simpan') {
    include_once 'securimage/securimage.php';
    $securimage = new Securimage();
    if ($securimage->check($_POST['kodepengaman']) == false) {
        $pesan = [
            'pesan' => 'KODE CAPTCHA SALAH'
        ];
        echo json_encode($pesan);
    } else {

        $query = "SELECT max(no_daftar) as maxKode FROM santri";
        $hasil = mysqli_query($koneksi, $query);
        $data  = mysqli_fetch_array($hasil);
        $kodedaftar = $data['maxKode'];
        $noUrut = (int) substr($kodedaftar, 7, 3);
        $noUrut++;
        $char = "PSB" . date('Y');
        $newID = $char . sprintf("%03s", $noUrut);
        $charso = "Belum";
        $sowanID = $charso;
        $charsd = "Tidak";
        $mukimID = $charsd;
        $nama = str_replace("'", "`", $_POST['nama_santri']);
        $data = [
            'no_daftar' => $newID,
            'jenis' => 1,
            'nisn' => $_POST['nisn'],
            'nama_santri' => $nama,
            'no_hp' => $_POST['no_hp'],
            'tempat_lahir' => ucwords($_POST['tempat_lahir']),
            'tgl_lahir' => $_POST['tgl_lahir'],
            'password' => $_POST['password'],
            'ordaa' => $_POST['ordaa'],
            'lembaga_formall' => $_POST['lembaga_formall'],
            'ket_sowan' => $sowanID,
            'ket_mukim' => $mukimID,
            'status' => 0

        ];

        $cek = rowcount($koneksi, 'santri', ['nisn' => $_POST['nisn']]);
        if ($cek == 0) {
            $exec = insert($koneksi, 'santri', $data);
            $namapendek = explode(" ", $nama);
            $pesan = [
                'pesan' => 'ok',
                'id' => $newID,
                'nisn' => $_POST['nisn'],
                'pass' => $_POST['password'],
                'nama' => $namapendek[0]
            ];
            $pesanWAadmin    = "Assalamualaikum wr wb.\n\nSantri atas nama Yth.*$_POST[nama_santri]*\n\nTelah berhasil mendaftar dengan No Pendaftaran *$newID*\n\n";
            $pesanWA    = "Assalamualaikum wr wb.\n\nKepada Yth.*$_POST[nama_santri]*\n\n Proses Pendaftaran anda  di *$setting[nama_pondok]* Telah berhasil\n\n";
            $pesanWA    .= "Lengkapi data diri anda dengan login di website : http://$_SERVER[HTTP_HOST]/ menggunakan akun : \n";
            $pesanWA    .= "Username : *$_POST[nisn]*\n";
            $pesanWA    .= "Password : *$_POST[password]*\n\n";
            $pesanWA    .= "*Detail Pendaftaran*.\n";
            $pesanWA    .= "No Pendaftaran: *$newID*\n";
            $pesanWA    .= "Nama: *$nama*\n";
            $pesanWA    .= "Tempat Lahir: *$_POST[tempat]*\n";
            $pesanWA    .= "Tanggal Lahir: *$_POST[tgl_lahir]*\n";
            $pesanWA    .= "Unit : *$_POST[ordaa]*\n";
            $pesanWA    .= "No Hp: *$_POST[nohp]*\n\n";
            $pesanWA    .= "-Konfirmasi pendaftaran pada panitia : *$setting[nolivechat]*\n\n";
            $pesanWA    .= "Salam kami, Panitia PSB ONLINE\n";
            $pesanWA    .= "*$setting[nama_pondok]*\n";


            $dataWA = [
                'api_key' => $setting['apikey'],
                'sender'  => $setting['sender'],
                'number'  => $_POST['nohp'], //MASUKAN VARIABEL $noHP disini
                'message' => $pesanWA
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://psb.lubangsa.com/send-message",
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
            $dataWAadmin = [
                'api_key' => $setting['apikey'],
                'sender'  => $setting['sender'],
                'number'  => $setting['nolivechat'],
                'message' => $pesanWAadmin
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



            echo json_encode($pesan);
        } else {
            $pesan = [
                'pesan' => 'Nisn sudah terdaftar'
            ];
            echo json_encode($pesan);
        }
    }
}
if ($pg == 'simpan2') {
    include_once 'securimage/securimage.php';
    $securimage = new Securimage();
    if ($securimage->check($_POST['kodepengaman']) == false) {
        $pesan = [
            'pesan' => 'KODE CAPTCHA SALAH'
        ];
        echo json_encode($pesan);
    } else {

        $query = "SELECT max(no_daftar) as maxKode FROM santri";
        $hasil = mysqli_query($koneksi, $query);
        $data  = mysqli_fetch_array($hasil);

        $kodedaftar = $data['maxKode'];
        $noUrut     = (int) substr($kodedaftar, 7, 3);
        $noUrut++;
        $char       = "PSB" . date('Y');
        $newID      = $char . sprintf("%03s", $noUrut);
        // === Variabel lain yang sudah ada ===
        $charso  = "Belum";
        $sowanID = $charso;
        $charsd  = "Tidak";
        $mukimID = $charsd;
        $nama    = str_replace("'", "`", $_POST['nama_santri']);

        // === Data yang akan di-insert ke database ===
        $data = [
            'no_daftar'      => $newID,      // tetap pakai kode lama
            'jenis'          => 1,
            'nisn'           => $_POST['nisn'],
            'nama_santri'    => $nama,
            'no_hp'          => $_POST['no_hp'],
            'tempat_lahir'   => ucwords($_POST['tempat_lahir']),
            'tgl_lahir'      => $_POST['tgl_lahir'],
            'password'       => $_POST['password'],
            'ordaa'          => $_POST['ordaa'],
            'lembaga_formall' => $_POST['lembaga_formall'],
            'ket_sowan'      => $sowanID,
            'ket_mukim'      => $mukimID,
            'status'         => 0
        ];

        $cek = rowcount($koneksi, 'santri', ['nisn' => $_POST['nisn']]);
        if ($cek == 0) {
            $exec = insert($koneksi, 'santri', $data);
            $namapendek = explode(" ", $nama);
            $pesan = [
                'pesan' => 'ok',
                'id' => $newID,
                'nisn' => $_POST['nisn'],
                'pass' => $_POST['password'],
                'nama' => $namapendek[0]
            ];



            echo json_encode($pesan);
        } else {
            $pesan = [
                'pesan' => 'Nisn sudah terdaftar'
            ];
            echo json_encode($pesan);
        }
    }
}
if ($pg == 'login') {
    $username = mysqli_escape_string($koneksi, $_POST['username']);
    $password = mysqli_escape_string($koneksi, $_POST['password']);
    $santriQ = mysqli_query($koneksi, "SELECT * FROM santri WHERE nisn='$username'");

    if ($username <> "" && $password <> "") {
        if (mysqli_num_rows($santriQ) == 0) {
            $data = ['pesan' => 'Maaf .. NISN Anda Belum Terdaftar!'];
            echo json_encode($data);
        } else {
            $santri = mysqli_fetch_array($santriQ);

            if (strtotime($santri['created_at']) < strtotime('-1 year')) {
                $data = ['pesan' => 'Akun Anda sudah tidak aktif karena telah dibuat lebih dari 1 tahun yang lalu.'];
                echo json_encode($data);
            } elseif ($password <> $santri['password']) {
                $data = ['pesan' => 'Password Salah !'];
                echo json_encode($data);
            } else {
                $_SESSION['id_santri'] = $santri['id_santri'];
                $data = ['pesan' => 'ok'];
                echo json_encode($data);
            }
        }
    }
}
if ($pg == 'login2') {

    $username = mysqli_escape_string($koneksi, $_POST['username']);
    $password = mysqli_escape_string($koneksi, $_POST['password']);
    $santriQ = mysqli_query($koneksi, "SELECT id_santri, no_daftar, nis, password, status FROM santri WHERE nis='$username'");
    if ($username <> "" and $password <> "") {
        if (mysqli_num_rows($santriQ) == 0) {
            $data = [
                'pesan' => 'Anda belum terdaftar silahkan Hubungi Admin!'
            ];
            echo json_encode($data);
        } else {
            $santri = mysqli_fetch_array($santriQ);
            //$ceklogin=mysqli_num_rows(mysqli_query($koneksi, "select * from login where id_santri='$santri[id_santri]'"));

            if ($password <> $santri['password']) {
                $data = [
                    'pesan' => 'Password Salah !'
                ];
                echo json_encode($data);
            } else {
                //if($ceklogin==0){
                $_SESSION['id_santri'] = $santri['id_santri'];
                mysqli_query($koneksi, "UPDATE santri set online='1' where id_santri='$santri[id_santri]'");
                $data = [
                    'pesan' => 'ok'
                ];
                echo json_encode($data);
            }
        }
    }
}
