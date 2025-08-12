<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-check"></i> Status Pendaftaran Diterima</h1>
		
    </div>
</div>
	

	
  <div class="section-header">
<?php if (isset($_GET['id']) == '') { ?>

<div class="row">
        
		<div class="col-md-12">
		<form id="form-kelas" method="post">
          <div class="tile">
		  
				<div class="row">
				<div class="col-md-4">
					<h3 class="tile-title">Data PSB Diterima</h3>
					<div class="card-header-action">
					<a class="btn btn-sm btn-info" href="mod_siswa/export_excel.php" role="button"><i class="fa fa-download"></i></a>
					 
	</div>
				</div>
				<div class="col-md-2">
					<select class="form-control select2" style="width: 100%" name="kelas" hidden>
											<option value=""></option>
											
											<?php
											$query = mysqli_query($koneksi, "SELECT id_jenjang,nama_jenjang,kode FROM jenjang where status in('1')");
											while ($kelas = mysqli_fetch_array($query)) {
											?>
												<option value="<?= $kelas['id_jenjang'] ?>"><?= $kelas['kode'] ?> <?= $kelas['nama_jenjang'] ?></option>
											<?php } ?>
										</select>
				</div>
				<div class="col-md-2">
					<select class="form-control select2" style="width: 100%" name="no_daftar" hidden>
											<option value=""></option>
											
											
										</select>
					<select class="form-control select2" style="width: 100%" name="status" hidden>
											<option value="1"></option>
											
											
										</select>
					<select class="form-control select2" style="width: 100%" name="jenis" hidden>
											<option value=""></option>
											
											
										</select>
				</div>
				<div class="col-md-4">

				</div>
				<div class="col-md-2">
				
			   </div>
				
				</div>
			
			<hr>
              <div class="table-responsive">
                
                    <table style="font-size: 12px" class="table table-striped table-sm table-bordered" cellspacing="0" id="example">
                        <thead>
                            <tr>
                                <th>
								<input type='checkbox' id='ceksemua'></th>
								<th class="text-center">
								No
								</th>
								<th>No Daftar</th>
								<th>NISN</th>
								<th>Password</th>
								<th>Nama Pendaftar</th>
								<th>Unit</th>
								<th>No Hp</th>
								<th>Asrama</th>
								<th>Status</th>
								<th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php
                             $query = mysqli_query($koneksi, "select id_siswa, no_daftar, nisn, password, nama_siswa, no_hp, jenis, jurusan, status_tinggal_siswa, siswa.status,jurusan1.nama_jurusan from siswa left JOIN jurusan1 ON siswa.status_tinggal_siswa=jurusan1.id_jurusan WHERE siswa.status=1 and siswa.jenis=1 ");
                            $no = 0;
                            while ($daftar = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
                                   <td><input type='checkbox' name='cekpilih[]' class='cekpilih' id='cekpilih-<?= $no ?>' value="<?= $daftar['id_siswa'] ?>"></td>
									<td><?= $no; ?></td>
                                    <td><?= $daftar['no_daftar'] ?></td>
									<td><?= $daftar['nisn'] ?></td>
									<td><?= $daftar['password'] ?></td>
                                    <td><?= $daftar['nama_siswa'] ?></td>
                                    <td><?= $daftar['jurusan'] ?></td>
                                    <td>
                                        <i class="fa fa-whatsapp text-success   "></i>
                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=62<?= $daftar['no_hp'] ?>&text=Terima kasih telah mendaftar di <?= $setting['nama_sekolah'] ?>. Silahkan Login untuk melengkapi formulir pendaftaran dengan username *<?= $daftar['nisn'] ?>%2A%0Apassword%20%3A%20%2A<?= $daftar['password'] ?>%2A">
                                            <?= $daftar['no_hp'] ?></a>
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
                                        
                                    </td>
                                </tr>
                               
                            <?php }
                            ?>
						</tbody>
	</table>
</div>
					</div>
				
				</form>
			</div>
		</div>
<?php } ?>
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