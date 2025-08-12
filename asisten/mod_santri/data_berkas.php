<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<!-- Modal -->


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Data Berkas PSB</h4>
            </div>

            <div class="card-body">
                <p>
                    <small>Jika Tulisan Terdapat<a class="btn btn-sm btn-success">Lihat Disini</a>. santri Sudah Mengupload Berkas</small>
                </p>
                <div class="table-responsive">
                    <table style="font-size: 12px" class="table table-striped table-sm" id="table-1">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No
                                </th>
                                <th>Nama Pendaftar</th>
                                <th>Status</th>
                                <th>Kartu Keluarga</th>
                                <th>Ijazah/SKl</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "select id_santri, nama_santri, nisn, no_daftar, file_kk, file_ijazah from santri");
                            $no = 0;
                            while ($daftar = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>

                                    <td><?= $daftar['nama_santri'] ?></td>
                                    <td><?= $daftar['no_daftar'] ?></td>

                                    <td>
                                        <?php if ($daftar['file_kk'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Kartu Keluarga" href="../<?= $daftar['kk'] ?>" class="btn btn-sm btn-success">Lihat Disini</a><?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($daftar['file_ijazah'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Ijazah/SKl" href="../<?= $daftar['ijazah'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-address-card    "></i></a><?php } ?>
                                    </td>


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