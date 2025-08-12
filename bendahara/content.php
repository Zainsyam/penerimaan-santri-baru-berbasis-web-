<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<?php
if ($pg == '') {
    include "home.php";
} elseif ($pg == 'biaya') {
    include "mod_setting/s_psb.php";
} elseif ($pg == 'bayar') {
    include "mod_bayar/bayar.php";
} elseif ($pg == 's_psb') {
    include "mod_setting/s_psb.php";
} else {
    include "error_page.php";
}
