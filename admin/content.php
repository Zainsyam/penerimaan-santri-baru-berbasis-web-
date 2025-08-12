<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<?php
if ($pg == '') {
    include "home.php";
} elseif ($pg == 'berkas_psb') {
    include "mod_santri/daftar_berkas.php";
} elseif ($pg == 'ubahsantri') {
    include "mod_santri/formulir.php";
} elseif ($pg == 'validasi') {
    include "mod_santri/validasi.php";
} elseif ($pg == 'mukim') {
    include "mod_santri/daftar_mukim.php";
} elseif ($pg == 'editorda') {
    include "mod_orda/editorda.php";
} elseif ($pg == 'profil_ponpes') {
    include "mod_setting/profil_lembaga.php";
} elseif ($pg == 'detail') {
    include "mod_daftar/detail.php";  //Modul Detail Pendaftaran
} elseif ($pg == 'detailsantri') {
    include "mod_santri/detail.php";  //Modul Detail Pendaftaran
} elseif ($pg == 'diterima') {
    include "mod_santri/daftar_diterima.php";  //modul pendaftar diterima
} elseif ($pg == 'pending') {
    include "mod_santri/daftar_pending.php";  //modul pendaftar diterima
} elseif ($pg == 'ditolak') {
    include "mod_daftar/daftar_ditolak.php";  //modul pendaftar ditolak / cadangan
} elseif ($pg == 'santri') {
    include "mod_santri/daftar.php";
} elseif ($pg == 'orda') {
    include "mod_orda/orda.php";
} elseif ($pg == 'backup') {
    include "backup_restore/backup-data.php";
} elseif ($pg == 'sesi') {
    include "mod_sesi/sesi.php";
} elseif ($pg == 'lembaga_formal') { // Modul untuk mengelola lembaga formal
    include "mod_lembagaformal/formal.php";
} elseif ($pg == 'bayar') {
    include "mod_bayar/bayar.php";
} elseif ($pg == 'santrisowan') {
    include "mod_sowan/sowan.php";
} elseif ($pg == 'pengumuman') {
    include "mod_pengumuman/pengumuman.php";
} elseif ($pg == 'pengguna') {
    include "mod_user/pengguna.php";
} elseif ($pg == 'edituser') {
    include "mod_user/useredit.php";
} elseif ($pg == 'edit_pengguna') {
    include "mod_user/edit_pengguna.php";
} elseif ($pg == 'setting') {
    include "mod_setting/setting.php";
} elseif ($pg == 'pengaturan') {
    include "mod_setting/pengaturan.php";
} else {
    include "error_page.php";
}
