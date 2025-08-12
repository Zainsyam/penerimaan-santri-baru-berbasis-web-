<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<!-- Modal -->
<div class="app-title">
    <div>
        <h1><i class="fa fa-book"></i> Data Pendaftar Diterima</h1>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
			<div class="card-header text-white" style="background-color: #00a65a">
                <h4>Data Pendaftar
				
					<a class="btn btn-sm btn-warning" href="mod_siswa/export_excel.php" role="button"><i class="fa fa-download"></i></a>
					<iframe name='printdaftar2' src='mod_siswa/alldaftar.php' style='border:none;width:1px;height:1px;'></iframe><button onclick="frames['printdaftar2'].print()" class='btn btn-sm btn-flat btn-warning'><i class='fa fa-print'></i></button></td>
				</h4>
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
								<th>NISN</th>
								<th>Password</th>
                                <th>Nama Pendaftar</th>
								<th>Unit</th>
                                <th>No Hp</th>
                                <th>Lembaga Formal</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                             $query = mysqli_query($koneksi, "select id_siswa, no_daftar, nisn, password, nama_siswa, no_hp_wali, jenis, jurusan, status_tinggal_siswa, siswa.status,jurusan1.nama_jurusan from siswa left JOIN jurusan1 ON siswa.status_tinggal_siswa=jurusan1.id_jurusan WHERE siswa.status=1");
                            $no = 0;
                            while ($daftar = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
									<td><?= $no; ?></td>
                                    <td><?= $daftar['no_daftar'] ?></td>
									<td><?= $daftar['nisn'] ?></td>
									<td><?= $daftar['password'] ?></td>
                                    <td><?= strtoupper($daftar['nama_siswa']) ?></td>
                                    <td><?= $daftar['jurusan'] ?></td>
                                    <td>
                                        <i class="fa fa-whatsapp text-success   "></i>
                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp_wali'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_sekolah'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?>%2A">
                                            <?= $daftar['no_hp_wali'] ?></a>
                                    </td>
									<td><?= $daftar['nama_jurusan'] ?></td>
                                    
                                    <td>
                                        <?php if ($daftar['status'] == 1) { 
										?>
                                            <button data-id="<?= $daftar['id_siswa'] ?>" class="aktif btn-sm btn btn-success" >Diterima</i></button>
                                        <?php } else { ?>
                                             <button data-id="<?= $daftar['id_siswa'] ?>" class="tidakaktif btn-sm btn btn-danger">Pending</i></button>
                                        <?php } ?>
                                    </td>
									
                                    <td>
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="detail siswa" href="?pg=ubahsiswa&id=<?= enkripsi($daftar['id_siswa']) ?>" class="btn btn-sm btn-info"><i class="fa fa-edit    "></i></a>
                                        <!-- Button trigger modal -->
                                        <iframe name='printdaftar<?= $daftar['nisn'] ?>' src='mod_siswa/print_daftar.php?id=<?= enkripsi($daftar['id_siswa']) ?>' style='border:none;width:1px;height:1px;'></iframe>
										<button onclick="frames['printdaftar<?= $daftar['nisn'] ?>'].print()" class='btn btn-sm btn-flat btn-info'><i class='fa fa-print'></i>Cetak</button></td>
										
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


<script>
	  $('#example').on('click', '.aktif', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
      		title: 'Pringatan !!!',
            text: 'Anda Akan Merubah Status Siswa',
            type: 'info',
		
      		showCancelButton: true,
      		confirmButtonText: "Yes, Rubah!",
      		cancelButtonText: "No, cancel plx!",
      		closeOnConfirm: false,
      		closeOnCancel: false
      	}, function(isConfirm) {
      		if (isConfirm) {
      			$.ajax({
                    url: 'mod_siswa/crud_daftar.php?pg=tidakaktif',
		   
                    method: "POST",
                    data: 'id_siswa=' + id,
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
      		title: "Are you sure?",
      		text: 'Anda Akan Merubah Status Siswa?? ',
            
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
                    url: 'mod_siswa/crud_daftar.php?pg=aktif',
                    method: "POST",
                    data: 'id_siswa=' + id,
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
