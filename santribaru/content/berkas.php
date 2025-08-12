<?php

$orda = fetch($koneksi, 'orda', ['id_orda' => $santri['no_daftar']]);

?>
<div class="app-title">
	<div>
		<h1><i class="fa fa-id-card"></i> Upload Berkas</h1>
		<p>Selamat Datang <b><?= $santri['nama_santri'] ?></b> Silahkan Melakukan Upload Berkas yang ditentukan dengan benar</p>
	</div>
	<ul class="app-breadcrumb breadcrumb">
		<li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
		<li class="breadcrumb-item"><a href=".">Dashboard</a></li>
		<li class="breadcrumb-item"><a>Upload Berkas</a></li>
	</ul>
</div>
<div class="row">
	<div class="col-12 col-sm-12 col-lg-12">


	</div>
</div>
<div class="row">
	<div class="col-md-8 mb-3">
		<form id="form-berkas">
			<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
			<div class="card" id="berkas-card">
				<div class="card-body">
					<div class="form-group row align-items-center">
						<label class="form-control-label col-sm-3 text-md-right">Kartu Keluarga</label>
						<div class="col-sm-6 col-md-9">

							<div class="custom-file">
								<input type="file" name="file_kk" class="custom-file-input" id="site-kk" required>
								<label class="custom-file-label">Choose File</label>
							</div>
							<div class="form-text text-muted">File bisa berupa jpg dan png</div>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="form-control-label col-sm-3 text-md-right">Preview</label>

						<div class="col-sm-6 col-md-6">
							<?php if ($santri['file_kk'] == null) { ?>
								<a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
							<?php } else { ?>

								<a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_kk'] ?>" class="btn btn-sm btn-info"><i class="fa fa-eye    "></i>Lihat File</a>
							<?php } ?>

						</div>

					</div>


					<div class="form-group row align-items-center">
						<label class="form-control-label col-sm-3 text-md-right">Ijazah/SKL </label>
						<div class="col-sm-6 col-md-9">

							<div class="custom-file">
								<input type="file" name="file_ijazah" class="custom-file-input" id="site-ijazah" required>
								<label class="custom-file-label">Choose File</label>
							</div>
							<div class="form-text text-muted">File bisa berupa jpg dan png</div>
						</div>
					</div>
					<div class="form-group row align-items-center">
						<label class="form-control-label col-sm-3 text-md-right">Preview</label>
						<div class="col-sm-6 col-md-6">
							<?php if ($santri['file_ijazah'] == null) { ?>
								<a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
							<?php } else { ?>
								<a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_ijazah'] ?>" class="btn btn-sm btn-info"><i class="fa fa-eye    "></i>Lihat File</a>
							<?php } ?>

						</div>
					</div>


				</div>
				<div class="card-footer bg-whitesmoke text-md-right">
					<button type="submit" class="btn btn-primary" id="save-btn">Save Changes</button>
					<!--<button class="btn btn-secondary" type="button">Reset</button>-->
				</div>
			</div>
		</form>
	</div>
	<div class="col-md-4 mb-3">
		<div class="card" id="berkas-card">
			<div class="card-body">

				<div class="form-group row align-items-center">
					<label class="form-control-label col-sm-4 text-md-right">Kartu Keluarga</label>
					<div class="col-sm-6 col-md-6">
						<?php if ($santri['file_kk'] == null) { ?>
							<a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
						<?php } else { ?>
							<form id="hapus_kk">

								<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
								<input type="hidden" value="" name="file_kk" class="form-control"="">
								<button type="submit" class="btn btn-sm btn-danger" id="save-btn"><i class="fa fa-trash    "></i> Hapus File</button>
							</form>
						<?php } ?>

					</div>
				</div>

				<div class="form-group row align-items-center">
					<label class="form-control-label col-sm-4 text-md-right">Ijazah/SKL</label>
					<div class="col-sm-6 col-md-6">
						<?php if ($santri['file_ijazah'] == null) { ?>
							<a class="btn btn-sm btn-warning"><i class="fa fa-eye    "></i>Belum Upload</a>
						<?php } else { ?>
							<form id="hapus_ijazah">

								<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
								<input type="hidden" value="" name="file_ijazah" class="form-control"="">
								<button type="submit" class="btn btn-sm btn-danger" id="save-btn"><i class="fa fa-trash    "></i> Hapus File</button>
							</form>
						<?php } ?>

					</div>
				</div>




			</div>
			<div class="card-footer bg-whitesmoke text-md-right">
				Fitur Hapus Berkas jika Terdapat Kesalahan
			</div>
		</div>

	</div>
</div>
<script>
	$('.custom-file-input').on('change', function() {
		let fileName = $(this).val().split('\\').pop();
		$(this).next('.custom-file-label').addClass("selected").html(fileName);
	});
</script>
<script>
	$('#form-berkas').on('submit', function(e) {
		e.preventDefault();

		// Allowed file extensions (must match PHP)
		const allowedExtensions = ['jpg', 'jpeg', 'png'];
		let isValid = true;
		let errorMessage = '';

		// Validate each file input
		$('input[type="file"]').each(function() {
			const fileInput = $(this);
			const files = fileInput[0].files;

			if (files.length > 0) {
				const fileName = files[0].name;
				const fileExt = fileName.split('.').pop().toLowerCase();

				if (!allowedExtensions.includes(fileExt)) {
					isValid = false;
					errorMessage = `File ${fileName} tidak didukung. Hanya file dengan ekstensi ${allowedExtensions.join(', ')} yang diperbolehkan.`;
					fileInput.addClass('is-invalid');
				} else {
					fileInput.removeClass('is-invalid');
				}
			}
		});

		if (!isValid) {
			swal({
				title: 'Error',
				text: errorMessage,
				type: 'error',
			});
			return false;
		}

		// If validation passes, proceed with AJAX
		$.ajax({
			type: 'POST',
			url: 'content/crud.php?pg=ubah',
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
				// Check if PHP returned any error messages
				if (data.includes('Gagal upload') || data.includes('tidak didukung')) {
					swal({
						title: 'Error',
						text: data,
						type: 'error',
					});
				} else {
					swal({
						title: 'Berhasil',
						text: 'Data Berhasil diunggah.',
						type: 'success',
					});
					setTimeout(function() {
						window.location.reload();
					}, 1000);
				}
			},
			error: function(xhr, status, error) {
				swal({
					title: 'Error',
					text: 'Terjadi kesalahan saat mengunggah file.',
					type: 'error',
				});
			}
		});
	});

	// Add styling for invalid files
	$('input[type="file"]').on('change', function() {
		const fileInput = $(this);
		const files = fileInput[0].files;

		if (files.length > 0) {
			const allowedExtensions = ['jpg', 'jpeg', 'png'];
			const fileName = files[0].name;
			const fileExt = fileName.split('.').pop().toLowerCase();

			if (!allowedExtensions.includes(fileExt)) {
				fileInput.addClass('is-invalid');
			} else {
				fileInput.removeClass('is-invalid');
			}
		}
	});
</script>
<script>
	$('#hapus_kk').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			type: 'post',
			url: 'content/crud.php?pg=batalkk',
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
				$('#btnsimpan').prop('disabled', false);
				swal({
					title: 'Terimakasih',
					text: 'File KK   <?= $santri['nama_santri'] ?>  Berhasil dihapus',
					type: 'success',
				});
				setTimeout(function() {
					window.location.reload();
				}, 1000);


			}
		});
	});
</script>
<script>
	$('#hapus_akta').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			type: 'post',
			url: 'content/crud.php?pg=hapus_akta',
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
				$('#btnsimpan').prop('disabled', false);
				swal({
					title: 'Terimakasih',
					text: 'File PKH/KKS   <?= $santri['nama_santri'] ?>  Berhasil dihapus',
					type: 'success',
				});
				setTimeout(function() {
					window.location.reload();
				}, 1000);


			}
		});
	});
</script>
<script>
	$('#hapus_ijazah').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			type: 'post',
			url: 'content/crud.php?pg=hapus_ijazah',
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
				$('#btnsimpan').prop('disabled', false);
				swal({
					title: 'Terimakasih',
					text: 'File Ijazah/SKL   <?= $santri['nama_santri'] ?>  Berhasil dihapus',
					type: 'success',
				});
				setTimeout(function() {
					window.location.reload();
				}, 1000);


			}
		});
	});
</script>
<script>
	$('#hapus_kip').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			type: 'post',
			url: 'content/crud.php?pg=hapus_kip',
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
				$('#btnsimpan').prop('disabled', false);
				swal({
					title: 'Terimakasih',
					text: 'File KIP   <?= $santri['nama_santri'] ?>  Berhasil dihapus',
					type: 'success',
				});
				setTimeout(function() {
					window.location.reload();
				}, 1000);


			}
		});
	});
</script>