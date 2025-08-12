<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>



<div class="app-title">
    <div>
        <h1><i class="fa fa-user"></i> Daftar Kiai PP. Annuqayah Daerah Lubangsa</h1>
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
                                <i class="fa fa-users"></i> Daftar Kiai Pesantren</a>
                        </li>



                    </ul>
                    <div class="tab-content" id="myTabContent5">
                        <div class="tab-pane fade show active" id="home5" role="tabpanel" aria-labelledby="home-tab5">

                            <!-- Modal -->
                            <div class="modal fade" id="tambahdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form id="form-tambah">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Data Kiai</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Nama Kiai</label>
                                                    <input type="text" name="nama_kiai" class="form-control" required=""
                                                        pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')">
                                                </div>
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <input type="text" name="statuss" class="form-control" required=""
                                                        pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')">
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

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4><button type="button" class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#tambahdata">
                                                    <i class="fa fa-edit"></i> Tambah Data
                                                </button></h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="example">
                                                    <thead>

                                                        <tr>
                                                            <th class="text-center">
                                                                No
                                                            </th>
                                                            <th>Nama Kiai</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $query = mysqli_query($koneksi, "select * from kiai");
                                                        $no = 0;
                                                        while ($kiai = mysqli_fetch_array($query)) {
                                                            $no++;
                                                        ?>
                                                            <tr>
                                                                <td><?= $no; ?></td>
                                                                <td><?= $kiai['nama_kiai'] ?></td>
                                                                <td><?= $kiai['statuss'] ?></td>
                                                                <td>
                                                                    <button data-id="<?= $kiai['id'] ?>" class="hapus btn btn-danger">Hapus</button>
                                                                    <!-- Button trigger modal -->
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-edit<?= $no ?>">
                                                                        Edit
                                                                    </button>

                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="modal-edit<?= $no ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <form id="form-edit<?= $no ?>">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title">Edit Data Kiai</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <input type="hidden" value="<?= $kiai['id'] ?>" name="id" class="form-control" required="">
                                                                                        <div class="form-group">
                                                                                            <label>Nama Kiai</label>
                                                                                            <input type="text" name="nama_kiai" value="<?= $kiai['nama_kiai'] ?>" class="form-control" required=""
                                                                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Status</label>
                                                                                            <input type="text" name="statuss" value="<?= $kiai['statuss'] ?>" class="form-control" required=""
                                                                                                pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
                                                                                                oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')">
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
                                                                $('#form-edit<?= $no ?>').submit(function(e) {
                                                                    e.preventDefault();
                                                                    $.ajax({
                                                                        type: 'POST',
                                                                        url: 'mod_kiai/crud_kiai.php?pg=ubah',
                                                                        data: $(this).serialize(),
                                                                        success: function(data) {

                                                                            swal({
                                                                                title: 'Terimakasih',
                                                                                text: 'Status Telah Diperbaharui!',
                                                                                type: 'success',
                                                                                buttons: false,
                                                                            });
                                                                            setTimeout(function() {
                                                                                window.location.reload();
                                                                            }, 2000);
                                                                            $('#modal-edit<?= $no ?>').modal('hide');
                                                                            //$('#bodyreset').load(location.href + ' #bodyreset');
                                                                        }
                                                                    });
                                                                    return false;
                                                                });
                                                            </script>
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
                                $('#form-tambah').submit(function(e) {
                                    e.preventDefault();
                                    $.ajax({
                                        type: 'POST',
                                        url: 'mod_kiai/crud_kiai.php?pg=tambah',
                                        data: $(this).serialize(),
                                        success: function(data) {

                                            swal({
                                                title: 'Terimakasih',
                                                text: 'Status Telah Diperbaharui!',
                                                type: 'success',
                                                buttons: false,
                                            });
                                            setTimeout(function() {
                                                window.location.reload();
                                            }, 2000);
                                            $('#tambahdata').modal('hide');
                                            //$('#bodyreset').load(location.href + ' #bodyreset');
                                        }
                                    });
                                    return false;
                                });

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
                                                url: 'mod_kiai/crud_kiai.php?pg=hapus',
                                                method: "POST",
                                                data: 'id=' + id,
                                                success: function(data) {
                                                    swal({
                                                        title: 'Berhasil',
                                                        text: 'Data Berhasil Dihapus!',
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


                        <div class="tab-pane fade" id="jadwalsowan" role="tabpanel" aria-labelledby="profile-tab5">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>
                                                <button type="button" class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#tambahdata">
                                                    <i class="fa fa-edit"></i> Tambah Data
                                                </button>
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6"> <!-- Ubah ke col-md-12 untuk full width -->
                                                    <div class="card author-box">
                                                        <div class="card-header">
                                                            <h2 style="text-align:center;">Jadwal Sowan Pengasuh</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <div id="calendar"></div> <!-- Tambahkan fixed height -->
                                                        </div>
                                                        <div class="card-footer">
                                                            <p style="text-align:center;">Jika ada pertanyaan, silakan hubungi pengurus pesantren.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>




                        <div class="tab-pane fade" id="contact5" role="tabpanel" aria-labelledby="contact-tab5">


                            <!-- Modal -->
                            <div class="modal fade" id="tambahsesi" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form id="tambahsesi">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Tambah Data sesi</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Nama sesi</label>
                                                    <input type="text" name="nama_sesi" class="form-control" required="">
                                                </div>
                                                <div class="form-group">
                                                    <label>Waktu Mulai</label>
                                                    <input type="time" name="waktu_mulai" class="form-control" required="">
                                                </div>
                                                <div class="form-group">
                                                    <label>Waktu Selesai</label>
                                                    <input type="time" name="Waktu_selesai" class="form-control" required="">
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

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <button type="button" class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#tambahsesi">
                                                <i class="fa fa-edit"></i> Tambah Data
                                            </button>
                                        </div>

                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="table-1">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">
                                                                #
                                                            </th>

                                                            <th>Nama Sesi</th>
                                                            <th>Waktu Mulai</th>
                                                            <th>Waktu Akhir</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $query = mysqli_query($koneksi, "select * from sesi");
                                                        $no = 0;
                                                        while ($sesi = mysqli_fetch_array($query)) {
                                                            $no++;
                                                        ?>
                                                            <tr>
                                                                <td><?= $no; ?></td>
                                                                <td><?= $sesi['nama_sesi'] ?></td>
                                                                <td><?= $sesi['waktu_mulai'] ?></td>
                                                                <td><?= $sesi['waktu_selesai'] ?></td>

                                                                <td>
                                                                    <button data-id="<?= $sesi['id'] ?>" class="hapus btn btn-danger">Hapus</button>
                                                                    <!-- Button trigger modal -->
                                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit-sesi<?= $no ?>">
                                                                        Edit
                                                                    </button>

                                                                    <!-- Modal -->
                                                                    <div class="modal fade" id="edit-sesi<?= $no ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <form id="form-edit<?= $no ?>">
                                                                                    <div class="modal-header">
                                                                                        <h5 class="modal-title">Edit Data</h5>
                                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                            <span aria-hidden="true">&times;</span>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="modal-body">
                                                                                        <input type="hidden" value="<?= $sesi['id'] ?>" name="id" class="form-control" required="">
                                                                                        <div class="form-group">
                                                                                            <label>Nama Sesi</label>
                                                                                            <input type="text" name="nama" value="<?= $sesi['nama_sesi'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Waktu Mulai</label>
                                                                                            <input type="time" name="nohp" value="<?= $sesi['waktu_mulai'] ?>" class="form-control" required="">
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label>Waktu Selesai</label>
                                                                                            <input type="time" name="nohp" value="<?= $sesi['waktu_selesai'] ?>" class="form-control" required="">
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

                                                        <?php }
                                                        ?>


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>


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
                            message: 'Data Berhasil ditambahkan',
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