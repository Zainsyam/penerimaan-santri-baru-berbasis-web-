<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-money"></i> Pembayaran</h1>
        <p>Selamat Datang <b><?= $santri['nama_santri'] ?></b> Silahkan Untuk Melakukan Pembayaran</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href=".">Dashboard</a></li>
        <li class="breadcrumb-item"><a>Pembayaran</a></li>
    </ul>
</div>
<div class="row">
    <div class="col-12">
        <div class="card" style="font-size: 11px">
            <div class="card-header">
                <h5 class="text-center">Rincian Biaya Santri Baru</h5>

            </div>
            <div class="card-header" align="center">
                <h4>Biaya Pesantren</h4>
            </div>
            <div class="card-body">
                <div class="table-responsiv">
                    <table class="table table-striped table-sm" id="table-1">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No
                                </th>
                                <th>Nama Biaya</th>
                                <th>Nominal</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "select * from biaya where kategori='Biaya Pesantren'");
                            $no = 0;
                            while ($biaya = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no; ?></td>
                                    <td><?= $biaya['nama_biaya'] ?></td>
                                    <td>Rp. <?= number_format($biaya['jumlah'], 0, ", ", ".") ?></td>
                                </tr>
                            <?php }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-header" align="center">
                    <h4>Hak Milik Santri</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsiv">
                        <table class="table table-striped table-sm" id="table-1">
                            <thead>
                                <tr>
                                    <th class="text-center">
                                        No
                                    </th>
                                    <th>Nama Biaya</th>
                                    <th>Nominal</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "select * from biaya where kategori='Hak Milik'");
                                $no = 0;
                                while ($biaya = mysqli_fetch_array($query)) {
                                    $no++;
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no; ?></td>
                                        <td><?= $biaya['nama_biaya'] ?></td>
                                        <td>Rp. <?= number_format($biaya['jumlah'], 0, ", ", ".") ?></td>
                                    </tr>
                                <?php }
                                ?>
                            </tbody>
                        </table>
                        <table class="table table-striped table-sm" id="table-1">
                            <?php $query = mysqli_query($koneksi, "
                                        SELECT SUM(jumlah) AS total FROM biaya 
                                        ");
                            $total = mysqli_fetch_array($query);


                            ?>
                            <tr>
                                <th>Total Biaya </th>
                                <td></td>
                                <td> Rp.<?= number_format($total['total'], 0, ", ", ".") ?></td>
                            <tr></tr>
                        </table>
                    </div>
                </div>




            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12 col-sm-12 col-lg-12">
        <div class="card author-box card-primary">
            <div class="card-header">
                <h4>DATA PEMBAYARAN</h4>
                <div class="card-header-action">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modelId">
                        <i class="fa fa-info-circle    "></i> Info Pembayaran
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Info Pembayaran</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <?= $setting['infobayar'] ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahdata">
                        <i class="fa fa-plus-circle    "></i> Tambah Bayar
                    </button> -->
                </div>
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
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No
                                </th>
                                <th>Kode Transaksi</th>
                                <th>Nama santri</th>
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
                                    <td><?= $bayar['ket_bayar'] ?></td>
                                    <td><?= $bayar['tahap'] ?></td>
                                    <td><?= $bayar['tgl_bayar'] ?></td>
                                    <td>
                                        <?php if ($bayar['verifikasi'] == 1) { ?>
                                            <span class="badge badge-success">Pembayaran diterima</span>
                                        <?php } else { ?>
                                            <span class="badge badge-warning">Proses Cek</span>
                                        <?php } ?>
                                    </td>
                                    <td><a target="_blank" class="btn btn-primary btn-sm" href="<?= $url ?>/<?= $bayar['bukti'] ?>" role="button"><i class="fa fa-eye"></i> bukti</a></td>
                                    <td>
                                        <?php if ($bayar['verifikasi'] == 0) { ?>
                                            <button data-id="<?= $bayar['id_bayar'] ?>" class="hapus btn btn-danger btn-sm"><i class="fa fa-trash  "></i> Batal</button>
                                        <?php } else { ?>

                                            <iframe name='printdaftar<?= $bayar['id_bayar'] ?>' src='content/print_kwitansi.php?id=<?= enkripsi($bayar['id_bayar']) ?>' style='border:none;width:1px;height:1px;'></iframe><button onclick="frames['printdaftar<?= $bayar['id_bayar'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i>Cetak</button>
                                            <a target="_blank" href="content/pdf_kwitansi.php?id=<?= enkripsi($bayar['id_bayar']) ?>" class="btn btn-primary btn-sm"><i class="fa fa-download    "></i></a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php }
                            ?>
                        </tbody>
                    </table>

                </div>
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
<script>
    var cleaveI = new Cleave('.uang', {
        numeral: true
    });
</script>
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
                    url: 'content/crud_bayar.php?pg=tambah',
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
            url: 'content/crud_bayar.php?pg=tambah',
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
                        text: 'Pembayaran telah berhasil, menunggu verifikasi dari bendahara PSB',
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
            text: 'Anda Akan Menghapus Pembayaran?',
            type: 'info',

            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'content/crud_bayar.php?pg=hapus',
                    method: "POST",
                    data: 'id_bayar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil di Hapus',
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