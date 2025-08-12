<?php
require("../../config/excel_reader.php");
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'hapusantricheck') {
    $kode = $_POST['kode'];
    $query = mysqli_query($koneksi, "DELETE from santri where id_santri in (" . $kode . ")");

    if ($query) {
        echo 1;
    } else {
        echo 0;
    }
}
if ($pg == 'luluskan') {
    $for_query = '';
    if (!empty($_POST["kode"])) {
        foreach ($_POST["kode"] as $kode) {
            $for_query .= $kode . ', ';
        }
        $for_query = substr($for_query, 0, -2);
        $no_daftar = $_POST['no_daftar'];
        $kelas = $_POST['kelas'];
        $status = $_POST['status'];
        $jenis = $_POST['jenis'];
        $tahun_lulus = $_POST['tahun_lulus'];
        $query = mysqli_query($koneksi, "UPDATE santri SET no_daftar='$no_daftar' WHERE id_santri in (" . $for_query . ")");
        $query = mysqli_query($koneksi, "UPDATE santri SET status='$status' WHERE id_santri in (" . $for_query . ")");
        $query = mysqli_query($koneksi, "UPDATE santri SET kelas='$kelas' WHERE id_santri in (" . $for_query . ")");
        $query = mysqli_query($koneksi, "UPDATE santri SET jenis='$jenis' WHERE id_santri in (" . $for_query . ")");
        $query = mysqli_query($koneksi, "UPDATE santri SET tahun_lulus='$tahun_lulus' WHERE id_santri in (" . $for_query . ")");
    }

    if (mysqli_query($koneksi, $query)) {

        echo 1;
    } else {
        echo 0;
    }
}

if ($pg == 'ubah') {
    $data = [
        'nama_santri' => $_POST['nama'],
        'alamat' => $_POST['alamat']
    ];
    $npsn = $_POST['npsn'];
    $exec = update($koneksi, 'santri', $data, ['npsn' => $npsn]);
    echo $exec;
}



if ($pg == 'hapus') {
    $id_santri = $_POST['id_santri'];
    delete($koneksi, 'santri', ['id_santri' => $id_santri]);
}
if ($pg == 'hapusall') {

    delete($koneksi, 'santri');
}

if ($pg == 'tidaklulus') {

    $id = $_POST['id'];
    update($koneksi, 'santri', ['keterangan' => 0], ['id' => $id]);
}

if ($pg == 'upload') {
    $id = $_POST['id'];
    update($koneksi, 'santri', ['keterangan' => 1], ['id' => $id]);
}
if ($pg == 'mutasimasuk') {
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'jenis' => $_POST['jenis'],
        'surat_masuk' => $_POST['surat_masuk'],
        'tgl_mutasi' => $_POST['tgl_mutasi'],
        'alamat_santri' => $_POST['alamat_santri'],
        'nisn' => $_POST['nisn'],
        'kelas' => $_POST['kelas'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tgl_lahir' => $_POST['tgl_lahir'],
        'nama_santri' => ucwords(strtoupper($nama_santri)),
        'asal_sekolah' => $_POST['asal_sekolah'],
        'status'         => 1,


    ];
    $exec = insert($koneksi, 'santri', $data);
    echo mysqli_error($koneksi);
}
if ($pg == 'mutasikeluar') {
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'nama_santri' => ucwords(strtoupper($nama_santri)),
        'sekolah_mutasi' => $_POST['sekolah_mutasi'],
        'alasan_mutasi' => $_POST['alasan_mutasi'],
        'kelasmutasi' => $_POST['kelasmutasi'],
        'surat_masuk' => $_POST['surat_masuk'],
        'tgl_mutasi' => $_POST['tgl_mutasi'],
        'status'         => 2,
        'kelas'         => ''

    ];
    $nama_santri = $_POST['nama_santri'];
    update($koneksi, 'santri', $data, ['nama_santri' => $nama_santri]);
}
if ($pg == 'batalmutasi') {

    $data = [
        'status' => 1,

    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'kelasku') {
    $for_query = '';
    if (!empty($_POST["kode"])) {
        foreach ($_POST["kode"] as $kode) {
            $for_query .= $kode . ', ';
        }
        $for_query = substr($for_query, 0, -2);
        $kelas = $_POST['kelas'];
        $query = mysqli_query($koneksi, "UPDATE santri SET kelas='$kelas' WHERE id_santri in (" . $for_query . ")");
    }

    if (mysqli_query($koneksi, $query)) {

        echo 1;
    } else {
        echo 0;
    }
}
if ($pg == 'lulus') {

    $data = [
        'tahun_lulus' => $_POST['tahun_lulus'],
        'status' => 2,
        'kelas' => 0
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'batallulus') {

    $data = [
        'status' => 1,
        'kelas' => '',
        'tahun_lulus' => ''
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'no_ijazah') {

    $data = [
        'no_ijazahalumni' => $_POST['no_ijazahalumni'],
    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    update($koneksi, 'santri', $data, $where);
}
if ($pg == 'tambah') {

    $data = [

        'nisn' => $_POST['nisn'],
        'nama' => $_POST['nama'],
        'kelas' => $_POST['kelas'],
        'jurusan' => $_POST['jurusan'],
        'password' => $_POST['password'],
        'status' => '1',


    ];
    $exec = insert($koneksi, 'santri', $data);
    echo mysqli_error($koneksi);
}

if ($pg == 'hapusalumni') {
    $where = [
        'status' => 3,
    ];

    delete($koneksi, 'santri', $where);
}

if ($pg == 'konfirmasi') {
    $data = [
        'status' => 1,

    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    delete($koneksi, 'santri', $data, $where);
}
if ($pg == 'konfirmasi2') {
    $data = [
        'status' => 2,

    ];
    $where = [
        'id_santri' => $_POST['id_santri']
    ];
    delete($koneksi, 'santri', $data, $where);
}
if ($pg == 'konfirmasi3') {
    $data = [
        'status' => 2,
        'kelas' => 0
    ];
    $where = [
        'kelas' => 12

    ];


    update($koneksi, 'santri', $data, $where, ['id_santri' => $id_santri]);
}
if ($pg == 'ubahkelas') {
    $data = [
        'kelasall' => $_POST['kelasall'],

    ];
    $id_santri = $_POST['id_santri'];
    $exec = update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
    echo $exec;
}

if ($pg == 'tidakaktif') {
    $data = [

        'aktif'         => 0
    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'aktif') {
    $data = [

        'aktif'         => 1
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
if ($pg == 'simpan') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'nama_santri' => str_replace("'", "`", $_POST['nama_santri']),
        'nisn' => $_POST['nisn'],
        'nis' => $_POST['nis'],
        'nik' => $_POST['nik'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tgl_lahir' => $_POST['tgl_lahir'],
        'anak_ke' => $_POST['anak_ke'],
        'saudara' => $_POST['saudara'],
        'prov' => $_POST['prov'],
        'kab' => str_replace("'", "`", $_POST['kab']),
        'kec' => str_replace("'", "`", $_POST['kec']),
        'desa' => str_replace("'", "`", $_POST['desa']),
        'alamat_santri' => str_replace("'", "`", $_POST['alamat_santri']),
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
        'lembaga_formall' => $_POST['lembaga_formall'],
        'ordaa' => $_POST['ordaa'],

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'validasi') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $id_santri = $_POST['id_santri'];
    // === Tambahan baru untuk generate NIS angka ===
    $result    = mysqli_query($koneksi, "SELECT MAX(nis) AS max_nis FROM santri");
    $row       = mysqli_fetch_assoc($result);
    $last_nis  = $row['max_nis'];
    $next_nis  = $last_nis ? $last_nis + 1 : 1001; // jika belum ada data, mulai dari 1001
    $data = [
        'nis'            => $next_nis,   // <-- Tambahan field NIS
        'seragam_hadiran' => $_POST['seragam_hadiran'],
        'seragam_olahraga' => $_POST['seragam_olahraga'],
        'ket_seragam' => $_POST['ket_seragam'],
        'ket_sowan' => $_POST['ket_sowan'],
        'ket_mukim' => $_POST['ket_mukim'],
        'blok_santri' => $_POST['blok_santri'],
        'no_blok' => $_POST['no_blok']
    ];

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
