<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<section class='content'>
	<div class="row">
		<div class="col-md-6">
			<div class="tile">
				<div class="tile-body">
					<form id="form-setting">
						<div class='box box-solid'>
							<div class='box-header with-border'>
								<h3 class='box-title'>TAMPILAN</h3>

							</div><!-- /.box-header -->
							<div class='box-body'>



								<div class='form-group'>
									<div class='row'>
										<div class="col-sm-6 col-md-6">
											<label>
												<h4><b>Logo</b></h4>
											</label>
											<input type='file' name='logo' class='form-control' />
										</div>
										<div class="col-sm-6 col-md-6">
											&nbsp;<br />
											<img src="../<?= $setting['logo'] ?>" class="img-thumbnail" width="100">
										</div>
									</div>
								</div>
								<div class='form-group'>
									<div class='row'>
										<div class='col-md-12'>
											<label>
												<h4><b>Kop Surat</b></h4>
											</label>
											<input type='file' name='kop_surat' class='form-control' />
										</div>
										<div class="col-sm-6 col-md-12">
											&nbsp;<br />
											<img src="../<?= $setting['kop_surat'] ?>" class="img-thumbnail" width="800">
										</div>
									</div>
								</div>
								<div class='form-group'>
									<div class='row'>
										<div class='col-md-12'>
											<label>
												<h4><b>Kop PSB</b></h4>
											</label>
											<input type='file' name='kop' class='form-control' />
										</div>
										<div class="col-sm-6 col-md-12">
											&nbsp;<br />
											<img src="../<?= $setting['kop'] ?>" class="img-thumbnail" width="800">
										</div>
									</div>
								</div>
								<div class='form-group'>
									<div class='row'>
										<div class='col-md-12'>
											<label>
												<h4><b>brosur</b></h4>
											</label>
											<input type='text' name='brosur' value="<?= $setting['brosur'] ?>" class='form-control' required='true' />
										</div>
									</div>
								</div>
								<div class='form-group'>
									<div class='row'>
										<div class='col-md-12'>
											<label>
												<h4><b>Logo PSB</b></h4>
											</label>
											<input type='file' name='logo_psb' class='form-control' />
										</div>
										<div class="col-sm-6 col-md-12">
											&nbsp;<br />
											<img src="../<?= $setting['logo_psb'] ?>" class="img-thumbnail" width="800">
										</div>
									</div>
								</div>
								<div class='form-group'>
									<div class='row'>
										<div class='col-md-12'>
											<label>
												<h4><b>Logo PSB</b></h4>
											</label>
											<input type='file' name='bg_log' class='form-control' />
										</div>
										<div class="col-sm-6 col-md-12">
											&nbsp;<br />
											<img src="../<?= $setting['bg_log'] ?>" class="img-thumbnail" width="800">
										</div>
									</div>
								</div>

							</div><!-- /.box-body -->
						</div><!-- /.box -->
						<div class="tile-footer">
							<button class="btn btn-primary" type='submit' id="save-btn"><i class="fa fa-fw fa-lg fa-check-circle"></i>Simpan</button>&nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="#"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
						</div>
					</form>
				</div>

			</div>
			<script>
				$('.custom-file-input').on('change', function() {
					let fileName = $(this).val().split('\\').pop();
					$(this).next('.custom-file-label').addClass("selected").html(fileName);
				});
				$('#form-setting').on('submit', function(e) {
					e.preventDefault();
					$.ajax({
						type: 'post',
						url: 'mod_setting/crud_setting.php?pg=ubah',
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

							swal({
								title: 'Terimakasih',
								text: 'Data Berhasil Disimpan!',
								type: 'success',
								buttons: false,
							});
							setTimeout(function() {
								window.location.reload();
							}, 1000);


						}
					});
				});
			</script>
		</div>
		<div class="col-md-6">
			<div class="tile">
				<div class="tile-body">
					<form id="form-setting1">
						<div class='box box-solid'>
							<div class='box-header with-border'>
								<h3 class='box-title'>Jadwal PSB</h3>
							</div>
							<!-- /.box-header -->
							<div class='box-body'>
								<div class='form-group'>
									<label>Tahun Pelajaran</label>
									<input type='text' name='tahun_pelajaran1' value="<?= $setting['tahun_pelajaran'] ?>" class='form-control' required='true' />
								</div>
								<div class='form-group'>
									<label>Tanggal Buka</label>
									<input type='date' name='tgl_pengumuman1' value="<?= $setting['tgl_pengumuman'] ?>" class='form-control' required='true' />
								</div>
								<div class='form-group'>
									<label>Tanggal Tutup</label>
									<input type='date' name='tgl_tutup1' value="<?= $setting['tgl_tutup'] ?>" class='form-control' required='true' />
								</div>
							</div>
							<!-- /.box-body -->
						</div>
						<!-- /.box -->
						<div class="tile-footer">
							<button class="btn btn-primary" type='submit' id="save-btn"><i class="fa fa-fw fa-lg fa-check-circle"></i>Simpan</button>&nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="#"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
						</div>
					</form>
				</div>

			</div>
			<script>
				$('.custom-file-input').on('change', function() {
					let fileName = $(this).val().split('\\').pop();
					$(this).next('.custom-file-label').addClass("selected").html(fileName);
				});
				$('#form-setting1').on('submit', function(e) {
					e.preventDefault();
					$.ajax({
						type: 'post',
						url: 'mod_setting/crud_setting.php?pg=jadwal1',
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

							swal({
								title: 'Terimakasih',
								text: 'Data Berhasil Disimpan!',
								type: 'success',
								buttons: false,
							});
							setTimeout(function() {
								window.location.reload();
							}, 1000);


						}
					});
				});
			</script>

			<hr>
			<div class='box-body'>
				<div class="row">
					<div class="col-lg-12">
						<div class="widget-small info coloured-icon"><i class="icon fa fa-edit"></i>
							<div class="info">
								<h4>Info PSB</h4>
								<p>Setting pengaturan info PSB Anda disini.</p>
								<a href="?pg=pengumuman" class="card-cta">Change Setting <i class="fa fa-chevron-right"></i></a>
							</div>
						</div>
					</div>



				</div><!-- /.box-body -->
			</div><!-- /.box -->
			</form>


			</script>

			<script>
				$('#form-konfirmasi').submit(function(e) {
					e.preventDefault();
					$.ajax({
						type: 'POST',
						url: 'mod_santri/crud_santri.php?pg=hapusall',
						data: $(this).serialize(),
						success: function(data) {

							swal({
								title: 'Sukses !!',
								text: 'Data  Berhasil Di Hapus',
								type: 'success',
							});
							setTimeout(function() {
								window.location.reload();
							}, 1000);
							$('#modal-edit<?= $no ?>').modal('hide');
							//$('#bodyreset').load(location.href + ' #bodyreset');
						}
					});
					return false;
				});
			</script>