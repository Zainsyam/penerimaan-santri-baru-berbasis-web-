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
								<div class="form-group col-md-12">
									<label>
										<h4><b>Kop PSB</b></h4>
									</label>
									<br>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline1" name="_kop" class="custom-control-input" value="1" <?php if ($setting['_kop'] == '1') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline1">YA</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline2" name="_kop" class="custom-control-input" value="0" <?php if ($setting['_kop'] == '0') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline2">Tidak</label>
									</div>
								</div>
								<div class="form-group col-md-12">
									<label>
										<h4><b>Halaman Depan</b></h4>
									</label>
									<br>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline3" name="psb" class="custom-control-input" value="5" <?php if ($setting['psb'] == '5') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline3">New 1</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline4" name="psb" class="custom-control-input" value="4" <?php if ($setting['psb'] == '4') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline4">Biru</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline5" name="psb" class="custom-control-input" value="3" <?php if ($setting['psb'] == '3') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline5">Hijau</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline6" name="psb" class="custom-control-input" value="2" <?php if ($setting['psb'] == '2') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline6">Kuning</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline7" name="psb" class="custom-control-input" value="1" <?php if ($setting['psb'] == '1') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline7">Lama</label>
									</div>
								</div>

								<div class="form-group col-md-12">
									<label>
										<h4><b>Menu Pembayaran</b></h4>
									</label>
									<br>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline8" name="xbayar" class="custom-control-input" value="1" <?php if ($setting['inputbayar'] == '1') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline8">Ya</label>
									</div>
									<div class="custom-control custom-radio custom-control-inline">
										<input type="radio" id="customRadioInline9" name="xbayar" class="custom-control-input" value="0" <?php if ($setting['inputbayar'] == '0') echo 'checked' ?>>
										<label class="custom-control-label" for="customRadioInline9">Tidak</label>
									</div>

								</div>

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
			<!-- Modal -->
			<div class="modal fade" id="hapusdata" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<form id="form-konfirmasi">
							<div class="modal-header">
								<h5 class="modal-title">Hapus Data Santri Baru </h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								Terdapat <b><?= rowcount($koneksi, 'santri') ?></b> Jumlah Data Akan Di Hapus.


							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
								<button type="submit" class="btn btn-primary">Hapus Semua</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12">
					<div class="widget-small info coloured-icon"><i class="icon fa fa-trash"></i>
						<div class="info">
							<h4>HAPUS SELURUH DATA SANTRI</h4>

							<div class="d-flex flex-column align-item-left text-center">

								<div class="mt-3">
									<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#hapusdata"><i class="sidebar-item-icon fa fa-trash"></i> Kosongkan Semua data Santri </button>




								</div>
							</div>
						</div>
					</div>




				</div>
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