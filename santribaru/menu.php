<style type="text/css">
    .upper {
        text-transform: uppercase;
    }

    .lower {
        text-transform: lowercase;
    }

    .app-sidebar__user-name {
        text-transform: capitalize;
    }

    .small {
        font-variant: small-caps;
    }
</style>

<?php
$nama_santri = $santri['nama_santri'];
$namapendek = strtolower($nama_santri);
// 
?>

<div class="app-sidebar__user"><?php if ($santri['foto'] == '') { ?>
        <img src="../default.png" alt="Foto santri" class="app-sidebar__user-avatar" width='50' alt="User Image">
    <?php } else { ?>
        <img src="../<?= $santri['foto'] ?>" alt="Foto santri" class="app-sidebar__user-avatar" width='50' alt="User Image">
    <?php } ?>
    <div class="col-md-10">
        <p class="app-sidebar__user-name" class="cap"><?= $namapendek ?></p>
        <p class="app-sidebar__user-designation"><small><?php if ($santri['status'] == 0) { ?>
                    <button class="badge badge-danger"> Proses </button>
                    <?php } ?><?php if ($santri['status'] == 4) { ?>
                    <button class="badge badge-success"> Di Terima </button>
                    <?php } ?><?php if ($santri['status'] == 1) { ?>
                    <button class="badge badge-success"> Di Terima </button>
                <?php } ?></small></p>
    </div>
</div>

<?php
$pg = $_GET['pg'] ?? ''; // tangkap parameter 'pg' dari URL
?>

<ul class="app-menu">
    <li>
        <a class="app-menu__item <?= $pg == '' ? 'active bg-info' : '' ?>" href=".">
            <i class="app-menu__icon fa fa-dashboard"></i>
            <span class="app-menu__label">Dashboard</span>
        </a>
    </li>

    <li>
        <a class="app-menu__item <?= $pg == 'formulir' ? 'active bg-info' : '' ?>" href="?pg=formulir">
            <i class="app-menu__icon fa fa-user-circle-o"></i>
            <span class="app-menu__label">Data Formulir</span>
        </a>
    </li>

    <li>
        <a class="app-menu__item <?= $pg == 'berkas' ? 'active bg-info' : '' ?>" href="?pg=berkas">
            <i class="app-menu__icon fa fa-upload"></i>
            <span class="app-menu__label">Upload Berkas</span>
        </a>
    </li>


    <?php if ($setting['inputbayar'] == 1) { ?>
        <li>
            <a class="app-menu__item <?= $pg == 'bayar' ? 'active bg-info' : '' ?>" href="?pg=bayar">
                <i class="app-menu__icon fa fa-upload"></i>
                <span class="app-menu__label">Pembayaran</span>
            </a>
        </li>
    <?php } ?>
    <li>
        <a class="app-menu__item <?= $pg == 'jadwalsowan' ? 'active bg-info' : '' ?>" href="?pg=jadwalsowan">
            <i class="app-menu__icon fa fa-calendar"></i>
            <span class="app-menu__label">Jadwal Sowan</span>
        </a>
    </li>
</ul>