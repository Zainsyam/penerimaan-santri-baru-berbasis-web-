<!-- Tambahkan di bagian head atau sebelum script -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

<style>
    #calendar {
        min-height: 600px;
        /* Atur tinggi minimum */
    }

    .fc-event {
        cursor: pointer;
        padding: 2px 3px;
        font-size: 0.80em;


    }

    .fc-daygrid-event-dot {
        display: none !important;
    }

    .fc-event-title {
        white-space: pre-line;
    }
</style>

<div class="app-title">
    <div>
        <h1><i class="fa fa-calendar"></i> Jadwal Sowan Pengasuh</h1>
        <p>Selamat Datang <b><?= $santri['nama_santri'] ?> </b>Silahkan Memilih Jadwal Sowan untuk melakukan Sowan kepada Pengasuh</p>
    </div>
    <ul class="app-breadcrumb breadcrumb">
        <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        <li class="breadcrumb-item"><a href=".">Dashboard</a></li>
        <li class="breadcrumb-item"><a>Jadwal Sowan</a></li>
    </ul>
</div>
<div class="row">
    <div class="col-12 col-sm-12 col-lg-12">

        <div class="row gutters-sm">
            <div class="col-md-8 mb-5">
                <div class="card">
                    <div class="card author-box">
                        <div class="card-header">
                            <h2 style="text-align:center;">Jadwal Sowan Pengasuh</h2>
                            <h5 style="text-align:center;">Halo, <?= $santri['nama_santri'] ?></h5>
                            <p style="text-align:center;">Silakan pilih sesi yang ada pada kolom tanggal untuk Sowan Ke Pengasuh.</p>
                        </div>
                        <div class="card-body">
                            <div id="calendar"></div>
                        </div>
                        <div class="card-footer">
                            <p style="text-align:center;">Jika ada pertanyaan, silakan hubungi pengurus pesantren.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card mb-3">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title mb-0">Data Anda Sowan</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="example">
                                <thead>

                                    <tr>
                                        <th class="text-center">
                                            #
                                        </th>
                                        <th>Sesi Sowan</th>
                                        <th>Jadwal Sowan</th>
                                        <th>Nama Kiai</th>
                                        <th>Nama Santri</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($koneksi, "
                                        SELECT santri_sowan.*, jadwal_harian.tanggal, sesi.nama_sesi, sesi.waktu_mulai, sesi.waktu_selesai, kiai.nama_kiai 
                                        FROM santri_sowan 
                                        LEFT JOIN jadwal_harian ON santri_sowan.jadwal_id = jadwal_harian.id 
                                        LEFT JOIN kiai ON jadwal_harian.kiai_id = kiai.id
                                        LEFT JOIN sesi ON jadwal_harian.sesi_id = sesi.id
                                        WHERE santri_sowan.santri_id = '" . $santri['id_santri'] . "'");
                                    $no = 0;
                                    while ($sowann = mysqli_fetch_array($query)) {
                                        $no++;
                                    ?>
                                        <tr>
                                            <td><?= $no; ?></td>
                                            <td><?= $sowann['nama_sesi'] ?> dari Jam <?= $sowann['waktu_mulai'] ?> s/d <?= $sowann['waktu_selesai'] ?> </td>
                                            <td><?= date('d-m-Y', strtotime($sowann['tanggal'])) ?></td>
                                            <td><?= $sowann['nama_kiai'] ?></td>
                                            <td><?= $santri['nama_santri'] ?></td>
                                            <td>
                                                <button data-id="<?= $sowann['id'] ?>" class="hapus btn btn-danger">Hapus</button>
                                                <!-- Button trigger modal -->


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
                                                                    <input type="hidden" value="<?= $sowann['id'] ?>" name="id" class="form-control" required="">
                                                                    <div class="form-group">
                                                                        <label>Nama Biaya</label>
                                                                        <input type="text" name="nama_kiai" value="<?= $sowann['nama_kiai'] ?>" class="form-control" required="">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Status Santri</label>
                                                                        <input type="text" name="statuss" value="<?= $sowann['statuss'] ?>" class="form-control" required="">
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
                                                            url: 'content/crud_sowan.php?pg=hapus',
                                                            method: "POST",
                                                            data: 'id=' + id,
                                                            success: function(data) {
                                                                swal({
                                                                    title: 'success',
                                                                    text: 'Data anda telah dihapus!',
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

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
   document.addEventListener('DOMContentLoaded', function() {
        var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
            initialView: 'dayGridMonth',
            events: 'content/get_jadwal.php',
            eventClick: function(info) {
                info.jsEvent.preventDefault();

                let event = info.event;
                let jadwal_id = event.extendedProps.jadwal_id;
                let isFull = event.extendedProps.full;
                let isRegistered = event.extendedProps.registered;
                let namaKiai = event.extendedProps.nama_kiai;
                let tanggalISO = event.startStr;

                let options = {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                };
                let tanggal = new Date(tanggalISO).toLocaleDateString('id-ID', options);

                let url = isRegistered ? 'content/hapus_sowan.php' : 'content/daftar_sowan.php';
                let action = isRegistered ? 'membatalkan' : 'mendaftar';
                let actionText = isRegistered ? 'Batalkan' : 'Daftar';

                swal({
                    title: "Konfirmasi",
                    text: `Apakah Anda ingin ${action} sowan kepada ${namaKiai} pada tanggal ${tanggal}?`,
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonText: `${actionText}`,
                    cancelButtonText: "Batal",
                    closeOnConfirm: false,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: `jadwal_id=${jadwal_id}`,
                            })
                            .then(async (response) => {
                                const rawText = await response.text(); // Baca sebagai teks dulu
                                console.log("Raw Response:", rawText); // Lihat di console browser

                                try {
                                    const data = JSON.parse(rawText);

                                    if (data.success) {
                                        swal({
                                            title: "Berhasil!",
                                            text: data.message,
                                            type: "success",
                                            timer: 2000
                                        });
                                        setTimeout(function() {
                                            window.location.reload();
                                        }, 2000);
                                        // .then(() => location.reload());
                                    } else {
                                        swal({
                                            title: "Gagal",
                                            text: data.message,
                                            type: "error",
                                            timer: 3000
                                        });
                                    }
                                } catch (e) {
                                    console.error("Gagal parsing JSON:", e);
                                    swal({
                                        title: "Error",
                                        text: `Respons tidak valid: ${rawText.substring(0, 100)}...`, // Tampilkan potongan response
                                        type: "error",
                                        timer: 3000
                                    });
                                }
                            })
                            .catch(error => {
                                console.error("Fetch Error:", error);
                                swal({
                                    title: "Koneksi Gagal",
                                    text: "Cek koneksi internet Anda",
                                    type: "error",
                                    timer: 3000
                                });
                            });
                    }
                });
            }
        });
        calendar.render();
    });
</script>