<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<!-- Modal -->
<div class="app-title">
    <div>
        <h1><i class="fa fa-book"></i> Kelengkapan Berkas</h1>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Daftar Upload Berkas</h4>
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
                                <th>Nama Pendaftar</th>
                                <th>Formulir</th>
                                <th>Foto</th>
                                <th>KK</th>
                                <th>Ijazah/SKL</th>
                                <th>Status</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "select id_santri, no_daftar, nisn, nama_santri, desa, nik, nik_ayah, nik_ibu, nik_wali, no_kk, foto, file_kk, file_ijazah, status, alamat_santri, nama_ayah, nama_ibu, created_at, nama_wali from santri ");
                            $no = 0;
                            while ($daftar = mysqli_fetch_array($query)) {
                                $no++;
                                $formulir_lengkap = (
                                    !empty($daftar['no_daftar']) &&
                                    !empty($daftar['nama_santri']) &&
                                    !empty($daftar['alamat_santri']) &&
                                    !empty($daftar['desa']) &&
                                    !empty($daftar['nik']) &&
                                    !empty($daftar['nik_ayah']) &&
                                    !empty($daftar['nik_ibu']) &&
                                    !empty($daftar['nik_wali']) &&
                                    !empty($daftar['no_kk']) &&
                                    !empty($daftar['nama_ayah']) &&
                                    !empty($daftar['nama_wali']) &&
                                    !empty($daftar['nama_ibu'])
                                ) ? 'checked' : '';
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $daftar['no_daftar'] ?></td>
                                    <td><?= $daftar['nama_santri'] ?></td>


                                    <td>
                                        <center>
                                            <a href="?pg=ubahsantri&id=<?= enkripsi($daftar['id_santri']) ?>" target="_blank"><?= ($formulir_lengkap ? '✔' : '') ?></a>
                                        </center>
                                    </td>
                                    <td>
                                        <?php if ($daftar['foto'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Kartu Keluarga" href="../<?= $daftar['foto'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-users"></i></a><?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($daftar['file_kk'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Kartu Keluarga" href="../<?= $daftar['file_kk'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-users"></i></a><?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($daftar['file_ijazah'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Ijazah/SKl" href="../<?= $daftar['file_ijazah'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-book"></i></a><?php } ?>
                                    </td>

                                    <td>
                                       <?php if (strtotime($daftar['created_at']) < strtotime('-1 year')) { ?>
                                                    <a class="btn-sm btn btn-secondary">
                                                     Pendaftar Tahun <?= date('Y', strtotime($daftar['created_at'])) ?>
                                                </a>
                                            <?php } else { ?>
                                                     <?php if ($daftar['status'] == 1) { ?>
                                                <a data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success">Sudah diterima</a>
                                            <!--<button data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success">Sudah diterima</button>-->
                                                <?php } else { ?>
                                                <a data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-warning">Pending</a>
                                            <!--<button data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-warning">Sedang diverifikasi</button>-->
                                             <?php } ?>
                                                        <?php } ?>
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
<script>
    $('#example').on('click', '.aktif', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Pringatan !!!',
            text: 'Anda Akan Merubah Status Santri',
            type: 'info',

            showCancelButton: true,
            confirmButtonText: "Yes, Rubah!",
            cancelButtonText: "No, cancel plx!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_santri/crud_daftar.php?pg=tidakaktif',
                    method: "POST",
                    data: 'id_santri=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil di rubah',
                            type: 'success',
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else {
                swal("Cancelled", "Your imaginary file is safe :)", "error");
            }
        });
    });
</script>

<script>
    $('#example').on('click', '.tidakaktif', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Pringatan !!!',
            text: 'Anda Akan Merubah Status Santri',
            type: 'info',

            showCancelButton: true,
            confirmButtonText: "Yes, Rubah!",
            cancelButtonText: "No, cancel plx!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_santri/crud_daftar.php?pg=aktif',
                    method: "POST",
                    data: 'id_santri=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil di rubah',
                            type: 'success',
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    }
                });
            } else {
                swal("Cancelled", "Your imaginary file is safe :)", "error");
            }
        });
    });
</script>