<?php
// Fungsi untuk menampilkan tanggal format Indonesia: d nama_bulan Y
function tanggal_indonesia($tanggal)
{
    $bulan = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );
    $exp = explode('-', $tanggal);
    if (count($exp) == 3) {
        $d = ltrim($exp[2], '0');
        $m = (int)$exp[1];
        $y = $exp[0];
        return $d . ' ' . $bulan[$m] . ' ' . $y;
    }
    return $tanggal;
}

session_start();
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");

// Periksa apakah user sudah login
if (!isset($_SESSION['id_santri'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
$user = fetch($koneksi, 'santri', ['id_santri' => $_SESSION['id_santri']]);
// Ambil data santri berdasarkan ID yang didekripsi dari URL
$santri = fetch($koneksi, 'santri', ['id_santri' => dekripsi($_GET['id'])]);
$santri = fetch($koneksi, 'santri', ['id_santri' => dekripsi($_GET['id'])]);

// Data yang diperlukan
$tgl_lahirsantri = $santri['tgl_lahir'];
$tgl_lahirayah = $santri['tanggal_lahirayah'];
$tgl_lahiribu = $santri['tanggal_lahiribu'];
$tgl_lahirwali = $santri['tanggal_lahirwali'];
$formal = $santri['lembaga_formall'];

// Generate checkbox Lembaga Formal sesuai pilihan santri
$opsi_lembaga = [
    'MI Annuqayah',
    'MTs 1 Annuqayah',
    'MTs 2 Annuqayah',
    'MA 1 Annuqayah',
    'MA 2 Annuqayah',
    'MAT Annuqayah',
    'SMA Annuqayah',
    'SMK Annuqayah',
    'Universitas Annuqayah',
];
$html_lembaga = '';
foreach ($opsi_lembaga as $o) {
    $checked = (strtolower(trim($formal)) == strtolower(trim($o))) ? 'checked' : '';
    $html_lembaga .= '<span><input type="checkbox" style="width:16px; height:16px; vertical-align:middle;" ' . $checked . '> ' . htmlspecialchars($o) . '</span> ';
}

// COVER PAGE (Halaman 1)
$cek_kk = !empty($santri['file_kk']) ? 'checked' : '';
$cek_bayar = 'unchecked';
$q_bayar = mysqli_query($koneksi, "SELECT * FROM bayar WHERE id_santri='" . $santri['id_santri'] . "' AND verifikasi='1' LIMIT 1");
if ($q_bayar && mysqli_num_rows($q_bayar) > 0) {
    $cek_bayar = 'checked';
}
$cek_ijazah = !empty($santri['file_ijazah']) ? 'checked' : '';
$cek_foto = !empty($santri['foto']) ? 'checked' : '';
$formulir_lengkap = (
    !empty($santri['no_daftar']) &&
    !empty($santri['nama_santri']) &&
    !empty($formal) &&
    !empty($santri['alamat_santri']) &&
    !empty($santri['foto']) &&
    !empty($santri['nama_ayah']) &&
    !empty($santri['nama_ibu'])
) ? 'checked' : '';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Formulir Pendaftaran <?= $santri['no_daftar'] ?></title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
                font-family: Arial, Helvetica, sans-serif;
            }

            .page {
                page-break-after: always;
                width: 21cm;
                min-height: 29.7cm;
                padding: 1cm;
            }
        }

        @page {
            size: A4;
            margin: 0;
        }
    </style>
</head>

<body>

    <!-- COVER PAGE (Halaman 1) -->
    <div class="page" style="width: 21cm; min-height: 29.7cm; padding: 2cm 2cm 2cm 2cm; background: #fff; position: relative; font-family: Arial, Helvetica, sans-serif;">
        <!-- HEADER KOP GAMBAR DARI SETTING -->
        <div style="width:100%; text-align:center; margin-top:1.2cm;">
            <img src="../../<?= $setting['kop'] ?>" style="width:100%; height:auto; object-fit:contain; margin-bottom:0.8cm; display:block; margin-left:auto; margin-right:auto;" />
        </div>
        <br></br>
        <!-- LOGO TENGAH -->
        <div style="width:100%; text-align:center; margin-top:0.5cm;">
            <img src="../../<?= $setting['logo'] ?>" style="width:90px; height:90px; object-fit:contain; margin-bottom:0.2cm;" />
            <div style="font-size:36px; font-weight:bold; color:#009688; margin-top:0.1cm;">FORMULIR</div>
            <div style="font-size:32px; font-weight:bold; color:#009688; margin-bottom:0.2cm;">PENDAFTARAN</div>
        </div>
        <!-- KOTAK NOMOR INDUK -->
        <div style="width:100%; text-align:center; margin-top:0.7cm;">
            <div style="font-size:20px; font-weight:bold; margin-bottom:0.2cm;">NOMOR INDUK SANTRI</div>
            <div style="display:inline-block;">
                <div style="display:flex; gap:8px;">
                    <?php
                    $no_induk = str_pad($santri['nis'], 6, '0', STR_PAD_LEFT);
                    for ($i = 0; $i < 6; $i++) {
                        $char = isset($no_induk[$i]) ? $no_induk[$i] : '';
                        echo '<div style="width:38px; height:38px; border:2px solid #222; display:inline-block; text-align:center; line-height:38px; font-weight:bold;">' . $char . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- PERSYARATAN -->
        <div style="width:100%; max-width:420px; margin:1.2cm auto 0.2cm auto; text-align:left;">
            <div style="font-size:22px; font-weight:bold; color:#009688; margin-bottom:0.2cm;">PERSYARATAN</div>
            <div style="font-size:17px; color:#222;">
                <div style="display:flex; align-items:center; margin-bottom:7px;"><span style="width:22px; height:22px; border:2px solid #009688; display:inline-block; border-radius:3px; margin-right:10px; text-align:center; font-size:18px;"><?= ($formulir_lengkap ? '✔' : '') ?></span> Mengisi Formulir Pendaftaran & Surat Perjanjian</div>
                <div style="display:flex; align-items:center; margin-bottom:7px;"><span style="width:22px; height:22px; border:2px solid #009688; display:inline-block; border-radius:3px; margin-right:10px; text-align:center; font-size:18px;"><?= ($cek_bayar == 'checked' ? '✔' : '') ?></span> Membayar SPP Pesantren</div>
                <div style="display:flex; align-items:center; margin-bottom:7px;"><span style="width:22px; height:22px; border:2px solid #009688; display:inline-block; border-radius:3px; margin-right:10px; text-align:center; font-size:18px;"><?= ($cek_foto ? '✔' : '') ?></span> Foto Santri Ukuran 3X4</div>
                <div style="display:flex; align-items:center; margin-bottom:7px;"><span style="width:22px; height:22px; border:2px solid #009688; display:inline-block; border-radius:3px; margin-right:10px; text-align:center; font-size:18px;"><?= ($cek_kk ? '✔' : '') ?></span> Fotokopi Kartu Keluarga (KK) Santri</div>
                <div style="display:flex; align-items:center; margin-bottom:7px;"><span style="width:22px; height:22px; border:2px solid #009688; display:inline-block; border-radius:3px; margin-right:10px; text-align:center; font-size:18px;"><?= ($cek_ijazah ? '✔' : '') ?></span> Fotokopi Ijazah/SKL Pendidikan Terakhir</div>
            </div>
        </div>
        <!-- KOTAK DATA SANTRI DAN FOTO -->
        <div style="width:100%; max-width:600px; margin:1.2cm auto 0 auto;">
            <div style="border:2.5px solid #009688; border-radius:10px; padding:22px 18px 22px 28px; display:flex; align-items:flex-start; justify-content:space-between; background:#fff;">
                <div style="width:68%;">
                    <div style="font-size:18px; margin-bottom:13px;">NAMA : <span style="display:inline-block; min-width:320px; border-bottom:1.5px solid #888;">&nbsp;<?= $santri['nama_santri'] ?>&nbsp;</span></div>
                    <div style="font-size:18px; margin-bottom:13px;">ALAMAT : <span style="display:inline-block; min-width:320px; border-bottom:1.5px solid #888;">&nbsp;<?= $santri['alamat_santri'] ?>, <?= $santri['desa'] ?>, <?= $santri['kec'] ?>, <?= $santri['kab'] ?>, <?= $santri['prov'] ?>&nbsp;</span></div>
                    <div style="font-size:18px; margin-bottom:13px;">BLOK : <span style="display:inline-block; min-width:80px; border-bottom:1.5px solid #888;">&nbsp;<?= $santri['blok_santri'] ?>&nbsp;</span> Nomor <span style="display:inline-block; min-width:80px; border-bottom:1.5px solid #888;">&nbsp;<?= $santri['no_blok'] ?>&nbsp;</span></div>
                    <div style="font-size:18px; margin-bottom:13px;">SATPEN : <span style="display:inline-block; min-width:180px; border-bottom:1.5px solid #888;">&nbsp;<?= $santri['lembaga_formall'] ?>&nbsp;</span> SD/SLTP/SLTA/PT</div>
                </div>
                <div style="width:120px; text-align:center;">
                    <div style="border:2px solid #009688; width:100px; height:130px; margin:0 auto; background:#fff; display:flex; align-items:center; justify-content:center; border-radius:5px;">
                        <img src="../../<?= $santri['foto'] ?>" style="width:98px; height:128px; object-fit:cover; display:block;" />
                    </div>
                    <div style="font-size:14px; color:#888; margin-top:6px;">Pas Photo 3X4</div>
                </div>
            </div>
        </div>
    </div>

    <!-- FORMULIR PAGE (Halaman 2) -->
    <div class="page" style="width: 21cm; min-height: 29.7cm; padding: 2cm 2cm 2cm 2cm; font-family: Verdana, Arial, sans-serif;">
        <!-- HEADER KOP GAMBAR DARI SETTING -->
        <div style="width:100%; text-align:center; margin-top:0; margin-bottom:0.7cm;">
            <img src="../../<?= $setting['kop'] ?>" style="width:100%; height:auto; object-fit:contain; margin-bottom:0.2cm; display:block; margin-left:auto; margin-right:auto;" />
        </div>
        <div style="text-align:center; margin-bottom:0.5cm;">
            <span style="font-size:22px; font-weight:bold; letter-spacing:1px;">A. IDENTITAS SANTRI</span>
        </div>
        <div style="font-size:14px;">
            <ol style="margin-left:0; padding-left:1.2em;">
                <li style="margin-bottom:7px;">NISN <span></span> &nbsp;
                    <?php
                    $nisn = str_pad($santri['nisn'], 10, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 10; $i++) {
                        $char = isset($nisn[$i]) ? $nisn[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">NIK &nbsp;
                    <?php
                    $nik = str_pad($santri['nik'], 16, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 16; $i++) {
                        $char = isset($nik[$i]) ? $nik[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">Nama Lengkap <span style="display:inline-block; min-width:350px; border-bottom:1.2px solid #222; margin-left:10px; font-weight:bold;">&nbsp;<?= htmlspecialchars($santri['nama_santri']) ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Tempat Tanggal Lahir <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['tempat_lahir'] ?>&nbsp;</span>, <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('d', strtotime($tgl_lahirsantri)) ?>&nbsp;</span> - <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('m', strtotime($tgl_lahirsantri)) ?>&nbsp;</span> - <span style="display:inline-block; width:40px; border-bottom:1.2px solid #222;">&nbsp;<?= date('Y', strtotime($tgl_lahirsantri)) ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Jumlah Saudara <span style="display:inline-block; width:40px; border-bottom:1.2px solid #222; margin-left:10px; text-align:center;"><?= htmlspecialchars($santri['saudara']) ?></span> Anak ke-
                    <?php
                    $anak_ke = str_pad($santri['anak_ke'], 2, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 2; $i++) {
                        $char = isset($anak_ke[$i]) ? $anak_ke[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">Alamat Lengkap <span style="display:inline-block; min-width:350px; border-bottom:1.2px solid #222; margin-left:10px;"><?= $santri['alamat_santri'] ?>, <?= $santri['desa'] ?>, <?= $santri['kec'] ?>, <?= $santri['kab'] ?>, <?= $santri['prov'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Lembaga Formal<br />
                    <div style="display:flex; flex-wrap:wrap; gap:10px 30px; margin-top:5px; margin-left:20px;">
                        <?= $html_lembaga ?>
                    </div>
                </li>
                <li style="margin-bottom:7px;">Organisasi Daerah<br />
                    <div style="display:flex; flex-wrap:wrap; gap:10px 30px; margin-top:5px; margin-left:20px;">
                        <?php
                        $opsi_ordaa = [
                            'IKSAPUTRA',
                            'IKSTIDA',
                            'IKSAPANSA',
                            'PERSAL',
                            'IKRAGIL',
                            'ISARAT',
                            'IKSAJ',
                            'IKSABAR',
                            'ISI'
                        ];
                        $checked_ordaa = array();
                        if (!empty($santri['ordaa'])) {
                            $checked_ordaa = array_map('trim', explode(',', strtoupper($santri['ordaa'])));
                        }
                        foreach ($opsi_ordaa as $o) {
                            $checked = in_array(strtoupper($o), $checked_ordaa) ? 'checked' : '';
                            echo '<span><input type="checkbox" style="width:16px; height:16px; vertical-align:middle;" ' . $checked . '> ' . $o . '</span> ';
                        }
                        ?>
                    </div>
                </li>
                <li style="margin-bottom:7px;">Ukuran Seragam<br />
                    <div style="margin-left:20px;">a. Baju Hadiran <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= $santri['seragam_hadiran'] ?>&nbsp;</span> &nbsp; b. Baju Olahraga <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= $santri['seragam_olahraga'] ?>&nbsp;</span></div>
                </li>
            </ol>
        </div>
        <div style="margin-top:1.2cm; text-align:left; font-size:16px; font-weight:bold;">B. IDENTITAS KELUARGA</div>
        <div style="font-size:14px; margin-top:0.5cm;">
            <div style="font-weight:bold; margin-bottom:0.2cm;">AYAH</div>
            <ol style="margin-left:0; padding-left:1.2em;">
                <li style="margin-bottom:7px;">Nomor KK &nbsp;
                    <?php
                    $no_kk = str_pad($santri['no_kk'], 16, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 16; $i++) {
                        $char = isset($no_kk[$i]) ? $no_kk[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">NIK &nbsp;
                    <?php
                    $nik_ayah = str_pad($santri['nik_ayah'], 16, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 16; $i++) {
                        $char = isset($nik_ayah[$i]) ? $nik_ayah[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">Tempat Tanggal Lahir <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['tempat_lahirayah'] ?>&nbsp;</span>, <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('d', strtotime($tgl_lahirayah)) ?>&nbsp;</span> - <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('m', strtotime($tgl_lahirayah)) ?>&nbsp;</span> - <span style="display:inline-block; width:40px; border-bottom:1.2px solid #222;">&nbsp;<?= date('Y', strtotime($tgl_lahirayah)) ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Nama Lengkap <span style="display:inline-block; min-width:350px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['nama_ayah'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Pendidikan <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['pendidikan_ayah'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Pekerjaan <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['pekerjaan_ayah'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Nomor Telepon <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['no_hp'] ?>&nbsp;</span></li>
            </ol>
            <div style="font-weight:bold; margin-bottom:0.2cm; margin-top:0.7cm;">IBU</div>
            <ol style="margin-left:0; padding-left:1.2em;">
                <li style="margin-bottom:7px;">NIK &nbsp;
                    <?php
                    $nik_ibu = str_pad($santri['nik_ibu'], 16, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 16; $i++) {
                        $char = isset($nik_ibu[$i]) ? $nik_ibu[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">Tempat Tanggal Lahir <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['tempat_lahiribu'] ?>&nbsp;</span>, <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('d', strtotime($tgl_lahiribu)) ?>&nbsp;</span> - <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('m', strtotime($tgl_lahiribu)) ?>&nbsp;</span> - <span style="display:inline-block; width:40px; border-bottom:1.2px solid #222;">&nbsp;<?= date('Y', strtotime($tgl_lahiribu)) ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Nama Lengkap <span style="display:inline-block; min-width:350px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['nama_ibu'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Pendidikan <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['pendidikan_ibu'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Pekerjaan <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['pekerjaan_ibu'] ?>&nbsp;</span></li>

            </ol>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>

            <div style="font-weight:bold; margin-bottom:0.2cm; margin-top:0.7cm;">WALI</div>
            <ol style="margin-left:0; padding-left:1.2em;">
                <li style="margin-bottom:7px;">NIK &nbsp;
                    <?php
                    $nik_ibu = str_pad($santri['nik_wali'], 16, ' ', STR_PAD_RIGHT);
                    for ($i = 0; $i < 16; $i++) {
                        $char = isset($nik_ibu[$i]) ? $nik_ibu[$i] : '';
                        echo '<span style="display:inline-block; width:18px; height:18px; border:1.2px solid #222; margin-right:2px; vertical-align:middle; text-align:center; font-weight:bold;">' . $char . '</span>';
                    }
                    ?>
                </li>
                <li style="margin-bottom:7px;">Tempat Tanggal Lahir <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['tempat_lahirwali'] ?>&nbsp;</span>, <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('d', strtotime($tgl_lahirwali)) ?>&nbsp;</span> - <span style="display:inline-block; width:30px; border-bottom:1.2px solid #222;">&nbsp;<?= date('m', strtotime($tgl_lahiribu)) ?>&nbsp;</span> - <span style="display:inline-block; width:40px; border-bottom:1.2px solid #222;">&nbsp;<?= date('Y', strtotime($tgl_lahiribu)) ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Nama Lengkap <span style="display:inline-block; min-width:350px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['nama_wali'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Hubungan <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['hubungan_wali'] ?>&nbsp;</span></li>
                <li style="margin-bottom:7px;">Nomor Telepon <span style="display:inline-block; min-width:200px; border-bottom:1.2px solid #222; margin-left:10px;">&nbsp;<?= $santri['no_hp_wali'] ?>&nbsp;</span></li>

            </ol>
        </div>
        <div style="margin-top:1.5cm; width:100%; display:flex; justify-content:space-between; font-size:15px;">
            <div style="width:33%; text-align:left;">
                <div style="margin-bottom:2.5cm;"><?= $setting['kab'] ?>, <?= tanggal_indonesia(date('Y-m-d')) ?> M</div>
                <br>
                <div>Orangtua/Wali</div>
                <div style="margin-top:2.5cm; font-weight:bold; border-bottom:2px solid #222; display:inline-block; padding-bottom:2px; min-width:180px; text-align:center;"><?= htmlspecialchars($santri['nama_ayah']) ?></div>
            </div>
            <div style="width:33%; text-align:center;">
                <br>
                <div style="margin-bottom:2.5cm;"></div>
                <div>Mengetahui,<br>Panitia PSB</div>
                <div style="margin-top:2.5cm; font-weight:bold; border-bottom:2px solid #222; display:inline-block; padding-bottom:2px; min-width:180px;"><?= $user['nama_user'] ?></div>
            </div>
            <div style="width:33%; text-align:right;">
                <div style="margin-bottom:2.5cm;"></div>
                <br>
                <br>
                <div>Santri</div>
                <div style="margin-top:2.5cm; font-weight:bold; border-bottom:2px solid #222; display:inline-block; padding-bottom:2px; min-width:180px;"><?= htmlspecialchars($santri['nama_santri']) ?></div>
            </div>
        </div>
    </div>

    <!-- SURAT PERJANJIAN (Halaman 3) -->
    <div class="page" style="width: 21cm; min-height: 29.7cm; padding: 2cm 2cm 2cm 2cm; font-family: Verdana, Arial, sans-serif;">
        <div style="width:100%; text-align:center; margin-top:0; margin-bottom:0.7cm;">
            <img src="../../<?= $setting['kop_surat'] ?>" style="width:100%; height:auto; object-fit:contain; margin-bottom:0.2cm; display:block; margin-left:auto; margin-right:auto;" />
        </div>
        <div style="text-align:center; margin-bottom:1cm;">
            <h2 style="font-weight:bold; text-decoration:underline;">SURAT PERJANJIAN SANTRI</h2>
        </div>
        <div style="font-size:16px; line-height:1.7;">
            <p>Saya yang bertanda tangan di bawah ini:</p>
            <table style="margin-left:1cm;">
                <tr>
                    <td style="width:4cm;">Nama Santri</td>
                    <td>: <b><?= $santri['nama_santri'] ?></b></td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td>: <?= $santri['nisn'] ?></td>
                </tr>
                <tr>
                    <td>Tempat, Tgl Lahir</td>
                    <td>: <?= $santri['tempat_lahir'] ?>, <?= tgl_indo($tgl_lahirsantri) ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>: <?= $santri['alamat_santri'] ?>, <?= $santri['desa'] ?>, <?= $santri['kec'] ?>, <?= $santri['kab'] ?>, <?= $santri['prov'] ?></td>
                </tr>
            </table>
            <br>
            <p>Dengan ini menyatakan akan mematuhi seluruh peraturan dan tata tertib yang berlaku di <?= $setting['nama_pondok'] ?>. Apabila saya melanggar, saya bersedia menerima sanksi sesuai ketentuan yang berlaku.</p>
            <br><br>
            <div style="width:100%; display:flex; justify-content: flex-end;">
                <div style="text-align:center;">
                    <div><?= $setting['kab'] ?>, <?= tgl_indo(date('Y-m-d')) ?></div>
                    <div>Yang Membuat Pernyataan,</div>
                    <br><br><br><br>
                    <div style="font-weight:bold;"><?= $santri['nama_santri'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($santri['file_kk'])): ?>
        <!-- HALAMAN 4: FILE KK -->
        <div class="page" style="width: 21cm; min-height: 29.7cm; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            <h2 style="text-align:center;">Kartu Keluarga</h2>
            <img src="../../<?= $santri['file_kk'] ?>" style="max-width:18cm; max-height:24cm; border:1px solid #333; margin:auto; display:block;" />
        </div>
    <?php endif; ?>

    <?php if (!empty($santri['file_ijazah'])): ?>
        <!-- HALAMAN 5: FILE IJAZAH -->
        <div class="page" style="width: 21cm; min-height: 29.7cm; display: flex; align-items: center; justify-content: center; flex-direction: column;">
            <h2 style="text-align:center;">Ijazah/SKL</h2>
            <img src="../../<?= $santri['file_ijazah'] ?>" style="max-width:18cm; max-height:24cm; border:1px solid #333; margin:auto; display:block;" />
        </div>
    <?php endif; ?>



</body>

</html>