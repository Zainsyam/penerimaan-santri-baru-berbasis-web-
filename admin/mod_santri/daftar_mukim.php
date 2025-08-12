<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<!-- Modal -->
<div class="app-title">
    <div>
        <h1><i class="fa fa-book"></i> Santri Baru Mukim</h1>

    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href="?pg=">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="?pg=mukim">Santri Mukim</a></li>
    </ul>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Daftar Santri Mukim</h4>
                     &nbsp;
                    <a class="btn btn-sm btn-info" href="mod_santri/export_excel.php" role="button"><i class="fa fa-download"></i></a>
                     &nbsp;
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table style="font-size: 12px" class="table table-striped table-sm table-bordered" cellspacing="0" id="example">
                        <!--<table style="font-size: 12px" class="table table-striped table-sm" id="table-1">-->
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No
                                </th>
                                <th>No Daftar</th>
                                <th>NISN</th>
                                <th>Nis</th>
                                <th>Nama Pendaftar</th>
                                <th>ORDA</th>
                                <th>No Hp</th>
                                <th>Kamar</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "SELECT id_santri, no_daftar, nisn, nis, nama_santri, no_hp, jenis, ordaa, blok_santri, no_blok, status, ket_mukim FROM santri WHERE ket_mukim='Mukim'");
                            $no = 0;
                            while ($daftar = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $daftar['no_daftar'] ?></td>
                                    <td><?= $daftar['nisn'] ?></td>
                                    <td><?= $daftar['nis'] ?></td>
                                    <td><?= strtoupper($daftar['nama_santri']) ?></td>
                                    <td><?= $daftar['ordaa'] ?></td>
                                    <td>
                                        <i class="fa fa-whatsapp text-success   "></i>
                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_sekolah'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?>%2A">
                                            <?= $daftar['no_hp'] ?></a>
                                    </td>
                                    <td><?= $daftar['blok_santri'] ?>/<?= $daftar['no_blok'] ?></td>

                                    <td>
                                        <?php if ($daftar['status'] == 1) {
                                        ?>
                                            <button data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success">Diterima</i></button>
                                        <?php } else { ?>
                                            <button data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-warning">Pending</i></button>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="detail santri" href="?pg=ubahsantri&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-edit    "></i></a>
                                        <!-- Button trigger modal -->
                                        <iframe name='printdaftar<?= $daftar['nisn'] ?>' src='mod_santri/print_daftar.php?id=<?= enkripsi($daftar['id_santri']) ?>' style='border:none;width:1px;height:1px;'></iframe>
                                        <button onclick="frames['printdaftar<?= $daftar['nisn'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i>Cetak</button>
                                    </td>

                                    <!-- Button trigger modal -->

                                </tr>

                            <?php }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>