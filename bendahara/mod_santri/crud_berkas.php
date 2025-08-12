<?php
require("../../config/excel_reader.php");
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $ektensi = ['jpg', 'jpeg', 'png', 'pdf'];
    $id_santri = $_POST['id_santri'];

    // Ambil nama santri dari database
    $q = mysqli_query($koneksi, "SELECT nama_santri FROM santri WHERE id_santri = '$id_santri'");
    $d = mysqli_fetch_assoc($q);
    $nama_santri = preg_replace('/[^a-zA-Z0-9-_]/', '_', strtolower($d['nama_santri']));

    // Fungsi bantu untuk upload
    function uploadFile($input_name, $folder, $prefix, $nama_santri, $ektensi, $koneksi, $id_santri)
    {
        if ($_FILES[$input_name]['name'] != '') {
            $file = $_FILES[$input_name]['name'];
            $temp = $_FILES[$input_name]['tmp_name'];
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if (in_array($ext, $ektensi)) {
                $nama_file = $prefix . '_' . $nama_santri . '_' . rand(100, 999) . '.' . $ext;
                $dest = 'assets/upload/' . $folder . '/' . $nama_file;

                $upload = move_uploaded_file($temp, '../../' . $dest);
                if ($upload) {
                    $data = [
                        $input_name => $dest
                    ];
                    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
                } else {
                    echo "Gagal upload $input_name";
                }
            } else {
                echo "Ekstensi file $input_name tidak didukung.";
            }
        }
    }

    // Proses masing-masing file
    uploadFile('file_kk', 'kk', 'kk', $nama_santri, $ektensi, $koneksi, $id_santri);
    uploadFile('file_ijazah', 'ijazah', 'ijazah', $nama_santri, $ektensi, $koneksi, $id_santri);
    uploadFile('file_ktp', 'ijazah', 'ktp', $nama_santri, $ektensi, $koneksi, $id_santri); // folder ijazah atau mau ganti ke folder 'ktp'?

} else {
    echo "Gagal menyimpan";
}


if ($pg == 'update') {
    $directory = '../../upload';
    $url  = 'https://data.ma.nwkaltara.web.id/update.zip';
    $file_name = 'updatebaru';
    $path = $directory . $file_name;
    $fp = fopen($path, 'w');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_FILE, $fp);
    $data = curl_exec($ch);
    $zip = new ZipArchive;
    if ($zip->open($path)) {
        $zip->extractTo($directory);
        $zip->close();
    }
    if ($data) {
        echo 'File backup sudah di instal';
    } else {
        echo 'Yah... Gagal Mengambil File';
    }
    curl_close($ch);
    fclose($fp);
}
