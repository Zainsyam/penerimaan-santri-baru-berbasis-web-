<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-th-list"></i> Data jadwal sowan</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">

    </ul>
</div>


<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Data jadwal sowan</h4>
                <button type="button" class="btn btn-icon icon-left btn-sm " data-toggle="modal" data-target="#tambahdata">
                    <i class="fa fa-edit"></i> Tambah Data
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table style="font-size: 12px" class="table table-striped table-sm" id="example">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    No
                                </th>
                                <th>Nama Kiai</th>
                                <th>Tanggal Sowan</th>
                                <th>Nama Sesi</th>
                                <th>Waktu Sesi</th>
                                <th>Limit Sowan</th>
                                <th>Limit Terpakai</th>
                                <th>Asisten Pengasuh</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php
    $query = mysqli_query($koneksi, "
        SELECT 
            jh.id,
            jh.tanggal,
            jh.kiai_id,
            jh.sesi_id,
            s.nama_sesi,
            s.waktu_mulai,
            s.waktu_selesai,
            k.nama_kiai,
            jh.limit_sowan,
            u.nama_user,
            (SELECT COUNT(*) FROM santri_sowan WHERE jadwal_id = jh.id) AS terpakai
        FROM jadwal_harian jh
        LEFT JOIN kiai k ON jh.kiai_id = k.id
        LEFT JOIN sesi s ON jh.sesi_id = s.id
        LEFT JOIN user u ON jh.dibuat_oleh = u.id_user");
    $no = 0;
    while ($jadwalsowan = mysqli_fetch_array($query)) {
        $no++;
    ?>

        <tr>
            <td><?= $no; ?></td>
            <td><?= $jadwalsowan['nama_kiai'] ?></td>
            <td><?= date('d-m-Y', strtotime($jadwalsowan['tanggal'])) ?></td>
            <td><?= $jadwalsowan['nama_sesi'] ?></td>
            <td><?= $jadwalsowan['waktu_mulai'] ?> s/d <?= $jadwalsowan['waktu_selesai'] ?></td>
            <td><?= $jadwalsowan['limit_sowan'] ?></td>
            <td><?= $jadwalsowan['terpakai'] ?></td> <!-- Kolom baru untuk limit terpakai -->
            <td><?= $jadwalsowan['nama_user'] ?></td>
            <td>
                <button data-id="<?= $jadwalsowan['id'] ?>" class="hapus btn btn-sm btn-danger"><i class="fa fa-trash"></i>Hapus</button>
            </td>
        </tr>



                                <!-- Modal -->
                                <div class="modal fade" id="modal-edit<?= $jadwalsowan['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">

                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                            <form id="form-edit<?= $jadwalsowan['id'] ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">UBAH JADWAL SOWAN</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" value="<?= $jadwalsowan['id'] ?>" name="id" class="form-control" required>

                                                    <!-- Select Kiai -->
                                                    <div class="form-group">
                                                        <label>Nama Kiai</label>
                                                        <select class='form-control' name='kiai_id' required>
                                                            <option value=''>Pilih Kiai</option>
                                                            <?php
                                                            $query22 = mysqli_query($koneksi, "SELECT id, nama_kiai FROM kiai");
                                                            while ($kiai = mysqli_fetch_assoc($query22)) {
                                                                $selected = ($jadwalsowan['kiai_id'] == $kiai['id']) ? 'selected' : '';
                                                                echo "<option value='{$kiai['id']}' $selected>{$kiai['nama_kiai']}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Nama Sesi</label>
                                                        <select class='form-control' name='sesi_id' required>
                                                            <option value=''>Pilih Sesi</option>
                                                            <?php
                                                            $query23 = mysqli_query($koneksi, "SELECT id, nama_sesi FROM sesi");
                                                            while ($sesi = mysqli_fetch_assoc($query23)) {
                                                                $selected = ($jadwalsowan['sesi_id'] == $sesi['id']) ? 'selected' : '';
                                                                echo "<option value='{$sesi['id']}' $selected>{$sesi['nama_sesi']}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <!-- Input Tanggal -->
                                                    <div class="form-group">
                                                        <label>Tanggal</label>
                                                        <input class="form-control" type="date"
                                                            value="<?= date('Y-m-d', strtotime($jadwalsowan['tanggal'])) ?>"
                                                            name="tanggal" required>
                                                    </div>

                                                    <!-- Input Limit -->
                                                    <div class="form-group">
                                                        <label>Limit</label>
                                                        <input onkeypress="return hanyaAngka(event)"
                                                            maxlength="5" minlength="1"
                                                            type="text" name="limit_sowan"
                                                            class="form-control"
                                                            value="<?= $jadwalsowan['limit_sowan'] ?>"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                </td>
                                </tr>
                                <script>
                                    // Untuk menangani klik tombol edit (jika diperlukan)
                                    $(document).on('click', '.btn-edit', function() {
                                        var id = $(this).data('id');
                                        // Jika perlu aksi khusus saat modal dibuka
                                        console.log("Edit jadwal ID:", id);
                                    });
                                </script>

                                <script>
                                    // Untuk handle form edit
                                    $(document).on('submit', '[id^="form-edit"]', function(e) {
                                        e.preventDefault();

                                        var form = $(this);
                                        var formId = form.attr('id').split('-')[1];

                                        // Tampilkan loading
                                        Swal.fire({
                                            title: 'Memproses...',
                                            html: 'Sedang menyimpan perubahan',
                                            allowOutsideClick: false,
                                            didOpen: () => {
                                                Swal.showLoading();
                                            }
                                        });

                                        $.ajax({
                                            type: 'POST',
                                            url: 'mod_jadwalsowan/crud_jadwalsowan.php?pg=ubah',
                                            data: form.serialize(),
                                            dataType: 'json',
                                            success: function(response) {
                                                if (response.status === 'success') {
                                                    Swal.fire({
                                                        title: 'Berhasil!',
                                                        text: response.message,
                                                        icon: 'success',
                                                        timer: 1500,
                                                        showConfirmButton: false
                                                    }).then(() => {
                                                        location.reload();
                                                    });
                                                } else {
                                                    Swal.fire({
                                                        title: 'Gagal!',
                                                        text: response.message,
                                                        icon: 'error'
                                                    });
                                                }
                                            },
                                            error: function(xhr) {
                                                Swal.fire({
                                                    title: 'Error!',
                                                    text: 'Terjadi kesalahan: ' + xhr.statusText,
                                                    icon: 'error'
                                                });
                                                console.error(xhr.responseText);
                                            }
                                        });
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


    <!-- Modal -->
    <div class="modal fade" id="tambahdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="form-tambah">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data jadwal sowan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Kiai</label>
                            <select class='form-control' name='kiai_id' required>
                                <option value=''>Pilih Kiai</option>
                                <?php
                                // Ambil data kiai dari database
                                $query = mysqli_query($koneksi, "SELECT id, nama_kiai FROM kiai");

                                while ($kiai = mysqli_fetch_assoc($query)) {
                                    // Cek apakah kiai ini dipilih sebelumnya (untuk edit data)
                                    $selected = (isset($jadwalsowan['kiai_id']) && $jadwalsowan['kiai_id'] == $kiai['id']) ? 'selected' : '';

                                    // Tampilkan option
                                    echo "<option value='{$kiai['id']}' $selected>{$kiai['nama_kiai']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sesi</label>
                            <select class='form-control' name='sesi_id' required>
                                <option value=''>Pilih sesi</option>
                                <?php
                                // Ambil data kiai dari database
                                $query = mysqli_query($koneksi, "SELECT id, nama_sesi FROM sesi ORDER BY nama_sesi");

                                while ($sesi = mysqli_fetch_assoc($query)) {
                                    // Cek apakah kiai ini dipilih sebelumnya (untuk edit data)
                                    $selected = (isset($jadwalsowan['sesi_id']) && $jadwalsowan['sesi_id'] == $sesi['id']) ? 'selected' : '';

                                    // Tampilkan option
                                    echo "<option value='{$sesi['id']}' $selected>{$sesi['nama_sesi']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required="">
                        </div>
                        <div class="form-group">
                            <label>Limit</label>
                            <input onkeypress="return hanyaAngka(this);" type="text" name="limit_sowan" class="form-control" required="">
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

    <div class="col-md-6">
        <div class="card">

            <div class="tile">

                <div class="card-header">
                    <h2 style="text-align:center;">Jadwal Sowan Pengasuh</h2>
                </div>
                <div class="card-body">
                    <div id="calendar"></div> <!-- Tambahkan fixed height -->
                </div>
                <div class="card-footer">
                    <h5>jika ada kendala tolong hubungi admin</h5>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                            initialView: 'dayGridMonth',
                            events: 'mod_jadwalsowan/get_jadwal.php',
                            eventContent: function(arg) {
                                // Custom tampilan event
                                let titleEl = document.createElement('div');
                                titleEl.innerHTML = `<strong>${arg.event.title}</strong>`;

                                let kuotaEl = document.createElement('div');
                                kuotaEl.innerHTML = `<small>${arg.event.extendedProps.kuota}</small>`;
                                kuotaEl.style.marginTop = '6px';

                                let arrayOfDomNodes = [titleEl];
                                return {
                                    domNodes: arrayOfDomNodes
                                };
                            },

                        });
                        calendar.render();
                    });
                </script>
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
            url: 'mod_jadwalsowan/crud_jadwalsowan.php?pg=tambah',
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

    // Hapus duplikasi event handler dan gunakan yang sudah diperbaiki sebelumnya
    $('#example').on('click', '.hapus', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Penghapusan',
            html: '<div style="text-align:left">' +
                '<p>Anda akan menghapus jadwal ini. Tindakan ini akan:</p>' +
                '<ul>' +
                '<li>Menghapus jadwal sowan</li>' +
                '<li>Memindahkan santri ke jadwal lain yang tersedia</li>' +
                '</ul>' +
                '<p><b>Lanjutkan?</b></p></div>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus & Pindahkan',
            cancelButtonText: 'Batalkan',
            confirmButtonColor: '#0dba86ff',
            cancelButtonColor: '#ccc90bff',
            reverseButtons: true,
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return $.ajax({
                    url: 'mod_jadwalsowan/crud_jadwalsowan.php?pg=hapus',
                    method: 'POST',
                    data: {
                        id: id
                    },
                    dataType: 'json'
                }).then(response => {
                    if (!response) {
                        throw new Error('Tidak ada respon dari server');
                    }
                    return response;
                }).catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error.statusText || error.message}`
                    );
                    return false;
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                if (result.value) {
                    if (result.value.status === 'success') {
                        // Format pesan sukses
                        let messageParts = result.value.message.split(':');
                        let mainMessage = messageParts[0];
                        let details = messageParts[1] || '';

                        let htmlContent = `<div style="text-align:left">
                        <p><b>${mainMessage}</b></p>`;

                        if (details) {
                            htmlContent += '<ul>';
                            details.split(',').forEach(detail => {
                                if (detail.trim()) {
                                    htmlContent += `<li>${detail.trim()}</li>`;
                                }
                            });
                            htmlContent += '</ul>';
                        }
                        htmlContent += '</div>';

                        Swal.fire({
                            title: 'Berhasil!',
                            html: htmlContent,
                            icon: 'success',
                            confirmButtonText: 'Tutup'
                        }).then(() => {
                            location.reload();
                        });
                    } else if (result.value.status === 'error') {
                        // Menampilkan pesan error dari PHP
                        Swal.fire({
                            title: 'Gagal!',
                            text: result.value.message,
                            icon: 'error',
                            confirmButtonText: 'Mengerti'
                        });
                    }
                }
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                Swal.fire(
                    'Dibatalkan',
                    'Penghapusan jadwal dibatalkan',
                    'info'
                );
            }
        }).catch(error => {
            Swal.fire(
                'Error!',
                'Terjadi kesalahan saat memproses permintaan',
                'error'
            );
        });
    });
</script>
<script>
    function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;
        return true;
    }
</script>