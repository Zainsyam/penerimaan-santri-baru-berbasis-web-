<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<?php
if ($pg == '') {
    include "home.php";
} elseif ($pg == 'jadwalsowan') {
    include "mod_jadwalsowan/jadwalsowan.php";
} elseif ($pg == 'santrisowan') {
    include "mod_sowan/sowan.php";
} elseif ($pg == 'kiai') {
    include "mod_kiai/kiai.php";
} else {
    include "error_page.php";
}
