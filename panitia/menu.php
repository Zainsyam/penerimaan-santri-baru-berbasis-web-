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