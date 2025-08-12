<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
$id = $_SESSION['id_santri'];

if ($pg == 'ubah-pass') {
    $data = [
        'nisn' => $_POST['nisn'],
        'password' => $_POST['password']

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'simpandaftar') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'nama_santri' => str_replace("'", "`", $_POST['nama_santri']),
        'nisn' => $_POST['nisn'],
        'nis' => $_POST['nis'],
        'nik' => $_POST['nik'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tgl_lahir' => $_POST['tgl_lahir']



    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'simpandaftar') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [

        'anak_ke' => $_POST['anak_ke'],
        'saudara' => $_POST['saudara']
    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'simpandaftar') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    // $nis = str_replace("'", "`", $_POST['nis']);
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [

        'prov' => $_POST['prov'],
        'kab' => str_replace("'", "`", $_POST['kab']),
        'kec' => str_replace("'", "`", $_POST['kec']),
        'desa' => str_replace("'", "`", $_POST['desa']),
        'alamat_santri' => str_replace("'", "`", $_POST['alamat_santri'])


    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'simpandaftar') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'no_kk' => $_POST['no_kk'],
        'kepala_keluarga' => $_POST['kepala_keluarga'],
        'no_hp' => $_POST['no_hp']

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'dataakademik') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'ordaa' => $_POST['ordaa'],
        'lembaga_formall' => $_POST['lembaga_formall']



    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'dataayah') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_ayah' => str_replace("'", "`", $_POST['nama_ayah']),
        'status_ayah' => $_POST['status_ayah'],
        'nik_ayah' => $_POST['nik_ayah'],
        'tempat_lahirayah' => $_POST['tempat_lahirayah'],
        'tanggal_lahirayah' => $_POST['tanggal_lahirayah'],
        'pekerjaan_ayah' => $_POST['pekerjaan_ayah'],
        'pendidikan_ayah' => $_POST['pendidikan_ayah']

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'dataibu') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_ibu' => str_replace("'", "`", $_POST['nama_ibu']),
        'status_ibu' => $_POST['status_ibu'],
        'nik_ibu' => $_POST['nik_ibu'],
        'tempat_lahiribu' => $_POST['tempat_lahiribu'],
        'tanggal_lahiribu' => $_POST['tanggal_lahiribu'],
        'pendidikan_ibu' => $_POST['pendidikan_ibu'],
        'pekerjaan_ibu' => $_POST['pekerjaan_ibu'],


    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'datawali') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_wali' => str_replace("'", "`", $_POST['nama_wali']),
        'nik_wali' => $_POST['nik_wali'],
        'hubungan_wali' => $_POST['hubungan_wali'],
        'tempat_lahirwali' => $_POST['tempat_lahirwali'],
        'tanggal_lahirwali' => $_POST['tanggal_lahirwali'],
        'no_hp_wali' => $_POST['no_hp_wali'],

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'hapuskk') {

    $data = [

        'file_kk' => ''
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}


if ($pg == 'foto') {

    $ektensi = ['jpg', 'png', 'jpeg'];

    if ($_FILES['foto']['name'] != '') {
        $foto = $_FILES['foto']['name'];
        $temp = $_FILES['foto']['tmp_name'];
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

        if (in_array($ext, $ektensi)) {
            $id_santri = $_POST['id_santri'];

            // 🔍 Ambil nama santri dari database berdasarkan id_santri
            $query = mysqli_query($koneksi, "SELECT nama_santri FROM santri WHERE id_santri = '$id_santri'");
            $hasil = mysqli_fetch_assoc($query);
            $nama_santri = $hasil['nama_santri'];

            // 💡 Bersihkan nama santri agar aman jadi nama file
            $nama_santri_bersih = preg_replace('/[^a-zA-Z0-9-_]/', '_', strtolower($nama_santri));

            // 🏷️ Nama file akhir: nama_santri_random.ext
            $nama_file = $nama_santri_bersih . '_' . rand(100, 999) . '.' . $ext;
            $dest = 'assets/upload/foto_santri/' . $nama_file;

            // 🚀 Upload foto
            $upload = move_uploaded_file($temp, '../../' . $dest);
            if ($upload) {
                $data2 = [
                    'foto' => $_FILES['foto'], // nama asli file upload
                    'foto' => $dest                         // path penyimpanan file
                ];
                update($koneksi, 'santri', $data2, ['id_santri' => $id_santri]);
            } else {
                echo "Gagal upload foto.";
            }
        } else {
            echo "Ekstensi file tidak didukung.";
        }
    }
} else {
    echo "Gagal menyimpan";
}



if ($pg == 'ubah') {
    $ektensi = ['jpg', 'jpeg', 'png'];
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
   

} else {
    echo "Gagal menyimpan";
}


// if ($pg == 'ubah') {
//     $ektensi = ['jpg', 'jpeg', 'png', 'pdf'];
//     if ($_FILES['file_kk']['name'] <> '') {
//         $file_kk = $_FILES['file_kk']['name'];
//         $temp = $_FILES['file_kk']['tmp_name'];
//         $ext = explode('.', $file_kk);
//         $ext = end($ext);
//         if (in_array($ext, $ektensi)) {
//             $dest = 'assets/upload/kk/kk' . rand(1, 1000) . '.' . $ext;
//             $upload = move_uploaded_file($temp, '../../' . $dest);
//             if ($upload) {
//                 $data = [
//                     'file_kk' => $dest
//                 ];
//                 $id_santri = $_POST['id_santri'];
//                 $exec = update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
//             } else {
//                 echo "gagal";
//             }
//         }
//     }
//     if ($_FILES['file_ijazah']['name'] <> '') {
//         $file_ijazah = $_FILES['file_ijazah']['name'];
//         $temp = $_FILES['file_ijazah']['tmp_name'];
//         $ext = explode('.', $file_ijazah);
//         $ext = end($ext);
//         if (in_array($ext, $ektensi)) {
//             $dest = 'assets/upload/ijazah/ijazah' . rand(1, 1000) . '.' . $ext;
//             $upload = move_uploaded_file($temp, '../../' . $dest);
//             if ($upload) {
//                 $data = [
//                     'file_ijazah' => $dest
//                 ];
//                 $id_santri = $_POST['id_santri'];
//                 $exec = update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
//             } else {
//                 echo "gagal";
//             }
//         }
//     }

//     if ($_FILES['file_ktp']['name'] <> '') {
//         $file_ktp = $_FILES['file_ktp']['name'];
//         $temp = $_FILES['file_ktp']['tmp_name'];
//         $ext = explode('.', $file_ktp);
//         $ext = end($ext);
//         if (in_array($ext, $ektensi)) {
//             $dest = 'assets/upload/ijazah/ktp' . rand(1, 1000) . '.' . $ext;
//             $upload = move_uploaded_file($temp, '../../' . $dest);
//             if ($upload) {
//                 $data = [
//                     'file_ktp' => $dest
//                 ];
//                 $id_santri = $_POST['id_santri'];
//                 $exec = update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
//             } else {
//                 echo "gagal";
//             }
//         }
//     }
// } else {
//     echo "Gagal menyimpan";
// }
if ($pg == 'batalkk') {

    $data = [

        'file_kk' => $_POST['file_kk'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'hapus_akta') {

    $data = [

        'file_akte' => $_POST['file_akte'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'hapus_ijazah') {

    $data = [

        'file_ijazah' => $_POST['file_ijazah'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'hapus_kip') {

    $data = [

        'file_kip' => $_POST['file_kip'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'hapus_ktp') {

    $data = [

        'file_ktp' => $_POST['file_ktp'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
