<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>

<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i>Data Santri Sowan</h1>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Data Santri Sowan</h4>
                <div class="card-header-action">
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
                                <th>Nama Santri</th>
                                <th>Hari & Tanggal</th>
                                <th>Nama Kiai</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query untuk mendapatkan data santri beserta semua sesi yang didaftarkan
                            $query = mysqli_query($koneksi, "
                                SELECT santri.id_santri, santri.nama_santri,
                                       GROUP_CONCAT(DISTINCT sesi.nama_sesi SEPARATOR ' & ') as semua_sesi,
                                       GROUP_CONCAT(DISTINCT DATE_FORMAT(jadwal_harian.tanggal, '%d-%m-%Y') SEPARATOR ', ') as semua_tanggal,
                                       GROUP_CONCAT(DISTINCT kiai.nama_kiai SEPARATOR ' & ') as semua_kiai,
                                       COUNT(santri_sowan.id) as jumlah_sowan
                                FROM santri
                                INNER JOIN santri_sowan ON santri.id_santri = santri_sowan.santri_id
                                LEFT JOIN jadwal_harian ON santri_sowan.jadwal_id = jadwal_harian.id 
                                LEFT JOIN kiai ON jadwal_harian.kiai_id = kiai.id
                                LEFT JOIN sesi ON jadwal_harian.sesi_id = sesi.id
                                GROUP BY santri.id_santri
                                HAVING jumlah_sowan > 0
                                ORDER BY santri_sowan.id ASC");

                            if (mysqli_num_rows($query) > 0) {
                                $no = 0;
                                while ($sowann = mysqli_fetch_array($query)) {
                                    $no++;
                            ?>
                                    <tr>
                                        <td><input type='checkbox' name='cekpilih[]' class='cekpilih' id='cekpilih-<?= $no ?>' value="<?= $sowann['id'] ?>"></td>
                                        <td><?= $no; ?></td>
                                        <td><?= $sowann['nama_santri'] ?></td>
                                        <td><?= $sowann['semua_sesi'] ?> / <?= $sowann['semua_tanggal'] ?></td>
                                        <td><?= $sowann['semua_kiai'] ?></td>


                                    </tr>
                            <?php
                                } // end while
                            } else {
                                echo '<tr><td colspan="7" class="text-center">Tidak ada data sowan</td></tr>';
                            }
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
                    data: 'id_daftar=' + id,
                    success: function(data) {
                        swal({
                            title: 'Sukses !!',
                            text: 'Data  Berhasil disimpan',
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