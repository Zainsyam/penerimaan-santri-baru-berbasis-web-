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
									<label><b>Text Chat</b></label>
									<textarea class="form-control" name="livechat"><?= $setting['livechat'] ?></textarea>
								</div>
								<div class='form-group'>
									<label><b>No WhatsApp</b></label>
									<input type="text" name="nolivechat" class="form-control" onkeypress="return hanyaAngka(this);" value="<?= $setting['nolivechat'] ?>" required>
								</div>

							</div><!-- /.box-body -->
						</div><!-- /.box -->
						<div class="tile-footer">
							<button class="btn btn-primary" type='submit' id="save-btn"><i class="fa fa-fw fa-lg fa-check-circle"></i>Simpan</button>&nbsp;&nbsp;&nbsp;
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