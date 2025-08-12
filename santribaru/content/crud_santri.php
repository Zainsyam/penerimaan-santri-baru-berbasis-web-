<?php
require("../../config/excel_reader.php");
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
session_start();
if (!isset($_SESSION['id_santri'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'hapussantricheck') {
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
        $status = $_POST['status'];
        $jenis = $_POST['jenis'];
        $tahun_lulus = $_POST['tahun_lulus'];
        $query = mysqli_query($koneksi, "UPDATE santri SET no_daftar='$no_daftar' WHERE id_santri in (" . $for_query . ")");
        $query = mysqli_query($koneksi, "UPDATE santri SET status='$status' WHERE id_santri in (" . $for_query . ")");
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
        'alamat_santri' => $_POST['alamat_santri'],
        'nisn' => $_POST['nisn'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tgl_lahir' => $_POST['tgl_lahir'],
        'nama_santri' => ucwords(strtoupper($nama_santri)),
        'asal_pondok' => $_POST['asal_pondok'],
        'status'         => 1,


    ];
    $exec = insert($koneksi, 'santri', $data);
    echo mysqli_error($koneksi);
}
if ($pg == 'mutasikeluar') {
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'nama_santri' => ucwords(strtoupper($nama_santri)),
        'pondok_mutasi' => $_POST['pondok_mutasi'],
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
if ($pg == 'ubahcepat') {
    $nama = str_replace("'", "`", $_POST['nama']);
    $data = [
        'nis'              => $_POST['nis'],
        'nisn'              => $_POST['nisn'],
        'nik'               => $_POST['nik'],
        'no_kk'             => $_POST['nokk'],
        'nama'              => mysqli_escape_string($koneksi, $_POST['nama']),
        'tempat_lahir'      => mysqli_escape_string($koneksi, $_POST['tempat']),
        'tgl_lahir'         => $_POST['tgllahir'],
        'npsn_asal'      => $_POST['npsn_asal'],
        'anak_ke'           => $_POST['anakke'],
        'saudara'           => $_POST['saudara'],
        'paud'            => $_POST['paud'],
        'tk'             => $_POST['tk'],
        'status_keluarga'   => $_POST['statuskeluarga'],
        'agama'              => $_POST['agama'],
        'no_kip'              => $_POST['kip'],
        'kelas'              => $_POST['kelas'],
        'alamat'            => mysqli_escape_string($koneksi, $_POST['alamat']),
        'rt'                => $_POST['rt'],
        'rw'                => $_POST['rw'],
        'desa'              => mysqli_escape_string($koneksi, $_POST['desa']),
        'kecamatan'         => mysqli_escape_string($koneksi, $_POST['kecamatan']),
        'kota'              => mysqli_escape_string($koneksi, $_POST['kota']),
        'provinsi'          => mysqli_escape_string($koneksi, $_POST['provinsi']),
        'kode_pos'          => $_POST['kodepos'],
        'tinggal'           => $_POST['tinggal'],
        'jarak'             => $_POST['jarak'],
        'waktu'             => $_POST['waktu'],
        'transportasi'      => $_POST['transportasi'],
        'nik_ayah'            => $_POST['nikayah'],
        'status_ayah'            => $_POST['status_ayah'],
        'ststus_ibu'            => $_POST['ststus_ibu'],
        'nama_ayah'           => mysqli_escape_string($koneksi, $_POST['namaayah']),
        'tahun_ayah'         => mysqli_escape_string($koneksi, $_POST['tahunayah']),

        'pendidikan_ayah'     => $_POST['pendidikan_ayah'],
        'pekerjaan_ayah'      => $_POST['pekerjaan_ayah'],
        'penghasilan_ayah'    => $_POST['penghasilan_ayah'],
        'no_hp_ayah'          => $_POST['nohpayah'],
        'nik_ibu'             => $_POST['nikibu'],
        'nama_ibu'            => mysqli_escape_string($koneksi, $_POST['namaibu']),
        'tahun_ibu'          => mysqli_escape_string($koneksi, $_POST['tahunibu']),

        'pendidikan_ibu'      => $_POST['pendidikan_ibu'],
        'pekerjaan_ibu'       => $_POST['pekerjaan_ibu'],
        'penghasilan_ibu'     => $_POST['penghasilan_ibu'],
        'no_hp_ibu'           => $_POST['nohpibu'],
    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'tambah') {
    $nama = str_replace("'", "`", $_POST['nama']);
    $data = [

        'nisn' => $_POST['nisn'],
        'nama_santri' => ucwords(strtolower($nama)),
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
if ($pg == 'simpan') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $email = str_replace("'", "`", $_POST['email']);
    $nama_santri = str_replace("'", "`", $_POST['nama_santri']);
    $data = [
        'nama_santri' => $_POST['nama_santri'],
        'warga_santri' => $_POST['warga_santri'],
        'nisn' => $_POST['nisn'],
        'nis' => $_POST['nis'],
        'nik' => $_POST['nik'],
        'tempat_lahir' => $_POST['tempat_lahir'],
        'tgl_lahir' => $_POST['tgl_lahir'],
        'jk' => $_POST['jk'],
        'asal_pondok' => $_POST['asal_pondok'],
        'anak_ke' => $_POST['anak_ke'],
        'saudara' => $_POST['saudara'],
        'agama' => $_POST['agama'],
        'cita' => $_POST['cita'],
        'no_hp' => $_POST['no_hp'],
        'email' => $_POST['email'],
        'hobi' => $_POST['hobi'],

        'prov' => $_POST['prov'],
        'kab' => $_POST['kab'],
        'kec' => $_POST['kec'],
        'desa' => $_POST['desa'],
        'alamat_santri' => $_POST['alamat_santri'],
        'kordinat' => $_POST['kordinat'],
        'kodepos_santri' => $_POST['kodepos_santri'],
        'transportasi' => $_POST['transportasi'],
        'jarak' => $_POST['jarak'],
        'waktu' => $_POST['waktu'],
        'biaya_pondok' => $_POST['biaya_pondok'],
        'golongandarah' => $_POST['golongandarah'],
        'penyakit' => $_POST['penyakit'],
        'keb_khusus' => $_POST['keb_khusus'],
        'keb_disabilitas' => $_POST['keb_disabilitas'],
        'tk' => $_POST['tk'],
        'paud' => $_POST['paud'],
        'hepatitis' => $_POST['hepatitis'],
        'polio' => $_POST['polio'],
        'bcg' => $_POST['bcg'],
        'campak' => $_POST['campak'],
        'dpt' => $_POST['dpt'],
        'covid' => $_POST['covid'],
        'no_kip' => $_POST['no_kip'],
        'no_kks' => $_POST['no_kks'],
        'no_pkh' => $_POST['no_pkh'],
        'no_kk' => $_POST['no_kk'],
        'kepala_keluarga' => $_POST['kepala_keluarga']

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'dataayah') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_ayah' => $_POST['nama_ayah'],
        'status_ayah' => $_POST['status_ayah'],
        'warga_ayah' => $_POST['warga_ayah'],
        'nik_ayah' => $_POST['nik_ayah'],
        'tempat_lahir_ayah' => $_POST['tempat_lahir_ayah'],
        'tgl_lahir_ayah' => $_POST['tgl_lahir_ayah'],
        'pendidikan_ayah' => $_POST['pendidikan_ayah'],
        'pekerjaan_ayah' => $_POST['pekerjaan_ayah'],
        'penghasilan_ayah' => $_POST['penghasilan_ayah'],
        'no_hp_ayah' => $_POST['no_hp_ayah'],
        'domisili_ayah' => $_POST['domisili_ayah'],
        'status_tmp_tinggal_ayah' => $_POST['status_tmp_tinggal_ayah'],
        'prov_ayah' => $_POST['prov_ayah'],
        'kab_ayah' => $_POST['kab_ayah'],
        'kec_ayah' => $_POST['kec_ayah'],
        'desa_ayah' => $_POST['desa_ayah'],
        'alamat_ayah' => $_POST['alamat_ayah'],
        'kodepos_ayah' => $_POST['kodepos_ayah']


    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'dataibu') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_ibu' => $_POST['nama_ibu'],
        'status_ibu' => $_POST['status_ibu'],
        'warga_ibu' => $_POST['warga_ibu'],
        'nik_ibu' => $_POST['nik_ibu'],
        'tempat_lahir_ibu' => $_POST['tempat_lahir_ibu'],
        'tgl_lahir_ibu' => $_POST['tgl_lahir_ibu'],
        'pendidikan_ibu' => $_POST['pendidikan_ibu'],
        'pekerjaan_ibu' => $_POST['pekerjaan_ibu'],
        'penghasilan_ibu' => $_POST['penghasilan_ibu'],
        'no_hp_ibu' => $_POST['no_hp_ibu'],
        'status_tinggal_ibu' => $_POST['status_tinggal_ibu'],
        'domisili_ibu' => $_POST['domisili_ibu'],
        'status_tmp_tinggal_ibu' => $_POST['status_tmp_tinggal_ibu'],
        'prov_ibu' => $_POST['prov_ibu'],
        'kab_ibu' => $_POST['kab_ibu'],
        'kec_ibu' => $_POST['kec_ibu'],
        'desa_ibu' => $_POST['desa_ibu'],
        'alamat_ibu' => $_POST['alamat_ibu'],
        'kodepos_ibu' => $_POST['kodepos_ibu']


    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}

if ($pg == 'datawali') {
    $status = (isset($_POST['status'])) ? 1 : 0;
    $data = [
        'nama_wali' => $_POST['nama_wali'],
        'status_wali' => $_POST['status_wali'],
        'warga_wali' => $_POST['warga_wali'],
        'nik_wali' => $_POST['nik_wali'],
        'tempat_lahir_wali' => $_POST['tempat_lahir_wali'],
        'tgl_lahir_wali' => $_POST['tgl_lahir_wali'],
        'pendidikan_wali' => $_POST['pendidikan_wali'],
        'pekerjaan_wali' => $_POST['pekerjaan_wali'],
        'penghasilan_wali' => $_POST['penghasilan_wali'],
        'no_hp_wali' => $_POST['no_hp_wali'],
        'domisili_wali' => $_POST['domisili_wali'],
        'prov_wali' => $_POST['prov_wali'],
        'kab_wali' => $_POST['kab_wali'],
        'kec_wali' => $_POST['kec_wali'],
        'desa_wali' => $_POST['desa_wali'],
        'alamat_wali' => $_POST['alamat_wali'],
        'kodepos_wali' => $_POST['kodepos_wali']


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
if ($pg == 'ubah-pass') {
    $data = [
        'nisn' => $_POST['nisn'],
        'password' => $_POST['password']

    ];
    $id_santri = $_POST['id_santri'];
    update($koneksi, 'santri', $data, ['id_santri' => $id_santri]);
}
if ($pg == 'foto') {

    $ektensi = ['jpg', 'png', 'jpeg'];
    if ($_FILES['foto']['name'] <> '') {
        $foto = $_FILES['foto']['name'];
        $temp = $_FILES['foto']['tmp_name'];
        $ext = explode('.', $foto);
        $ext = end($ext);
        if (in_array($ext, $ektensi)) {
            $dest = 'assets/upload/foto_santri/santri' . rand(1, 1000) . '.' . $ext;
            $upload = move_uploaded_file($temp, '../../' . $dest);
            if ($upload) {
                $data2 = [
                    'foto'              => $_POST['foto'],
                    'foto' => $dest
                ];
                $id_santri = $_POST['id_santri'];
                update($koneksi, 'santri', $data2, ['id_santri' => $id_santri]);
            } else {
                echo "gagal";
            }
        }
    }
} else {
    echo "Gagal menyimpan";
}
