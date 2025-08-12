<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>

<div class="app-title">
    <div>
        <h1><i class="fa fa-bank"></i> Setting Pembayaran</h1>
    </div>
</div>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab5" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab5" data-toggle="tab" href="#home5" role="tab" aria-controls="home" aria-selected="true">
                                <i class="fa fa-home"></i> Jenis Pembayaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab5" data-toggle="tab" href="#profile5" role="tab" aria-controls="profile" aria-selected="false">
                                <i class="fa fa-id-card"></i> Info Pembayaran</a>
                        </li>


                    </ul>
                    <div class="tab-content" id="myTabContent5">
                        <div class="tab-pane fade show active" id="home5" role="tabpanel" aria-labelledby="home-tab5">

                            <!-- Modal -->
                            <div class="modal fade" id="tambahdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form id="form-tambahbiaya">
                                            <input type="hidden" value="<?= $biaya['id_biaya'] ?>" name="id_biaya" class="form-control" required="">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Data Biaya</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">

                                                    <label>Nama Biaya</label>
                                                    <input type="text" name="nama_biaya" class="form-control" required="" pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')">
                                                </div>
                                                <div class="form-group">
                                                    <label>Kategori Biaya</label>
                                                    <select class="form-control" name="kategori" id="kategori">
                                                        <option value="">Pilih Kategori Biaya</option>
                                                        <option value="Biaya Pesantren">Biaya Pesantren</option>
                                                        <option value="Hak Milik">Hak Milik Santri</option>


                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Jumlah Rp</label>
                                                    <input type="text" name="jumlah" class="form-control" required="" onkeypress="return hanyaAngka(this);">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                        <script>
                                            $(document).ready(function() {
                                                $('#form-tambahbiaya').on('submit', function(e) {
                                                    e.preventDefault();
                                                    $.ajax({
                                                        type: 'POST',
                                                        url: 'mod_setting/crud_biaya.php?pg=tambah',
                                                        data: $(this).serialize(),
                                                        success: function(data) {
                                                            Swal.fire({
                                                                title: 'Terimakasih',
                                                                text: 'Penambahan Biaya Telah Berhasil',
                                                                icon: 'success',
                                                                timer: 2000,
                                                                showConfirmButton: false
                                                            }).then(() => {
                                                                $('#tambahdata').modal('hide');
                                                                window.location.reload();
                                                            });
                                                        },
                                                        error: function(xhr, status, error) {
                                                            console.error("AJAX Error:", status, error);
                                                        }
                                                    });
                                                });
                                            });
                                        </script>
                                    </div>
                                </div>



                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4><button type="button" class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#tambahdata">
                                                    <i class="fa fa-edit"></i> Tambah Data
                                                </button></h4>
                                            <div class="card-header-action">
                                                <?php $query = mysqli_query($koneksi, "select sum(jumlah) as total from biaya");
                                                $total = mysqli_fetch_array($query);
                                                ?>
                                                <b>Total Biaya Rp. <?= number_format($total['total'], 0, ",", ".") ?></b>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="example">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">#</th>
                                                            <th>Nama Biaya</th>
                                                            <th>Jumlah Biaya</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Kategori: Biaya Pesantren -->
                                                        <tr class="table-section-header">
                                                            <td colspan="5" class="text-center bg-light">
                                                                <h5 class="m-0">Biaya Pesantren</h5>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        $query = mysqli_query($koneksi, "SELECT * FROM biaya WHERE kategori='Biaya Pesantren'");
                                                        $no = 0;
                                                        while ($biaya = mysqli_fetch_array($query)) {
                                                            $no++;
                                                        ?>
                                                            <tr>
                                                                <td><?= $no; ?></td>
                                                                <td><?= $biaya['nama_biaya'] ?></td>
                                                                <td><?= number_format($biaya['jumlah'], 0, ",", ".") ?></td>
                                                                <td>
                                                                    <?php if ($biaya['status'] == 1) { ?>
                                                                        <span class="badge badge-success">Aktif</span>
                                                                    <?php } else { ?>
                                                                        <span class="badge badge-danger">Non Aktif</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <button data-id="<?= $biaya['id_biaya'] ?>" class="hapus btn btn-danger">Hapus</button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-edit<?= $biaya['id_biaya'] ?>">
                                                                        Edit
                                                                    </button>
                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="modal-edit<?= $biaya['id_biaya'] ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <form id="form-edit<?= $biaya['id_biaya'] ?>">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title">Edit Data</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <input type="hidden" value="<?= $biaya['id_biaya'] ?>" name="id_biaya" class="form-control" required="">
                                                                                        <div class="form-group">
                                                                                            <label>Nama Biaya</label>
                                                                                            <input type="text" name="nama_biaya" value="<?= $biaya['nama_biaya'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Kategori</label>
                                                                                            <input type="text" name="kategori" value="<?= $biaya['kategori'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Jumlah Biaya Rp.</label>
                                                                                            <input type="text" name="jumlah" value="<?= $biaya['jumlah'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <div class="control-label">Status biaya</div>
                                                                                            <label class="custom-switch mt-2">
                                                                                                <input type="checkbox" name="status" class="custom-switch-input" value='1' <?php if ($biaya['status'] == 1) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            } ?>>
                                                                                                <span class="custom-switch-indicator"></span>
                                                                                                <span class="custom-switch-description"> Pilih Status</span>
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <script>
                                                                $('#form-edit<?= $biaya['id_biaya'] ?>').submit(function(e) {
                                                                    e.preventDefault();
                                                                    $.ajax({
                                                                        type: 'POST',
                                                                        url: 'mod_setting/crud_biaya.php?pg=ubah',
                                                                        data: $(this).serialize(),
                                                                        success: function(data) {

                                                                            swal({
                                                                                title: 'Terimakasih',
                                                                                text: 'Biaya Telah Diperbaharui!',
                                                                                type: 'success',
                                                                                buttons: false,
                                                                            });
                                                                            setTimeout(function() {
                                                                                window.location.reload();
                                                                            }, 2000);
                                                                            $('#modal-edit<<?= $biaya['id_biaya'] ?>').modal('hide');
                                                                            //$('#bodyreset').load(location.href + ' #bodyreset');
                                                                        }
                                                                    });
                                                                    return false;
                                                                });
                                                            </script>
                                                        <?php } ?>

                                                        <!-- Kategori: Hak Milik Santri -->
                                                        <tr class="table-section-header">
                                                            <td colspan="5" class="text-center bg-light">
                                                                <h5 class="m-0">Hak Milik Santri</h5>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        $query = mysqli_query($koneksi, "SELECT * FROM biaya WHERE kategori='Hak Milik'");
                                                        $no = 0;
                                                        while ($biaya = mysqli_fetch_array($query)) {
                                                            $no++;
                                                        ?>
                                                            <tr>
                                                                <td><?= $no; ?></td>
                                                                <td><?= $biaya['nama_biaya'] ?></td>
                                                                <td><?= number_format($biaya['jumlah'], 0, ",", ".") ?></td>
                                                                <td>
                                                                    <?php if ($biaya['status'] == 1) { ?>
                                                                        <span class="badge badge-success">Aktif</span>
                                                                    <?php } else { ?>
                                                                        <span class="badge badge-danger">Non Aktif</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <button data-id="<?= $biaya['id_biaya'] ?>" class="hapus btn btn-danger">Hapus</button>
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-edit<?= $biaya['id_biaya'] ?>">
                                                                        Edit
                                                                    </button>
                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="modal-edit<?= $biaya['id_biaya'] ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <form id="form-edit<?= $biaya['id_biaya'] ?>">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title">Edit Data</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <input type="hidden" value="<?= $biaya['id_biaya'] ?>" name="id_biaya" class="form-control" required="">
                                                                                        <div class="form-group">
                                                                                            <label>Nama Biaya</label>
                                                                                            <input type="text" name="nama_biaya" value="<?= $biaya['nama_biaya'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Kategori</label>
                                                                                            <input type="text" name="kategori" value="<?= $biaya['kategori'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Jumlah Biaya Rp.</label>
                                                                                            <input type="text" name="jumlah" value="<?= $biaya['jumlah'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <div class="control-label">Status biaya</div>
                                                                                            <label class="custom-switch mt-2">
                                                                                                <input type="checkbox" name="status" class="custom-switch-input" value='1' <?php if ($biaya['status'] == 1) {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            } ?>>
                                                                                                <span class="custom-switch-indicator"></span>
                                                                                                <span class="custom-switch-description"> Pilih Status</span>
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="modal-footer">
                                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <script>
                                                                $('#form-edit<?= $biaya['id_biaya'] ?>').submit(function(e) {
                                                                    e.preventDefault();
                                                                    $.ajax({
                                                                        type: 'POST',
                                                                        url: 'mod_setting/crud_biaya.php?pg=ubah',
                                                                        data: $(this).serialize(),
                                                                        success: function(data) {

                                                                            swal({
                                                                                title: 'Terimakasih',
                                                                                text: 'Biaya Telah Diperbaharui!',
                                                                                type: 'success',
                                                                                buttons: false,
                                                                            });
                                                                            setTimeout(function() {
                                                                                window.location.reload();
                                                                            }, 2000);
                                                                            $('#modal-edit<?= $biaya['id_biaya'] ?>').modal('hide');
                                                                            //$('#bodyreset').load(location.href + ' #bodyreset');
                                                                        }
                                                                    });
                                                                    return false;
                                                                });
                                                            </script>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $('#example').on('click', '.hapus', function() {
                                    var id = $(this).data('id');
                                    console.log(id);
                                    swal({
                                        title: "Are you sure?",
                                        text: "You will not be able to recover this imaginary file!",
                                        type: "warning",
                                        showCancelButton: true,
                                        confirmButtonText: "Yes, delete it!",
                                        cancelButtonText: "No, cancel plx!",
                                        closeOnConfirm: false,
                                        closeOnCancel: false
                                    }, function(isConfirm) {
                                        if (isConfirm) {
                                            $.ajax({
                                                url: 'mod_setting/crud_biaya.php?pg=hapus',
                                                method: "POST",
                                                data: 'id_biaya=' + id,
                                                success: function(data) {
                                                    swal({
                                                        title: 'Terimakasih',
                                                        text: 'Biaya Telah Dihapus!',
                                                        type: 'success',
                                                        buttons: false,
                                                    });
                                                    setTimeout(function() {
                                                        window.location.reload();
                                                    }, 2000);
                                                }
                                            });
                                        }
                                    })

                                });
                            </script>
                        </div>


                        <div class="tab-pane fade" id="profile5" role="tabpanel" aria-labelledby="profile-tab5">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>INFO PEMBAYARAN</h4>
                                        </div>
                                        <form id="infobayar">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label>Isi dengan cara pembayaran</label>
                                                    <textarea name="info" class="summernote" required><?= $setting['infobayar'] ?></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary">Simpan Info</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <script>
                            $('#infobayar').submit(function(e) {
                                e.preventDefault();
                                $.ajax({
                                    type: 'POST',
                                    url: 'mod_setting/crud_setting.php?pg=infobayar',
                                    data: $(this).serialize(),
                                    success: function(data) {
                                        if (data == 'ok') {
                                            swal({
                                                title: 'Terimakasih',
                                                text: 'Info Pembayaran Berhasil',
                                                type: 'success',
                                                buttons: false,
                                            });
                                            setTimeout(function() {
                                                window.location.reload();
                                            }, 2000);
                                            $('#tambahdata').modal('hide');
                                        } else {
                                            iziToast.error({
                                                title: 'Maaf!',
                                                message: 'Data Gagal ditambahkan',
                                                position: 'topRight'
                                            });
                                        }
                                        //$('#bodyreset').load(location.href + ' #bodyreset');
                                    }
                                });
                                return false;
                            });
                            $(document).ready(function() {
                                $('.summernote').summernote();
                            });
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('#syarat').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'mod_setting/crud_setting.php?pg=aktifpsb',
                data: $(this).serialize(),
                success: function(data) {
                    if (data == 'ok') {
                        iziToast.success({
                            title: 'Mantap!',
                            message: 'Syarat Berhasil ditambahkan',
                            position: 'topRight'
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                        $('#tambahdata').modal('hide');
                    } else {
                        iziToast.error({
                            title: 'Maaf!',
                            message: 'Data Gagal ditambahkan ',
                            position: 'topRight'
                        });
                    }
                    //$('#bodyreset').load(location.href + ' #bodyreset');
                }
            });
            return false;
        });
    </script>

</section>