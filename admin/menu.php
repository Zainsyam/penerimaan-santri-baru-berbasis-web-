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

$nama_user = $user['nama_user'];
$namapendek = strtolower($nama_user);
$orda = $setting['orda'];
// 
?>

<div class="app-sidebar__user"><img class="app-sidebar__user-avatar" src="<?= $url ?>/<?= $setting['logo'] ?>" width='50' alt="User Image">
  <div>
    <p class="app-sidebar__user-name" class="cap"><?= $user['nama_user'] ?></p>
    <p class="app-sidebar__user-designation"><small> Sebagai "<?= $user['rolers'] ?>"</small></p>
  </div>
</div>
<?php
$pg = $_GET['pg'] ?? ''; // tangkap parameter 'pg' dari URL
?>
<ul class="app-menu">
  <li>
    <a class="app-menu__item <?= $pg == '' ? 'active bg-info' : '' ?>" href=".">
      <i class="app-menu__icon fa fa-dashboard"></i>
      <span class="app-menu__label">Dashboard</span></a>
  </li>

  <li class="treeview ">
    <a class="app-menu__item" href="#" data-toggle="treeview">
      <i class="app-menu__icon fa fa-user-circle"></i>
      <span class="app-menu__label">Data PSB</span>
      <i class="treeview-indicator fa fa-arrow-circle-down"></i></a>
    <ul class="treeview-menu">

      <li><a class="treeview-item <?= $pg == 'santri' ? 'active bg-info' : '' ?>" href="?pg=santri"><i class="icon fa fa-circle-o"></i>Semua Pendaftar</a></li>
      <li><a class="treeview-item <?= $pg == 'diterima' ? 'active bg-info' : '' ?>" href="?pg=diterima"><i class="icon fa fa-circle-o"></i>Diterima</a></li>
      <li><a class="treeview-item <?= $pg == 'mukim' ? 'active bg-info' : '' ?>" href="?pg=mukim"><i class="icon fa fa-circle-o"></i>Santri Mukim</a></li>
      <li><a class="treeview-item <?= $pg == 'berkas_psb' ? 'active bg-info' : '' ?>" href="?pg=berkas_psb"><i class="icon fa fa-circle-o"></i>Kelengkapan Berkas</a></li>

    </ul>
  </li>
  <li class="treeview ">
    <a class="app-menu__item <?= $pg == 'santrisowan' ? 'active bg-info' : '' ?>" href="?pg=santrisowan">
      <i class="app-menu__icon fa fa-user-circle"></i>
      <span class="app-menu__label">Data Sowan</span>
    </a>

  </li>

  <?php if ($setting['inputbayar'] == 1) { ?>
    <li class="treeview"><a class="app-menu__item <?= $pg == 'bayar' ? 'active bg-info' : '' ?>" href="?pg=bayar"><i class="app-menu__icon fa fa-money"></i><span class="app-menu__label">Pembayaran</span><i class="treeview-indicator "></i></a>

    </li>
  <?php } ?>

  <li class="treeview"><a class="app-menu__item <?= $pg == '#' ? 'active bg-info' : '' ?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cog"></i><span class="app-menu__label">Pengaturan</span><i class="treeview-indicator fa fa-arrow-circle-down"></i></a>
    <ul class="treeview-menu">

      <li><a class="treeview-item <?= $pg == 'pengaturan' ? 'active bg-info' : '' ?>" href="?pg=pengaturan"><i class="icon fa fa-circle-o"></i>Aplikasi PSB </a></li>
      <li><a class="treeview-item <?= $pg == 'pengumuman' ? 'active bg-info' : '' ?>" href="?pg=pengumuman"><i class="icon fa fa-circle-o"></i>Pengumuman </a></li>
      <li><a class="treeview-item <?= $pg == 'setting' ? 'active bg-info' : '' ?>" href="?pg=setting"><i class="icon fa fa-circle-o"></i>Pesan WA</a></li>
      <li><a class="treeview-item <?= $pg == 'profil_ponpes' ? 'active bg-info' : '' ?>" href="?pg=profil_ponpes"><i class="icon fa fa-circle-o"></i> Profil PonPes</a></li>
      <li><a class="treeview-item <?= $pg == 'sesi' ? 'active bg-info' : '' ?>" href="?pg=sesi"><i class="icon fa fa-circle-o"></i> Setting Sesi Sowan</a></li>
      <li><a class="treeview-item <?= $pg == 'pengguna' ? 'active bg-info' : '' ?>" href="?pg=pengguna"><i class="icon fa fa-circle-o"></i> Setting User</a></li>
      <li><a class="treeview-item <?= $pg == 'lembaga_formal' ? 'active bg-info' : '' ?>" href="?pg=lembaga_formal"><i class="icon fa fa-circle-o"></i> Setting Lembaga Formal</a></li>
      <li><a class="treeview-item <?= $pg == 'orda' ? 'active bg-info' : '' ?>" href="?pg=orda"><i class="icon fa fa-circle-o"></i> Setting Organisasi Daerah</a></li>

    </ul>

  </li>


  <li>
    <?php if ($setting['psb'] == 1) { ?>
      <a class="app-menu__item" href="logout2.php">
        <i class="fa fa-sign-out fa-lg"></i>
        <span class="app-menu__label"> Logout</a>
    <?php } else { ?>
      <a class="app-menu__item" href="logout.php">
        <i class="fa fa-sign-out fa-lg"></i>
        <span class="app-menu__label"> Logout</a>
    <?php } ?>
  </li>






</ul>