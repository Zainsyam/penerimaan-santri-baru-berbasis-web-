<?php
require "../config/database.php";
require "../config/function.php";
require "../config/functions.crud.php";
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
        $noUrut = (int) substr($kodedaftar, 8, 3);
        $noUrut++;
        $char = "PSB" . date('Y');
        $newID = $char . sprintf("%03s", $noUrut);
        $nama = mysqli_escape_string($koneksi, ucwords(strtolower($_POST['nama_santri'])));
        $data = [
            'no_daftar' => $newID,
            'jenis' => $_POST['jenis'],
            'nisn' => $_POST['nisn'],
            'nama_santri' => $nama,
            'tempat_lahir' => ucwords($_POST['tempat']),
            'tgl_lahir' => $_POST['tgllahir'],
            'password' => $_POST['password'],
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
        $noUrut = (int) substr($kodedaftar, 8, 3);
        $noUrut++;
        $char = "PSB" . date('Y');
        $newID = $char . sprintf("%03s", $noUrut);
        $nama = mysqli_escape_string($koneksi, ucwords(strtolower($_POST['nama_santri'])));
        $data = [
            'no_daftar' => $newID,
            'jenis' => $_POST['jenis'],
            'nisn' => $_POST['nisn'],
            'nama_santri' => $nama,
            'tempat_lahir' => ucwords($_POST['tempat']),
            'tgl_lahir' => $_POST['tgllahir'],
            'password' => $_POST['password'],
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
    $santriQ = mysqli_query($koneksi, "SELECT * FROM santri WHERE no_santri='$username'");
    if ($username <> "" and $password <> "") {
        if (mysqli_num_rows($santriQ) == 0) {
            $data = [
                'pesan' => 'Anda belum terdaftar silahkan Hubungi Operator Sekolah!'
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
