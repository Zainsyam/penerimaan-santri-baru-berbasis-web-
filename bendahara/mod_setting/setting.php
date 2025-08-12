<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<section class='content'>
	<div class="row">
		<div class="col-md-6">
			<div class="tile">
				<div class="tile-body">
					<form id="form-live">
						<div class='box box-solid'>
							<div class='box-header with-border'>
								<h3 class='box-title'>Server WA</h3>

							</div><!-- /.box-header -->
							<div class='box-body'>
								<div class='form-group'>
									<label><b>Api Key</b></label>
									<input type="text" name="apikey" class="form-control" value="<?= $setting['apikey'] ?>" required>
								</div>
								<div class='form-group'>
									<label><b>No. Pengirim</b></label>
									<input type="text" name="sender" class="form-control" value="<?= $setting['sender'] ?>" required>
								</div>
								<div class='form-group'>
									<label><b>Server WA Gateway</b></label>
									<input type="text" name="server" class="form-control" value="<?= $setting['server'] ?>" required>
								</div>
								<div class='form-group'>
									<label><b>Footer Pesan</b></label>
									<textarea class="form-control" name="klikchat"><?= $setting['klikchat'] ?></textarea>
								</div>

								<div class='form-group'>
									<label><b>Text Live Chat Manual</b></label>
									<textarea class="form-control" name="livechat"><?= $setting['livechat'] ?></textarea>
								</div>
								<div class='form-group'>
									<label><b>No WA Live Cha Admin</b></label>
									<input type="text" name="nolivechat" class="form-control" value="<?= $setting['nolivechat'] ?>" required>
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
				$('#form-live').on('submit', function(e) {
					e.preventDefault();
					$.ajax({
						type: 'post',
						url: 'mod_setting/crud_setting.php?pg=live',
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


	</div>
	</div>