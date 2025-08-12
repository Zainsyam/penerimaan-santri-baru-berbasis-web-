<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>

<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Seluruh Data Pendaftar</h1>
    </div>
</div>
<?php if (isset($_GET['status_santri']) == '') { ?>
    <div class="modal fade" id="importdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <form id="form-import">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Data</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="file">Import File Excel</label>
                            <input type="file" class="form-control-file" name="file" id="file" placeholder="" aria-describedby="helpfile" required>
                            <small id="helpfile" class="form-text text-muted">File harus .xls</small>
                        </div>

                        <p><a href="template_excel/importdaftar.xls">Download Format</a></p>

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
                    <h4>Data Pendaftar</h4>
                    <div class="card-header-action">
                    <ul class="app-breadcrumb breadcrumb">
                        <button type="button" id="btnhapus" class="btn btn-danger"><i class="fa fa-trash    "></i> Hapus Santri</button>
                    </ul>
                        

                    </div>

                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table style="font-size: 12px" class="table table-striped table-sm" id="example">
                            <thead>
                                <tr>
                                    <th><input type='checkbox' id='ceksemua'></th>
                                    <th class="text-center">
                                        No
                                    </th>
                                    <th>No Daftar</th>
                                    <th>NIS</th>
                                    <th>NISN</th>
                                    <th>Password</th>
                                    <th>Nama Santri</th>
                                    <th>No Hp</th>
                                    <th>Lembaga Formal</th>
                                    <th>ORDA</th>
                                    <th>Kamar</th>
                                    <th>Ket. Sowan</th>
                                    <th>Ket. Mukim</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "select id_santri, no_daftar, nis, nisn, password, nama_santri,  no_hp, jenis, lembaga_formall, ordaa, seragam_hadiran, seragam_olahraga, ket_seragam, ket_sowan, ket_mukim, blok_santri, created_at, no_blok, santri.status,lembaga_formal.nama_lembagaformal from santri left JOIN lembaga_formal ON santri.lembaga_formall=lembaga_formal.id_formal");
                                $no = 0;
                                while ($daftar = mysqli_fetch_array($query)) {
                                    $no++;
                                ?>
                                    <tr>
                                        <td><input type='checkbox' name='cekpilih[]' class='cekpilih' id='cekpilih-<?= $no ?>' value="<?= $daftar['id_santri'] ?>"></td>
                                        <td><?= $no; ?></td>
                                        <td><?= $daftar['no_daftar'] ?></td>
                                        <td><?= $daftar['nis'] ?></td>
                                        <td><?= $daftar['nisn'] ?></td>
                                        <td><?= $daftar['password'] ?></td>
                                        <td><?= $daftar['nama_santri'] ?></td>

                                        <td>
                                            <i class="fa fa-whatsapp text-success   "></i>
                                            <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_pondok'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?> dan silahkan bergabung ke grup https://chat.whatsapp.com/GZZkGpahNtbJAfUyGmiKZB %2A">
                                                <?= $daftar['no_hp'] ?></a>
                                        </td>
                                        <td><?= $daftar['lembaga_formall'] ?></td>
                                        <td><?= $daftar['ordaa'] ?></td>
                                        <td><?= $daftar['blok_santri'] ?> / <?= $daftar['no_blok'] ?></td>
                                        <td><?= $daftar['ket_sowan'] ?></td>
                                        <td><?= $daftar['ket_mukim'] ?></td>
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


                                        <td>
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="validasi akhir" href="?pg=validasi&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-window-restore    "></i></a>
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="detail santri" href="?pg=ubahsantri&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-edit    "></i></a>
                                            <!-- Button trigger modal -->
                                            
                                        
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

<?php } else {  ?>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header text-white" style="background-color: #00a65a">
                    <h4>Data Pendaftar Status <? $santri('ket_mukim == "mukim"') ?> </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table style="font-size: 12px" class="table table-striped table-sm" id="example">
                            <thead>
                                <tr>
                                    <th><input type='checkbox' id='ceksemua'></th>
                                    <th class="text-center">
                                        No
                                    </th>
                                    <th>No Daftar</th>
                                    <th>NISN</th>
                                    <th>NIS</th>
                                    <th>Password</th>
                                    <th>Nama Pendaftar</th>
                                    <th>kelengkapan berkas</th>
                                    <th>No Hp</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "select id_santri, no_daftar, nis, nisn, password, nama_santri, no_hp, status, ket_mukim, jenis from santri where ket_mukim='mukim'and jenis in(1) and status in(1) ");
                                $no = 0;
                                while ($daftar = mysqli_fetch_array($query)) {
                                    $no++;

                                ?>
                                    <tr>
                                        <td><input type='checkbox' name='cekpilih[]' class='cekpilih' id='cekpilih-<?= $no ?>' value="<?= $daftar['id_santri'] ?>"></td>
                                        <td><?= $no; ?></td>
                                        <td><?= $daftar['no_daftar'] ?></td>
                                        <td><?= $daftar['nis'] ?></td>
                                        <td><?= $daftar['nisn'] ?></td>
                                        <td><?= $daftar['password'] ?></td>
                                        <td><?= $daftar['nama_santri'] ?></td>
                                        <td>
                                            <?php if ($daftar['file_kk'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Kartu Keluarga" href="../<?= $daftar['file_kk'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-check"></i></a><?php } ?>
                                            <?php if ($daftar['file_ijazah'] <> null) { ?><a data-toggle="tooltip" data-placement="top" title="" data-original-title="Ijazah/SKl" href="../<?= $daftar['file_ijazah'] ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-book"></i></a><?php } ?>
                                        </td>

                                        <td>
                                            <i class="fa fa-whatsapp text-success   "></i>
                                            <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_pondok'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?>%2A">
                                                <?= $daftar['no_hp'] ?></a>
                                        </td>

                                        <td>
                                            <?php if ($daftar['status'] == 1) { ?>
                                                <button data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success">Diterima</i></button>


                                            <?php } else { ?>
                                                <button data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-danger">Pending</i></button>

                                            <?php } ?>
                                        </td>

                                        <td>
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="detail santri" href="?pg=ubahsantri&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-edit    "></i></a>
                                            <!-- Button trigger modal -->
                                            <iframe name='printdaftar<?= $daftar['nisn'] ?>' src='mod_santri/print_daftar.php?id=<?= enkripsi($daftar['id_santri']) ?>' style='border:none;width:1px;height:1px;'></iframe><button onclick="frames['printdaftar<?= $daftar['nisn'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i>Cetak</button>
                                        </td>

                                        <!-- Button trigger modal -->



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
<script>
    //CEKBOX DAN HAPUS  
    $('#ceksemua').change(function() {
        $(this).parents('#example:eq(0)').
        find(':checkbox').attr('checked', this.checked);
    });
    $(function() {
        $("#btnhapus").click(function() {
            id_array = new Array();
            i = 0;
            $("input.cekpilih:checked").each(function() {
                id_array[i] = $(this).val();
                i++;
            });
            $.ajax({
                url: "mod_santri/crud_daftar.php?pg=hapusdaftarcheck",
                data: "kode=" + id_array,
                type: "POST",
                success: function(respon) {
                    if (respon == 1) {
                        $("input.cekpilih:checked").each(function() {
                            $(this).parent().parent().remove('.cekpilih').animate({
                                opacity: "hide"
                            }, "slow");
                            $.notify({
                                title: "Hapus Berhasil : ",
                                message: "Silahkan Lanjut Pengecekannya...",
                                icon: 'fa fa-check'
                            }, {
                                type: "info"
                            });
                        })
                    }
                }
            });
            return false;
        })
    });
    //IMPORT FILE PENDUKUNG 
    $('#form-import').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: 'mod_santri/crud_santri.php?pg=import2',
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

                $('#importdata').modal('hide');
                iziToast.success({
                    title: 'Mantap!',
                    message: data,
                    position: 'topRight'
                });
                setTimeout(function() {
                    window.location.reload();
                }, 2000);


            }
        });
    });
</script>
<script>
    $('#form-tambah').submit(function(e) {
        var id = $(this).data('id');
        console.log(id);


        swal({
            title: "Sedang Memeriksa!!",
            text: "Proses Pendaftaran Memerlukan Waktu Kurang lebih 1 Menit. Mohon Menunggu Sampai Selesai",
            type: "warning",
            showCancelButton: false,
            showConfirmButton: false,

            cancelButtonText: "Tidak..Batalkan!",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: 'mod_santri/crud_daftar.php?pg=tambah',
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


    $('#form-tambah').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'mod_santri/crud_daftar.php?pg=tambah',
            data: $(this).serialize(),
            success: function(data) {

                swal({
                    title: 'Sukses !!',
                    text: 'Data  Berhasil disimpan',
                    type: 'success',
                });
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
                $('#tambahdata').modal('hide');
                //$('#bodyreset').load(location.href + ' #bodyreset');
            }
        });
        return false;
    });
</script>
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
                    url: 'mod_santri/crud_daftar.php?pg=hapus',
                    method: "POST",
                    data: 'id_santri=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil dihapus',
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