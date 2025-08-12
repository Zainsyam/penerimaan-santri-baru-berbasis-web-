<?php
require "../../config/database.php";
require "../../config/function.php";
require "../../config/functions.crud.php";
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'aktif') {
    $psb = $_POST['psb'];
    update($koneksi, 'setting', ['psb' => 1], ['psb' => $psb]);
}
if ($pg == 'tutup') {
    $psb = $_POST['psb'];
    update($koneksi, 'setting', ['psb' => 0], ['psb' => $psb]);
}
if ($pg == 'psbon') {

    $data = [
        'psb' => 1
    ];
    $where = [
        'id_setting' => 1
    ];
    update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}
if ($pg == 'psb1') {
    $data = [
        'psb' => $_POST['psb']

    ];
    $where = [
        'id_setting' => 1

    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}



if ($pg == 'ubahpsb') {
    $data = [

        'psb' => $_POST['psb'],

    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);
}
if ($pg == 'live') {
    $data = [


        'klikchat' => $_POST['klikchat'],
        'livechat' => $_POST['livechat'],
        'nolivechat' => $_POST['nolivechat'],
        'apikey' => $_POST['apikey'],
        'sender' => $_POST['sender'],
        'server' => $_POST['server'],

    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);
}
if ($pg == 'jadwal') {
    $data = [


        'tgl_pengumuman' => $_POST['tgl_pengumuman'],
        'tgl_tutup' => $_POST['tgl_tutup'],
        'tahun_pelajaran' => $_POST['tahun_pelajaran'],


    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);
}
if ($pg == 'jadwal1') {
    $data = [


        'tgl_pengumuman' => $_POST['tgl_pengumuman1'],
        'tgl_tutup' => $_POST['tgl_tutup1'],
        'tahun_pelajaran' => $_POST['tahun_pelajaran1'],


    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);
}
if ($pg == 'ubah') {
    if ($_POST['password'] <> "") {
        $data = [

            'psb' => $_POST['psb'],
            'inputbayar' => $_POST['xbayar'],
            'brosur' => $_POST['brosur'],
            '_kop' => $_POST['_kop'],

        ];
    } else {
        $data = [
            'psb' => $_POST['psb'],
            'inputbayar' => $_POST['xbayar'],
            'brosur' => $_POST['brosur'],
            '_kop' => $_POST['_kop']
        ];
    }
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);
    if ($exec) {
        $ektensi = ['jpg', 'png'];
        if ($_FILES['logo']['name'] <> '') {
            $logo = $_FILES['logo']['name'];
            $temp = $_FILES['logo']['tmp_name'];
            $ext = explode('.', $logo);
            $ext = end($ext);
            if (in_array($ext, $ektensi)) {
                $dest = 'views/img/logo/logo' . rand(1, 1000) . '.' . $ext;
                $upload = move_uploaded_file($temp, '../../' . $dest);
                if ($upload) {
                    $data2 = [
                        'logo' => $dest
                    ];
                    $exec = update($koneksi, 'setting', $data2, $where);
                } else {
                    echo "gagal";
                }
            }
        }
        if ($_FILES['kop']['name'] <> '') {
            $kop = $_FILES['kop']['name'];
            $temp = $_FILES['kop']['tmp_name'];
            $ext = explode('.', $kop);
            $ext = end($ext);
            if (in_array($ext, $ektensi)) {
                $dest = 'views/img/kop/kop'  . rand(1, 1000) . '.' . $ext;
                $upload = move_uploaded_file($temp, '../../' . $dest);
                if ($upload) {
                    $data2 = [
                        'kop' => $dest
                    ];
                    $exec = update($koneksi, 'setting', $data2, $where);
                } else {
                    echo "gagal";
                }
            }
        }
        if ($_FILES['kop_surat']['name'] <> '') {
            $kop_surat = $_FILES['kop_surat']['name'];
            $temp = $_FILES['kop_surat']['tmp_name'];
            $ext = explode('.', $kop_surat);
            $ext = end($ext);
            if (in_array($ext, $ektensi)) {
                $dest = 'views/img/kop/kop_surat'  . rand(1, 1000) . '.' . $ext;
                $upload = move_uploaded_file($temp, '../../' . $dest);
                if ($upload) {
                    $data2 = [
                        'kop_surat' => $dest
                    ];
                    $exec = update($koneksi, 'setting', $data2, $where);
                } else {
                    echo "gagal";
                }
            }
        }
        if ($_FILES['logo_psb']['name'] <> '') {
            $logo_psb = $_FILES['logo_psb']['name'];
            $temp = $_FILES['logo_psb']['tmp_name'];
            $ext = explode('.', $logo_psb);
            $ext = end($ext);
            if (in_array($ext, $ektensi)) {
                $dest = 'views/img/logo/logo_psb' . rand(1, 1000) . '.' . $ext;
                $upload = move_uploaded_file($temp, '../../' . $dest);
                if ($upload) {
                    $data2 = [
                        'logo_psb' => $dest
                    ];
                    $exec = update($koneksi, 'setting', $data2, $where);
                } else {
                    echo "gagal";
                }
            }
        }
        // if ($_FILES['ttd']['name'] <> '') {
        //     $logo = $_FILES['ttd']['name'];
        //     $temp = $_FILES['ttd']['tmp_name'];
        //     $ext = explode('.', $logo);
        //     $ext = end($ext);
        //     if (in_array($ext, $ektensi)) {
        //         $dest = 'dist/img/ttd' . '.' . $ext;
        //         $upload = move_uploaded_file($temp, '../' . $dest);
        //     }
        // }
    } else {
        echo "Gagal menyimpan";
    }
}
if ($pg == 'profile') {
    $nama = str_replace("'", "`", $_POST['nama']);
    $data = [

        'nsm' => $_POST['nsm'],
        'npsn' => $_POST['npsn'],
        'jenjang' => $_POST['jenjang'],
        'nama_pondok' => ucwords(strtoupper($nama)),
        'status' => $_POST['status'],
        'lembaga' => $_POST['lembaga'],
    ];
    $where = [
        'id_setting' => 1

    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}
if ($pg == 'alamat') {
    $data = [
        'alamat' => $_POST['alamat'],
        'provinsi' => $_POST['provinsi'],
        'kab' => $_POST['kab'],
        'kec' => $_POST['kec'],

    ];
    $where = [
        'id_setting' => 1

    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}
if ($pg == 'kontak') {
    $data = [
        'no_telp' => $_POST['no_telp'],
        'email' => $_POST['email'],
        'web' => $_POST['web'],

    ];
    $where = [
        'id_setting' => 1

    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}
if ($pg == 'pengasuh') {
    $data = [
        'pengasuh' => $_POST['pengasuh'],
        'nip' => $_POST['nip'],


    ];
    $where = [
        'id_setting' => 1

    ];
    $exec = update($koneksi, 'setting', $data, $where);
    echo mysqli_error($koneksi);

    echo "Terimakasih";
}
if ($pg == 'infobayar') {
    $data = [
        'infobayar' => $_POST['info']
    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);

    if ($exec) {
        echo "ok";
    } else {
        echo "Gagal menyimpan";
    }
}
if ($pg == 'aktifpsb') {
    $data = [
        'tgl_pengumuman' => $_POST['tgl_pengumuman']

    ];
    $where = [
        'id_setting' => 1
    ];
    $exec = update($koneksi, 'setting', $data, $where);

    if ($exec) {
        echo "ok";
    } else {
        echo "Gagal menyimpan";
    }
}
if ($pg == 'tampil') {
    $data = [
        'nis' => $_POST['nis'],
        'nisn' => $_POST['nisn'],
        'nik' => $_POST['nik'],
        'no_kk' => $_POST['no_kk'],
        'no_kip' => $_POST['no_kip'],
        'no_hp' => $_POST['no_hp'],
        'kewarganegaraan' => $_POST['kewarganegaraan'],
        'anak_ke' => $_POST['anak_ke'],
        'saudara' => $_POST['saudara'],
        'status_tinggal' => $_POST['status_tinggal'],
        'nama_ayah' => $_POST['nama_ayah'],
        'status_ayah' => $_POST['status_ayah'],
        'nik_ayah' => $_POST['nik_ayah'],
        'pendidikan_ayah' => $_POST['pendidikan_ayah'],
        'penghasilan_ayah' => $_POST['penghasilan_ayah'],
        'nama_ibu' => $_POST['nama_ibu'],
        'nik_ibu' => $_POST['nik_ibu'],
        'pendidikan_ibu' => $_POST['pendidikan_ibu'],
        'penghasilan_ibu' => $_POST['penghasilan_ibu'],
        'status_ibu' => $_POST['status_ibu']


    ];
    $where = [
        'id' => 1
    ];
    $exec = update($koneksi, 'tampil', $data, $where);

    if ($exec) {
        echo "ok";
    } else {
        echo "Gagal menyimpan";
    }
}
