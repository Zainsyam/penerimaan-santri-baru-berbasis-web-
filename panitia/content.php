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
} elseif ($pg == 'diterima') {
    include "mod_santri/daftar_diterima.php";  //modul pendaftar diterima
} elseif ($pg == 'santri') {
    include "mod_santri/daftar.php";
} else {
    include "error_page.php";
}
