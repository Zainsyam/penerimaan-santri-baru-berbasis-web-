<?php
if ($pg == 'daftar') {
    include "daftar.php";
} elseif ($pg == 'datadaftar') {
    include "datadaftar.php";
} else {
include "error_page.php";
}
?>