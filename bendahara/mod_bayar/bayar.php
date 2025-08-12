<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-dollar"></i> Konfirmasi Pembayaran</h1>

    </div>

</div>
<div class="section-header">
    <form style="width: 80%">
        <input type="hidden" name="pg" value="bayar">
        <div class="form-row">
            <div class="col-md-6 col-xs-6">
                <div class="form-group">

                    <select class="form-control select2" style="width: 100%" name="id" required>
                        <option value="">Cari Data Santri</option>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT no_daftar,id_santri,nama_santri FROM santri ");
                        while ($santri = mysqli_fetch_array($query)) {
                        ?>
                            <option value="<?= enkripsi($santri['id_santri']) ?>"><?= $santri['no_daftar'] ?> <?= $santri['nama_santri'] ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                &nbsp;<button type="submit" class="btn btn-primary btn-lg p-l-10"><i class="fa fa-search    "></i> Cari</button>
            </div>
        </div>
    </form>

</div>
<?php if (isset($_GET['id']) == '') { ?>
    <?php if ($user['rolers'] == 'bendahara' or $user['rolers'] == 'bendahara') { ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Data Belum Verifikasi</h4>


                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm" id="example" style="font-size: 12px">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            NO
                                        </th>
                                        <th>Kode Transaksi</th>
                                        <th>No Daftar</th>
                                        <th>Nama Santri</th>
                                        <th>Jumlah Bayar</th>
                                        <th>Keterangan</th>
                                        <th>Tahap Pembayaran</th>
                                        <th>Tgl Bayar</th>
                                        <th>verifikasi</th>
                                        <th>Bukti</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($koneksi, "select * from bayar a join santri b ON a.id_santri=b.id_santri where a.verifikasi='0' ");
                                    $no = 0;
                                    while ($bayar = mysqli_fetch_array($query)) {
                                        $user = fetch($koneksi, 'user', ['id_user' => $bayar['id_user']]);
                                        $no++;
                                    ?>
                                        <tr>
                                            <td><?= $no; ?></td>
                                            <td><?= $bayar['id_bayar'] ?></td>
                                            <td><?= $bayar['no_daftar'] ?></td>
                                            <td><?= $bayar['nama_santri'] ?></td>
                                            <td><?= "Rp " . number_format($bayar['jumlah'], 0, ",", ".") ?></td>
                                            <td><?= $bayar['ket_bayar'] ?></td>
                                            <td><?= $bayar['tahap'] ?></td>
                                            <td><?= $bayar['tgl_bayar'] ?></td>
                                            <td>
                                                <?php if ($bayar['verifikasi'] == 1) { ?>
                                                    <span class="badge badge-success">Sudah Dicek</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-warning">Belum Dicek</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if ($bayar['bukti'] <> null) { ?>
                                                    <a target="_blank" href="<?= $url ?>/<?= $bayar['bukti'] ?>" class="badge badge-primary"><i class="fa fa-eye"></i></a>
                                                <?php }  ?>
                                            </td>
                                            <td>
                                                <button data-id="<?= $bayar['id_bayar'] ?>" class="cek btn btn-success btn-sm"><i class="fa fa-check-circle    "></i></button>
                                                <button data-id="<?= $bayar['id_bayar'] ?>" class="hapus btn btn-danger btn-sm"><i class="fa fa-trash   "></i></button>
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
        <p></p>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Pembayaran Sudah TerVerifikasi</h4>
                        <div class="card-header-action">
                            <a class="btn btn-primary" href="mod_bayar/export_bayar.php" role="button"> Download Excel</a>
                            <?php $query = mysqli_query($koneksi, "select sum(jumlah) as total from bayar where verifikasi ='1'");
                            $total = mysqli_fetch_array($query);
                            ?>
                            <b>Total Pemasukan Rp. <?= number_format($total['total'], 0, ",", ".") ?></b>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm" id="table-2" style="font-size: 12px">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            #
                                        </th>
                                        <th>Kode Transaksi</th>
                                        <th>No_Daftar</th>
                                        <th>Nama Santri</th>
                                        <th>Jumlah Bayar</th>
                                        <th>Keterangan</th>
                                        <th>Tahap Pembayaran</th>
                                        <th>Tgl Bayar</th>
                                        <th>Bukti</th>
                                        <th>verifikasi</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($koneksi, "select * from bayar a join santri b ON a.id_santri=b.id_santri where a.verifikasi='1' ");
                                    $no = 0;
                                    while ($bayar = mysqli_fetch_array($query)) {
                                        $user = fetch($koneksi, 'user', ['id_user' => $bayar['id_user']]);
                                        $no++;
                                    ?>
                                        <tr>
                                            <td><?= $no; ?></td>
                                            <td><?= $bayar['id_bayar'] ?></td>
                                            <td><?= $bayar['no_daftar'] ?></td>
                                            <td><?= $bayar['nama_santri'] ?></td>
                                            <td><?= "Rp " . number_format($bayar['jumlah'], 0, ",", ".") ?></td>
                                            <td><?= $bayar['ket_bayar'] ?></td>
                                            <td><?= $bayar['tahap'] ?></td>
                                            <td><?= $bayar['tgl_bayar'] ?></td>
                                            <td>
                                                <?php if ($bayar['bukti'] <> null) { ?>
                                                    <a target="_blank" href="<?= $url ?>/<?= $bayar['bukti'] ?>" class="badge badge-primary"><i class="fa fa-eye"></i></a>
                                                <?php }  ?>
                                            </td>
                                            <td>
                                                <?php if ($bayar['verifikasi'] == 1) { ?>
                                                    <span class="badge badge-success">Sudah Dicek</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-warning">Belum Dicek</span>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <button data-id="<?= $bayar['id_bayar'] ?>" class="batal btn btn-danger btn-sm"><i class="fa fa-times-circle    "></i></button>
                                                <iframe name='printdaftar<?= $bayar['id_bayar'] ?>' src='mod_bayar/print_kwitansi2.php?id=<?= enkripsi($bayar['id_bayar']) ?>' style='border:none;width:1px;height:1px;'></iframe><button onclick="frames['printdaftar<?= $bayar['id_bayar'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i></button>
                                                <a target="_blank" href="mod_bayar/print_kwitansi.php?id=<?= enkripsi($bayar['id_bayar']) ?>" class="btn btn-primary btn-sm"><i class="fa fa-download    "></i></a>
                                                <button data-id="<?= $bayar['id_bayar'] ?>" class="hapus btn btn-danger btn-sm"><i class="fa fa-trash    "></i></button>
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
    <?php } ?>

<?php } else { ?>
    <?php $santri = fetch($koneksi, 'santri', ['id_santri' => dekripsi($_GET['id'])]) ?>
    <div class="row">
        <div class="col-12 col-sm-12 col-lg-12">
            <div class="card author-box card-primary">
                <div class="card-header">
                    <h4><?= $santri['nama_santri'] ?></h4>
                    <!-- Button trigger modal -->
                    <!-- <div class="card-header-action">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahdata">
                            <i class="fa fa-plus-circle    "></i> Tambah Bayar
                        </button>
                    </div> -->
                </div>
                <div class="card-body">


                    <!-- Modal -->
                    <div class="modal fade" id="tambahdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Pembayaran</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="form-bayar">
                                    <div class="modal-body">
                                        <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id">
                                        <input type="hidden" value="<?= $santri['no_hp'] ?>" name="no_hp">
                                        <input type="hidden" value="<?= $santri['nama_santri'] ?>" name="nama_santri">
                                        <div class="form-group">
                                            <label for="jumlah">Jumlah Pembayaran Rp.</label>
                                            <br>
                                            <label for="jumlah">*Jangan menggunakan titik/koma (./,)</label>
                                            <input type="text" class="form-control uang" onkeypress="return hanyaAngka(this);" name="jumlah" id="jumlah" aria-describedby="helpjumlah" required>
                                            <label for="jumlah">Contoh 100000 untuk seratus ribu</label>
                                        </div>
                                        <div class="form-group">
                                            <label for="ket_bayar">Keterangan Pembayaran </label>
                                            <select class="form-control" style="width: 100%" name="ket_bayar" id="ket_bayar" required>
                                                <option value=''>Pilih Keterangan</option>";
                                                <?php foreach ($ketbayar as $valee) { ?>
                                                    <?php if ($santri['ket_bayar'] == $valee) { ?>
                                                        <option value='<?= $valee ?>' selected><?= $valee ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $valee ?>'><?= $valee ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="tahap">Tahap Pembayaran</label>
                                            <select class='form-control' name='tahap' id="tahap">
                                                <option value=''>Pilih Tahap Pembayaran</option>";
                                                <?php foreach ($tahapbayar as $val) { ?>
                                                    <?php if ($santri['tahap'] == $val) { ?>
                                                        <option value='<?= $val ?>' selected><?= $val ?> </option>
                                                    <?php  } else { ?>
                                                        <option value='<?= $val ?>'><?= $val ?> </option>
                                                    <?php } ?>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="tgl">Tanggal Pembayaran</label>
                                            <input type="date" class="form-control " name="tgl" id="tgl" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="bukti">Bukti Pembayaran</label>
                                            <input type="file" class="form-control-file" name="bukti" id="bukti" accept="image/*" aria-describedby="fileHelpId" required>
                                            <small id="fileHelpId" class="form-text text-muted">Upload file JPG/PNG</small>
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
                    <div class="table-responsive">
                        <table class="table table-striped table-sm" id="tablebayar" style="font-size: 12px">
                            <?php $query = mysqli_query($koneksi, "
                                        SELECT SUM(jumlah) AS total FROM biaya 
                                        ");
                            $total = mysqli_fetch_array($query); ?>
                            <thead>
                                <tr>
                                    <th class="text-center">
                                        #
                                    </th>
                                    <th>Kode Transaksi</th>
                                    <th>Nama Santri</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Tgl Bayar</th>
                                    <th>Petugas</th>
                                    <th>verifikasi</th>
                                    <th>Bukti</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "select * from bayar a join santri b ON a.id_santri=b.id_santri where a.id_santri='$santri[id_santri]'");
                                $no = 0;
                                while ($bayar = mysqli_fetch_array($query)) {
                                    $user = fetch($koneksi, 'user', ['id_user' => $bayar['id_user']]);
                                    $no++;
                                ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $bayar['id_bayar'] ?></td>
                                        <td><?= $bayar['nama_santri'] ?></td>
                                        <td><?= "Rp " . number_format($bayar['jumlah'], 0, ",", ".") ?></td>
                                        <td><?= $bayar['tgl_bayar'] ?></td>
                                        <td><?php if ($user) {
                                                echo $user['nama_user'];
                                            } else {
                                                echo "Online";
                                            } ?></td>
                                        <td>
                                            <?php if ($bayar['verifikasi'] == 1) { ?>
                                                <span class="badge badge-success">Sudah Dicek</span>
                                            <?php } else { ?>
                                                <span class="badge badge-warning">Belum Dicek</span>
                                            <?php } ?>
                                        </td>
                                        <td><a target="_blank" class="btn btn-primary btn-sm" href="<?= $url ?>/<?= $bayar['bukti'] ?>" role="button"><i class="fa fa-eye"></i> bukti</a></td>
                                        <td>
                                            <iframe name='printdaftar<?= $bayar['id_bayar'] ?>' src='mod_bayar/print_kwitansi2.php?id=<?= enkripsi($bayar['id_bayar']) ?>' style='border:none;width:1px;height:1px;'></iframe><button onclick="frames['printdaftar<?= $bayar['id_bayar'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i></button>

                                            <a target="_blank" href="mod_bayar/print_kwitansi.php?id=<?= enkripsi($bayar['id_bayar']) ?>" class="btn btn-primary btn-sm"><i class="fa fa-download    "></i></a>
                                            <button data-id="<?= $bayar['id_bayar'] ?>" class="hapus btn btn-danger btn-sm"><i class="fa fa-trash    "></i></button>
                                        </td>
                                    </tr>
                                <?php }
                                ?>
                            </tbody>
                        </table>
                        <?php
                        $bayar = mysqli_fetch_array(mysqli_query($koneksi, "select sum(jumlah) as total from bayar where id_santri='$santri[id_santri]'"));
                        $sisa = $total['total'] - $bayar['total'];
                        ?>
                        <table class="table table-sm table-striped mt-4" style="font-size:15px">
                            <tbody>
                                <tr>
                                    <th scope="row" width="200">TOTAL PEMBAYARAN</th>
                                    <td><?= "Rp " . number_format($bayar['total'], 0, ",", ".") ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">SISA BAYAR</th>
                                    <td><?= "Rp " . number_format(max(0, $sisa), 0, ",", ".") ?></td>

                                    <!-- <td><?= "Rp " . number_format($sisa, 0, ",", ".") ?></td> -->
                                </tr>
                                <tr>
                                    <th scope="row">STATUS</th>
                                    <td>
                                        <?php if ($sisa <= 0) { ?>
                                            <span class="badge badge-success">SUDAH LUNAS</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger">BELUM LUNAS</span>
                                        <?php } ?>

                                    </td>
                                    <?php if ($sisa > 0) : ?>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahdata">
                                            <i class="fa fa-plus-circle"></i> Tambah Bayar
                                        </button>
                                    <?php endif; ?>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var cleaveI = new Cleave('.uang', {
            numeral: true
        });
    </script>
<?php } ?>
<script>
    $('#form-bayar').submit(function(e) {
        var id = $(this).data('id');
        console.log(id);


        swal({
            title: "Sedang Memeriksa!!",
            text: "Proses Pembayaran Memerlukan Waktu Kurang lebih 1 Menit. Mohon Menunggu Sampai Selesai",
            type: "warning",
            showCancelButton: false,
            showConfirmButton: false,

            cancelButtonText: "Tidak..Batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {

                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=tambah',
                    method: "POST",
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Logout Berhasil',
                            type: 'success',
                        });

                    }
                });
            } else {
                swal("Batal !!", "Yakin Anda akan Batalkan :)", "error");
            }
        });
    });
</script>
<script>
    $('#form-bayar').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'mod_bayar/crud_bayar.php?pg=tambah',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('form button').on("click", function(e) {
                    e.preventDefault();
                });
            },
            success: function(data) {
                if (data == 'ok') {
                    $('#tambahdata').modal('hide');
                    swal({
                        title: 'Sukses !!',
                        text: 'Pembayaran Berhasil',
                        type: 'success',
                    });

                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);

                } else {
                    swal({
                        title: 'Maaf !!',
                        text: 'Data Gagal Disimpan',
                        type: 'error',
                    });
                }
                //$('#bodyreset').load(location.href + ' #bodyreset');
            }
        });
        return false;
    });

    $('#tablebayar').on('click', '.hapus', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Pringatan !!!',
            text: 'Anda Akan Merubah Status santri',
            type: 'info',

            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=hapus',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Berhasil dihapus',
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
    $('#example').on('click', '.cek', function() {
        var id = $(this).data('id');
        console.log(id);

        swal({
            title: "Apakah Kamu Yakin?",
            text: "Kamu akan Memverifikasi Pembayaran ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Konfirmasi!",
            cancelButtonText: "Batalkan",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                swal({
                    title: 'Mohon Tunggu !!!',
                    text: 'Perubahan membutuhkan Waktu 1 Menit. Mohon Bersabar !!.',
                    type: 'info',

                });
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=verifikasi',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Verifikasi  Berhasil',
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
    $('#example').on('click', '.hapus', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: "Apakah kamu yakin?",
            text: "Kamu akan Memverifikasi Pembayaran ini!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Konfirmasi!",
            cancelButtonText: "Batalkan",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=hapus',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Terimakasih',
                            text: 'Data Berhasil Di Hapus',
                            type: 'success',
                            buttons: false,
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    }
                });
            } else {
                swal("Cancelled", "Your imaginary file is safe :)", "error");
            }
        });
    });
</script>

<script>
    $('#table-2').on('click', '.hapus', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Apakah kamu yakin?',
            text: 'Akan menghapus data ini!',
            type: 'warning',
            buttons: true,
            dangerMode: true,
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=hapus',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil Hapus',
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
    $('#table-2').on('click', '.batal', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: "Apakah kamu yakin?",
            text: "You will not be able to recover this imaginary file!",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Konfirmasi!",
            cancelButtonText: "Batalkan",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=batalverifikasi',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Terimakasih',
                            text: 'Data Berhasil Di Batalkan',
                            type: 'success',
                            buttons: false,
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    }
                });
            } else {
                swal("Cancelled", "Your imaginary file is safe :)", "error");
            }
        });
    });
    $('#tablebayar').on('click', '.hapus', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Apakah kamu yakin?',
            text: 'Akan menghapus data ini!',
            type: 'warning',
            buttons: true,
            dangerMode: true,
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_bayar/crud_bayar.php?pg=hapus',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil Hapus',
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