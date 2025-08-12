<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>

<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Pendaftar Diterima</h1>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Data Pendaftar Diterima</h4>
                <div class="card-header-action">
                    <button type="button" id="btnhapus" class="btn btn-sm btn-danger"><i class="fa fa-trash    "></i> Hapus santri</button>
                    &nbsp;
                    <a class="btn btn-sm btn-info" href="mod_santri/export_excel.php" role="button"><i class="fa fa-download"></i></a>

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
                                <th>Ket.Sowan</th>
                                <th>Ket.Mukim</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($koneksi, "select id_santri, nis, no_daftar, nisn, password, nama_santri,  no_hp, jenis, lembaga_formall, ordaa, ket_sowan, ket_mukim, blok_santri, no_blok, santri.status,lembaga_formal.nama_lembagaformal from santri left JOIN lembaga_formal ON santri.lembaga_formall=lembaga_formal.id_formal where santri.jenis in(1) and santri.status in(1)");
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
                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_pondok'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?>%2A">
                                            <?= $daftar['no_hp'] ?></a>
                                    </td>
                                    <td><?= $daftar['lembaga_formall'] ?></td>
                                    <td><?= $daftar['ordaa'] ?></td>
                                    <td><?= $daftar['blok_santri'] ?> / <?= $daftar['no_blok'] ?></td>
                                    <td><?= $daftar['ket_sowan'] ?></td>
                                    <td><?= $daftar['ket_mukim'] ?></td>
                                    <td>
                                        <?php if ($daftar['status'] == 1) { ?>
                                            <a data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success">Sudah diterima</a>
                                            <!--<button data-id="<?= $daftar['id_santri'] ?>" class="aktif btn-sm btn btn-success" >Sudah diterima</i></button>			-->
                                        <?php } else { ?>
                                            <a data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-warning">pending</a>
                                            <!--<button data-id="<?= $daftar['id_santri'] ?>" class="tidakaktif btn-sm btn btn-warning">Sedang diverifikasi</i></button>-->

                                        <?php } ?>
                                    </td>

                                    <td>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="validasi akhir" href="?pg=validasi&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-window-restore    "></i></a>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="detail santri" href="?pg=ubahsantri&id=<?= enkripsi($daftar['id_santri']) ?>" class="btn btn-sm btn-info"><i class="fa fa-edit    "></i></a>
                                        <!-- Button trigger modal -->
                                        <iframe name='printdaftar<?= $daftar['nisn'] ?>' src='mod_santri/print_daftar.php?id=<?= enkripsi($daftar['id_santri']) ?>' style='border:none;width:1px;height:1px;'></iframe>
                                        <button onclick="frames['printdaftar<?= $daftar['nisn'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i>Cetak</button>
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
                                message: "Silahkan Lanjut Kerja...",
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
</script>

<script>
    $('#example').on('click', '.aktif', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Pringatan !!!',
            text: 'Anda Akan Merubah Status Santri',
            type: 'info',

            showCancelButton: true,
            confirmButtonText: "Yes, Ubah!",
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
                            text: 'Data  Berhasil di Ubah',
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
            title: "Are you sure?",
            text: 'Anda Akan Merubah Status Santri?? ',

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
                    url: 'mod_santri/crud_daftar.php?pg=aktif',
                    method: "POST",
                    data: 'id_santri=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil di Ubah',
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