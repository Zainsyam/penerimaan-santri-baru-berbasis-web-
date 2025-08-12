<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami") ?>
<?php $santri = fetch($koneksi, 'santri', ['id_santri' => dekripsi($_GET['id'])]);
$orda = fetch($koneksi, 'orda', ['id_orda' => $santri['no_daftar']]);
$tgl_lahirsantri = $santri['tgl_lahir'];
$wilayah = [];
$q = mysqli_query($koneksi, "SELECT * FROM wilayah ORDER BY kode");
while ($w = mysqli_fetch_assoc($q)) $wilayah[] = $w;
?>
<script>
	const dataWilayah = <?php echo json_encode($wilayah); ?>;
</script>
<div class="app-title">
	<div>
		<h1><i class="fa fa-file"></i> Formulir</h1>
		<p>Selamat Datang <b><?= $santri['nama_santri'] ?></b> </p>
	</div>
	<ul class="app-breadcrumb breadcrumb">
		<li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
		<li class="breadcrumb-item"><a href=".">Dashboard</a></li>
		<li class="breadcrumb-item"><a>Data Formulir</a></li>
	</ul>
</div>

<div class="row">
	<div class="col-12 col-sm-12 col-lg-12">
		<div class="row gutters-sm">
			<div class="col-md-4 mb-3">
				<div class="card">
					<div class="card-body">
						<div class="d-flex flex-column align-items-center text-center">
							<?php if ($santri['foto'] == '') { ?>
								<img src="../default.png" alt="Admin" class="rounded" width="150">
							<?php } else { ?>
								<img src="../<?= $santri['foto'] ?>" alt="Admin" class="rounded" width="130" height="150">
							<?php } ?>

							<div class="mt-3">

								<p class="text-muted font-size-sm font-weight-bold ng-binding" ng-bind="''+datakelasSelect.walas_nama+''"><?= $santri['nama_santri'] ?></p>
								<!-- ngIf: datakelasSelect.jurusan_nama!=='' -->
								<h4 ng-if="datakelasSelect.jurusan_nama!==''" ng-bind="datakelasSelect.tingkat_nama +'.'+datakelasSelect.jurusan_nama+'.'+ datakelasSelect.kelas_nama" class="ng-binding ng-scope">
									<?php if ($santri['status'] == 0) { ?>
										<button class="btn btn-sm btn-danger"> Pending </button>
										<?php } ?><?php if ($santri['status'] == 1) { ?>
										<button class="btn btn-sm btn-success"> Diterima </button>
									<?php } ?>
									<button type="button" class="btn btn-sm btn-icon icon-left btn-primary" data-toggle="modal" data-target="#ubahpass">
										<i class="fa fa-key"></i>
									</button>
									<button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-foto">
										<i class="fa fa-upload    "></i>
									</button>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Modal -->
			<div class="modal fade" id="ubahpass" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<form id="form-ubahpass">
							<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
							<div class="modal-header">
								<h5 class="modal-title">Ubah password</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">


								<div class="form-group">
									<label>Nama santri</label>
									<input type="text" value="<?= $santri['nama_santri'] ?>" class="form-control" readonly="">
								</div>
								<div class="form-group">
									<label>username</label>
									<input type="text" name="nisn" value="<?= $santri['nisn'] ?>" class="form-control" readonly="">
								</div>
								<div class="form-group">
									<label>Password</label>
									<input class="form-control" type="text" name="password" value="<?= $santri['password'] ?>"="" />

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


			<script>
				$(document).ready(function() {
					$('#form-ubahpass').submit(function(e) {
						e.preventDefault();
						$.ajax({
							type: 'POST',
							url: 'mod_santri/crud_santri.php?pg=ubah-pass',
							data: $(this).serialize(),
							beforeSend: function() {
								$('#btnsimpan').prop('disabled', true);
							},
							success: function(data) {
								$('#btnsimpan').prop('disabled', false);
								swal({
									title: 'Sukses !!',
									text: 'Data Akun  Berhasil disimpan',
									type: 'success',
								});
								setTimeout(function() {
									window.location.reload();
								}, 1000);
							}
						});
						return false;
					});
				});
			</script>
			<div class="modal fade" id="modal-foto" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<form id="form-foto">
							<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
							<div class="modal-header">
								<h5 class="modal-title">Upload Foto santri</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<div class="card" id="settings-card">

									<div class="card-body"

										<div class="form-group row align-items-center">

										<div class="col-sm-6 col-md-12">

											<div class="custom-file">
												<input type="file" name="foto" class="custom-file-input" id="site-foto" required>
												<label class="custom-file-label">Upload Foto</label>
											</div>
										</div>

									</div>
									<div class="card-footer bg-whitesmoke text-md-right">
										<button type="submit" class="btn btn-primary" id="save-btn">Save Changes</button>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<script>
				$('.custom-file-input').on('change', function() {
					let fileName = $(this).val().split('\\').pop();
					$(this).next('.custom-file-label').addClass("selected").html(fileName);
				});

				$('#form-foto').on('submit', function(e) {
					e.preventDefault();

					const dpiOptions = [300, 600];
					const cmToPx = (cm, dpi) => Math.round((cm / 2.54) * dpi);

					const allowedSizes = dpiOptions.map(dpi => ({
						width: cmToPx(3, dpi),
						height: cmToPx(4, dpi)
					}));

					const fileInput = $('input[name="foto"]')[0];
					if (!fileInput.files || !fileInput.files[0]) {
						alert('Silakan pilih file gambar terlebih dahulu.');
						return;
					}

					const file = fileInput.files[0];
					const reader = new FileReader();

					reader.onload = function(event) {
						const img = new Image();

						img.onload = function() {
							const isValid = allowedSizes.some(size =>
								img.width === size.width && img.height === size.height
							);

							if (!isValid) {
								const sizeText = allowedSizes.map(s => `${s.width}x${s.height} px`).join(' atau ');
								alert(`Ukuran gambar harus 3x4 cm dengan resolusi ${sizeText}`);
								return;
							}

							// Jika valid, kirim via AJAX
							$.ajax({
								type: 'POST',
								url: 'mod_santri/crud_santri.php?pg=foto',
								data: new FormData($('#form-foto')[0]),
								processData: false,
								contentType: false,
								cache: false,
								beforeSend: function() {
									$('#form-foto button[type="submit"]').prop('disabled', true);
								},
								success: function(data) {
									swal({
										title: 'Sukses !!',
										text: 'Simpan Data Berhasil',
										type: 'success',
									});
									setTimeout(function() {
										window.location.reload();
									}, 2000);
								},
								error: function() {
									alert('Terjadi kesalahan saat upload.');
								},
								complete: function() {
									$('#form-foto button[type="submit"]').prop('disabled', false);
								}
							});
						};

						img.onerror = function() {
							alert('File bukan gambar yang valid!');
						};

						img.src = event.target.result;
					};

					reader.readAsDataURL(file);
				});
			</script>
			<!-- <script>
				$('.custom-file-input').on('change', function() {
					let fileName = $(this).val().split('\\').pop();
					$(this).next('.custom-file-label').addClass("selected").html(fileName);
				});
				$('#form-foto').on('submit', function(e) {
					e.preventDefault();
					$.ajax({
						type: 'post',
						url: 'mod_santri/crud_santri.php?pg=foto',
						data: new FormData(this),
						processData: false,
						contentType: false,
						cache: false,
						beforeSend: function() {
							$('form-foto').on("click", function(e) {
								e.preventDefault();
							});
						},
						success: function(data) {

							swal({
								title: 'Sukses !!',
								text: 'Foto santri Berhasil disimpan',
								type: 'success',
							});
							setTimeout(function() {
								window.location.reload();
							}, 2000);


						}
					});
				});
			</script> -->


			<div class="col-md-8 mb-3">
				<div class="card mb-3">
					<div class="card-header">
						<div class="d-flex justify-content-between">
							<div>
								<h5 class="card-title mb-0">Ringkasan Santri</h5>
							</div>
						</div>
					</div>


					<div class="card-body pb-0">
						<ul class="list-group list-group-flush">
							<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
								<h6 class="mb-0">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter mr-2 icon-inline text-info">
										<path d="M8.627,7.885C8.499,8.388,7.873,8.101,8.13,8.177L4.12,7.143c-0.218-0.057-0.351-0.28-0.293-0.498c0.057-0.218,0.279-0.351,0.497-0.294l4.011,1.037C8.552,7.444,8.685,7.667,8.627,7.885 M8.334,10.123L4.323,9.086C4.105,9.031,3.883,9.162,3.826,9.38C3.769,9.598,3.901,9.82,4.12,9.877l4.01,1.037c-0.262-0.062,0.373,0.192,0.497-0.294C8.685,10.401,8.552,10.18,8.334,10.123 M7.131,12.507L4.323,11.78c-0.218-0.057-0.44,0.076-0.497,0.295c-0.057,0.218,0.075,0.439,0.293,0.495l2.809,0.726c-0.265-0.062,0.37,0.193,0.495-0.293C7.48,12.784,7.35,12.562,7.131,12.507M18.159,3.677v10.701c0,0.186-0.126,0.348-0.306,0.393l-7.755,1.948c-0.07,0.016-0.134,0.016-0.204,0l-7.748-1.948c-0.179-0.045-0.306-0.207-0.306-0.393V3.677c0-0.267,0.249-0.461,0.509-0.396l7.646,1.921l7.654-1.921C17.91,3.216,18.159,3.41,18.159,3.677 M9.589,5.939L2.656,4.203v9.857l6.933,1.737V5.939z M17.344,4.203l-6.939,1.736v9.859l6.939-1.737V4.203z M16.168,6.645c-0.058-0.218-0.279-0.351-0.498-0.294l-4.011,1.037c-0.218,0.057-0.351,0.28-0.293,0.498c0.128,0.503,0.755,0.216,0.498,0.292l4.009-1.034C16.092,7.085,16.225,6.863,16.168,6.645 M16.168,9.38c-0.058-0.218-0.279-0.349-0.498-0.294l-4.011,1.036c-0.218,0.057-0.351,0.279-0.293,0.498c0.124,0.486,0.759,0.232,0.498,0.294l4.009-1.037C16.092,9.82,16.225,9.598,16.168,9.38 M14.963,12.385c-0.055-0.219-0.276-0.35-0.495-0.294l-2.809,0.726c-0.218,0.056-0.351,0.279-0.293,0.496c0.127,0.506,0.755,0.218,0.498,0.293l2.807-0.723C14.89,12.825,15.021,12.603,14.963,12.385"></path>
									</svg>
									Nama Santri
								</h6>
								<span class="text-primary ng-binding" ng-bind="datakelasSelect.mapel_nama"> <?= $santri['nama_santri'] ?></span>
							</li>

							<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
								<h6 class="mb-0">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter mr-2 icon-inline text-info">
										<path fill="none" d="M16.254,3.399h-0.695V3.052c0-0.576-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042v0.347H6.526V3.052c0-0.576-0.467-1.042-1.042-1.042S4.441,2.476,4.441,3.052v0.347H3.747c-0.768,0-1.39,0.622-1.39,1.39v11.813c0,0.768,0.622,1.39,1.39,1.39h12.507c0.768,0,1.391-0.622,1.391-1.39V4.789C17.645,4.021,17.021,3.399,16.254,3.399z M14.17,3.052c0-0.192,0.154-0.348,0.348-0.348c0.191,0,0.348,0.156,0.348,0.348v0.347H14.17V3.052z M5.136,3.052c0-0.192,0.156-0.348,0.348-0.348S5.831,2.86,5.831,3.052v0.347H5.136V3.052z M16.949,16.602c0,0.384-0.311,0.694-0.695,0.694H3.747c-0.384,0-0.695-0.311-0.695-0.694V7.568h13.897V16.602z M16.949,6.874H3.052V4.789c0-0.383,0.311-0.695,0.695-0.695h12.507c0.385,0,0.695,0.312,0.695,0.695V6.874z M5.484,11.737c0.576,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043s-1.042,0.467-1.042,1.043C4.441,11.271,4.908,11.737,5.484,11.737z M5.484,10.348c0.192,0,0.347,0.155,0.347,0.348c0,0.191-0.155,0.348-0.347,0.348s-0.348-0.156-0.348-0.348C5.136,10.503,5.292,10.348,5.484,10.348z M14.518,11.737c0.574,0,1.041-0.467,1.041-1.042c0-0.576-0.467-1.043-1.041-1.043c-0.576,0-1.043,0.467-1.043,1.043C13.475,11.271,13.941,11.737,14.518,11.737z M14.518,10.348c0.191,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.156-0.348-0.348C14.17,10.503,14.324,10.348,14.518,10.348z M14.518,15.212c0.574,0,1.041-0.467,1.041-1.043c0-0.575-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042C13.475,14.745,13.941,15.212,14.518,15.212z M14.518,13.822c0.191,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.155-0.348-0.348C14.17,13.978,14.324,13.822,14.518,13.822z M10,15.212c0.575,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042c-0.576,0-1.042,0.467-1.042,1.042C8.958,14.745,9.425,15.212,10,15.212z M10,13.822c0.192,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348s-0.348-0.155-0.348-0.348C9.653,13.978,9.809,13.822,10,13.822z M5.484,15.212c0.576,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042s-1.042,0.467-1.042,1.042C4.441,14.745,4.908,15.212,5.484,15.212z M5.484,13.822c0.192,0,0.347,0.155,0.347,0.347c0,0.192-0.155,0.348-0.347,0.348s-0.348-0.155-0.348-0.348C5.136,13.978,5.292,13.822,5.484,13.822z M10,11.737c0.575,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043c-0.576,0-1.042,0.467-1.042,1.043C8.958,11.271,9.425,11.737,10,11.737z M10,10.348c0.192,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348s-0.348-0.156-0.348-0.348C9.653,10.503,9.809,10.348,10,10.348z"></path>
										<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
									</svg>
									Tempat Tgl Lahir
								</h6>
								<span class="text-primary ng-binding" ng-bind="datakelasSelect.tahunajaran_id+'/'+((datakelasSelect.tahunajaran_id*1)+1)"><?= $santri['tempat_lahir'] ?>, <?php echo tgl_indo("$tgl_lahirsantri"); ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
								<h6 class="mb-0">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter mr-2 icon-inline text-info">
										<path fill="none" d="M16.254,3.399h-0.695V3.052c0-0.576-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042v0.347H6.526V3.052c0-0.576-0.467-1.042-1.042-1.042S4.441,2.476,4.441,3.052v0.347H3.747c-0.768,0-1.39,0.622-1.39,1.39v11.813c0,0.768,0.622,1.39,1.39,1.39h12.507c0.768,0,1.391-0.622,1.391-1.39V4.789C17.645,4.021,17.021,3.399,16.254,3.399z M14.17,3.052c0-0.192,0.154-0.348,0.348-0.348c0.191,0,0.348,0.156,0.348,0.348v0.347H14.17V3.052z M5.136,3.052c0-0.192,0.156-0.348,0.348-0.348S5.831,2.86,5.831,3.052v0.347H5.136V3.052z M16.949,16.602c0,0.384-0.311,0.694-0.695,0.694H3.747c-0.384,0-0.695-0.311-0.695-0.694V7.568h13.897V16.602z M16.949,6.874H3.052V4.789c0-0.383,0.311-0.695,0.695-0.695h12.507c0.385,0,0.695,0.312,0.695,0.695V6.874z M5.484,11.737c0.576,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043s-1.042,0.467-1.042,1.043C4.441,11.271,4.908,11.737,5.484,11.737z M5.484,10.348c0.192,0,0.347,0.155,0.347,0.348c0,0.191-0.155,0.348-0.347,0.348s-0.348-0.156-0.348-0.348C5.136,10.503,5.292,10.348,5.484,10.348z M14.518,11.737c0.574,0,1.041-0.467,1.041-1.042c0-0.576-0.467-1.043-1.041-1.043c-0.576,0-1.043,0.467-1.043,1.043C13.475,11.271,13.941,11.737,14.518,11.737z M14.518,10.348c0.191,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.156-0.348-0.348C14.17,10.503,14.324,10.348,14.518,10.348z M14.518,15.212c0.574,0,1.041-0.467,1.041-1.043c0-0.575-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042C13.475,14.745,13.941,15.212,14.518,15.212z M14.518,13.822c0.191,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.155-0.348-0.348C14.17,13.978,14.324,13.822,14.518,13.822z M10,15.212c0.575,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042c-0.576,0-1.042,0.467-1.042,1.042C8.958,14.745,9.425,15.212,10,15.212z M10,13.822c0.192,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348s-0.348-0.155-0.348-0.348C9.653,13.978,9.809,13.822,10,13.822z M5.484,15.212c0.576,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042s-1.042,0.467-1.042,1.042C4.441,14.745,4.908,15.212,5.484,15.212z M5.484,13.822c0.192,0,0.347,0.155,0.347,0.347c0,0.192-0.155,0.348-0.347,0.348s-0.348-0.155-0.348-0.348C5.136,13.978,5.292,13.822,5.484,13.822z M10,11.737c0.575,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043c-0.576,0-1.042,0.467-1.042,1.043C8.958,11.271,9.425,11.737,10,11.737z M10,10.348c0.192,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348s-0.348-0.156-0.348-0.348C9.653,10.503,9.809,10.348,10,10.348z"></path>
										<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
									</svg>
									Username
								</h6>
								<span class="text-primary ng-binding" ng-bind="datakelasSelect.tahunajaran_id+'/'+((datakelasSelect.tahunajaran_id*1)+1)"><?= $santri['nisn'] ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
								<h6 class="mb-0">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter mr-2 icon-inline text-info">
										<path fill="none" d="M16.254,3.399h-0.695V3.052c0-0.576-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042v0.347H6.526V3.052c0-0.576-0.467-1.042-1.042-1.042S4.441,2.476,4.441,3.052v0.347H3.747c-0.768,0-1.39,0.622-1.39,1.39v11.813c0,0.768,0.622,1.39,1.39,1.39h12.507c0.768,0,1.391-0.622,1.391-1.39V4.789C17.645,4.021,17.021,3.399,16.254,3.399z M14.17,3.052c0-0.192,0.154-0.348,0.348-0.348c0.191,0,0.348,0.156,0.348,0.348v0.347H14.17V3.052z M5.136,3.052c0-0.192,0.156-0.348,0.348-0.348S5.831,2.86,5.831,3.052v0.347H5.136V3.052z M16.949,16.602c0,0.384-0.311,0.694-0.695,0.694H3.747c-0.384,0-0.695-0.311-0.695-0.694V7.568h13.897V16.602z M16.949,6.874H3.052V4.789c0-0.383,0.311-0.695,0.695-0.695h12.507c0.385,0,0.695,0.312,0.695,0.695V6.874z M5.484,11.737c0.576,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043s-1.042,0.467-1.042,1.043C4.441,11.271,4.908,11.737,5.484,11.737z M5.484,10.348c0.192,0,0.347,0.155,0.347,0.348c0,0.191-0.155,0.348-0.347,0.348s-0.348-0.156-0.348-0.348C5.136,10.503,5.292,10.348,5.484,10.348z M14.518,11.737c0.574,0,1.041-0.467,1.041-1.042c0-0.576-0.467-1.043-1.041-1.043c-0.576,0-1.043,0.467-1.043,1.043C13.475,11.271,13.941,11.737,14.518,11.737z M14.518,10.348c0.191,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.156-0.348-0.348C14.17,10.503,14.324,10.348,14.518,10.348z M14.518,15.212c0.574,0,1.041-0.467,1.041-1.043c0-0.575-0.467-1.042-1.041-1.042c-0.576,0-1.043,0.467-1.043,1.042C13.475,14.745,13.941,15.212,14.518,15.212z M14.518,13.822c0.191,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348c-0.193,0-0.348-0.155-0.348-0.348C14.17,13.978,14.324,13.822,14.518,13.822z M10,15.212c0.575,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042c-0.576,0-1.042,0.467-1.042,1.042C8.958,14.745,9.425,15.212,10,15.212z M10,13.822c0.192,0,0.348,0.155,0.348,0.347c0,0.192-0.156,0.348-0.348,0.348s-0.348-0.155-0.348-0.348C9.653,13.978,9.809,13.822,10,13.822z M5.484,15.212c0.576,0,1.042-0.467,1.042-1.043c0-0.575-0.467-1.042-1.042-1.042s-1.042,0.467-1.042,1.042C4.441,14.745,4.908,15.212,5.484,15.212z M5.484,13.822c0.192,0,0.347,0.155,0.347,0.347c0,0.192-0.155,0.348-0.347,0.348s-0.348-0.155-0.348-0.348C5.136,13.978,5.292,13.822,5.484,13.822z M10,11.737c0.575,0,1.042-0.467,1.042-1.042c0-0.576-0.467-1.043-1.042-1.043c-0.576,0-1.042,0.467-1.042,1.043C8.958,11.271,9.425,11.737,10,11.737z M10,10.348c0.192,0,0.348,0.155,0.348,0.348c0,0.191-0.156,0.348-0.348,0.348s-0.348-0.156-0.348-0.348C9.653,10.503,9.809,10.348,10,10.348z"></path>
										<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
									</svg>
									Password
								</h6>
								<span class="text-primary ng-binding" ng-bind="datakelasSelect.tahunajaran_id+'/'+((datakelasSelect.tahunajaran_id*1)+1)"><?= $santri['password'] ?></span>
							</li>


						</ul>
					</div>

				</div>
			</div>



			<div class="card author-box card-primary">

				<div class="card-body">

					<div class="author-box-details">
						<div class="row">
							<div class="col-12 col-sm-5 col-lg">
								<div class="card">

									<div class="card-header bg-se">
										<ul class="nav nav-pills nav-fill" id="myTab3" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="data-akademik" data-toggle="tab" href="#dataakademik" role="tab" aria-controls="akademik" aria-selected="true">Akademik</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="data-diri" data-toggle="tab" href="#datadiri" role="tab" aria-controls="diri" aria-selected="false">Data Diri</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="data-ayah" data-toggle="tab" href="#dataayah" role="tab" aria-controls="ayah" aria-selected="false">Data Ayah</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="data-ibu" data-toggle="tab" href="#dataibu" role="tab" aria-controls="ibu" aria-selected="false">Data Ibu</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="data-wali" data-toggle="tab" href="#datawali" role="tab" aria-controls="wali" aria-selected="false">Data Wali</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="data-dokumen" data-toggle="tab" href="#datadokumen" role="tab" aria-controls="wali" aria-selected="false">Data Dokumen</a>
											</li>
										</ul>
									</div>
								</div>
							</div>

							<div class="card-body">

								<div class="tab-content" id="myTabContent2">

									<!-- DATA AKADEMIK -->
									<div class="tab-pane fade show active" id="dataakademik" role="tabpanel" aria-labelledby="data-akademik">
										<form id="form-dataakademik">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="form-row">
												<div class="form-group col-md-12">
													<div class="text-info"><strong>Lembaga Formal</strong></div>
													<select class='form-control' name='lembaga_formall' required>
														<option value=''>Pilih Lembaga Formal</option>";
														<?php $query = mysqli_query($koneksi, 'select * from lembaga_formal');
														while ($lembaga_formal = mysqli_fetch_array($query)) { ?>
															<?php if ($santri['lembaga_formall'] == $lembaga_formal['nama_lembagaformal']) { ?>
																<option value='<?= $lembaga_formal['nama_lembagaformal'] ?>' selected><?= $lembaga_formal['nama_lembagaformal'] ?> </option>
															<?php  } else { ?>
																<option value='<?= $lembaga_formal['nama_lembagaformal'] ?>'><?= $lembaga_formal['nama_lembagaformal'] ?> </option>
															<?php } ?>
														<?php } ?>
													</select>
												</div>

												<div class="form-group col-md-12">
													<div class="text-info"><strong>Organisasi Daerah</strong></div>
													<select class="form-control" style="width: 100%" name="orda" id="orda" required>
														<option value=''>Pilih Organisasi Daerah</option>";
														<?php $query = mysqli_query($koneksi, 'select * from orda');
														while ($orda = mysqli_fetch_array($query)) { ?>
															<?php if ($santri['ordaa'] == $orda['kode']) { ?>
																<option value='<?= $orda['kode'] ?>' selected><?= $orda['nama_orda'] ?> (<?= $orda['kode'] ?>) </option>
															<?php  } else { ?>
																<option value='<?= $orda['kode'] ?>'><?= $orda['nama_orda'] ?> (<?= $orda['kode'] ?>)</option>
															<?php } ?>
														<?php } ?>
													</select>
												</div>


											</div>

											<div class="form-group">
												<div class="col-sm-12">
													<button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
												</div>
											</div>
										</form>
									</div>

									<!-- DATA DIRI -->
									<div class="tab-pane fade" id="datadiri" role="tabpanel" aria-labelledby="data-diri">
										<form id="form-datadiri">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="form-row">
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Nama Lengkap</b></i>
															</div>
														</div>
														<input class="form-control" type="text" name="nama_santri" value="<?= $santri['nama_santri'] ?>"=""
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>NISN</b></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="10" minlength="9" type="text" name="nisn" value="<?= $santri['nisn'] ?>"="" required />
													</div>
												</div>


												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>NIK</strong></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik" value="<?= $santri['nik'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tempat Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="tempat_lahir" value="<?= $santri['tempat_lahir'] ?>"="" required
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tanggal Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="date" name="tgl_lahir" value="<?= $santri['tgl_lahir'] ?>"="" required />
													</div>
												</div>
											</div>

											<div class="form-row">
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Anak Ke</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="anak_ke" value="<?= $santri['anak_ke'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Jml Saudara</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="saudara" value="<?= $santri['saudara'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Provinsi</b></i>
															</div>
														</div>
														<select class="form-control" id="prov" name="prov" onchange="loadKabupaten()">
															<option value="">-- Pilih Provinsi --</option>
															<?php
															$provQuery = mysqli_query($koneksi, "SELECT * FROM wilayah WHERE kode NOT LIKE '%.%' ORDER BY nama");
															while ($p = mysqli_fetch_assoc($provQuery)) {
																$sel = ($santri['prov'] == $p['nama']) ? 'selected' : '';
																echo "<option data-kode='{$p['kode']}' value='{$p['nama']}' $sel>{$p['nama']}</option>";
															}
															?>
														</select>
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Kabupaten</b></i>
															</div>
														</div>
														<select class="form-control" id="kab" name="kab" onchange="loadKecamatan()">
															<option value="">-- Pilih Kabupaten --</option>
														</select>


													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Kecamatan</b></i>
															</div>
														</div>
														<select class="form-control" id="kec" name="kec" onchange="loadDesa()">
															<option value="">-- Pilih Kecamatan --</option>
														</select>


													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Desa</b></i>
															</div>
														</div>
														<select class="form-control" id="desa" name="desa">
															<option value="">-- Pilih Desa --</option>
														</select>


													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Nama Jalan / Dusun</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="alamat_santri" value="<?= $santri['alamat_santri'] ?>"="" required />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>No. KK</b></i>
															</div>
														</div>
														<input class="form-control" type="text" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" name="no_kk" value="<?= $santri['no_kk'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Nama Kepala Keluarga</b></i>
															</div>
														</div>
														<input class="form-control" type="text" name="kepala_keluarga" value="<?= $santri['kepala_keluarga'] ?>"="" required
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>No Heandphone Aktif</b></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="12" minlength="11" type="text" name="no_hp" value="<?= $santri['no_hp'] ?>"="" required />
													</div>
												</div>

											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
												</div>
											</div>
										</form>
									</div>

									<!-- DATA AYAH -->
									<div class="tab-pane fade" id="dataayah" role="tabpanel" aria-labelledby="data-ayah">
										<form id="form-dataayah">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="form-row">


												<div class="form-group col-md-12">
													<div class="text-info"><strong>Status Ayah</strong></div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="status_ayah" name="status_ayah" class="custom-control-input" value="Masih Hidup" <?php if ($santri['status_ayah'] == 'Masih Hidup') echo 'checked' ?>>
														<label class="custom-control-label" for="status_ayah">Masih Hidup</label>
													</div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="meninggal" name="status_ayah" class="custom-control-input" value="Sudah Meninggal" <?php if ($santri['status_ayah'] == 'Sudah Meninggal') echo 'checked' ?>>
														<label class="custom-control-label" for="meninggal">Sudah Meninggal</label>
													</div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="tidak_diketahui" name="status_ayah" class="custom-control-input" value="Tidak Diketahui" <?php if ($santri['status_ayah'] == 'Tidak Diketahui') echo 'checked' ?>>
														<label class="custom-control-label" for="tidak_diketahui">Tidak Diketahui</label>
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Nama</b></i>
															</div>
														</div>
														<input class="form-control" type="text" name="nama_ayah" value="<?= $santri['nama_ayah'] ?>"="" required
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tempat Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="tempat_lahirayah" value="<?= $santri['tempat_lahirayah'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tanggal Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="date" name="tanggal_lahirayah" value="<?= $santri['tanggal_lahirayah'] ?>"="" required />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>NIK</strong></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_ayah" value="<?= $santri['nik_ayah'] ?>"="" required />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Pendidikan</b></i>
															</div>
														</div>
														<select class='form-control' name='pendidikan_ayah' required>
															<option value=''>Pilih Pendidikan</option>";
															<?php foreach ($pendidikan as $val) { ?>
																<?php if ($santri['pendidikan_ayah'] == $val) { ?>
																	<option value='<?= $val ?>' selected><?= $val ?> </option>
																<?php  } else { ?>
																	<option value='<?= $val ?>'><?= $val ?> </option>
																<?php } ?>
															<?php } ?>
														</select>
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Pekerjaan</b></i>
															</div>
														</div>
														<select class='form-control' name='pekerjaan_ayah' required>
															<option value=''>Pilih Pekerjaan</option>";
															<?php foreach ($pekerjaan as $val) { ?>
																<?php if ($santri['pekerjaan_ayah'] == $val) { ?>
																	<option value='<?= $val ?>' selected><?= $val ?> </option>
																<?php  } else { ?>
																	<option value='<?= $val ?>'><?= $val ?> </option>
																<?php } ?>
															<?php } ?>
														</select>
													</div>
												</div>



											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
												</div>
											</div>
										</form>
									</div>

									<!-- DATA IBU -->
									<div class="tab-pane fade" id="dataibu" role="tabpanel" aria-labelledby="data-ibu">
										<form id="form-dataibu">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="form-row">


												<div class="form-group col-md-12">
													<div class="text-info"><strong>Status ibu</strong></div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="status_ibu" name="status_ibu" class="custom-control-input" value="Masih Hidup" <?php if ($santri['status_ibu'] == 'Masih Hidup') echo 'checked' ?>>
														<label class="custom-control-label" for="status_ibu">Masih Hidup</label>
													</div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="meninggal_ibu" name="status_ibu" class="custom-control-input" value="Sudah Meninggal" <?php if ($santri['status_ibu'] == 'Sudah Meninggal') echo 'checked' ?>>
														<label class="custom-control-label" for="meninggal_ibu">Sudah Meninggal</label>
													</div>
													<div class="custom-control custom-radio custom-control-inline">
														<input type="radio" id="tidak_diketahui_ibu" name="status_ibu" class="custom-control-input" value="Tidak Diketahui" <?php if ($santri['status_ibu'] == 'Tidak Diketahui') echo 'checked' ?>>
														<label class="custom-control-label" for="tidak_diketahui_ibu">Tidak Diketahui</label>
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Nama</b></i>
															</div>
														</div>
														<input class="form-control" type="text" name="nama_ibu" value="<?= $santri['nama_ibu'] ?>"="" required
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tempat Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="tempat_lahiribu" value="<?= $santri['tempat_lahiribu'] ?>"="" required
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tanggal Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="date" name="tanggal_lahiribu" value="<?= $santri['tanggal_lahiribu'] ?>"="" required />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>NIK</strong></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_ibu" value="<?= $santri['nik_ibu'] ?>"="" required />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Pendidikan</b></i>
															</div>
														</div>
														<select class='form-control' name='pendidikan_ibu' required>
															<option value=''>Pilih Pendidikan</option>";
															<?php foreach ($pendidikan as $val) { ?>
																<?php if ($santri['pendidikan_ibu'] == $val) { ?>
																	<option value='<?= $val ?>' selected><?= $val ?> </option>
																<?php  } else { ?>
																	<option value='<?= $val ?>'><?= $val ?> </option>
																<?php } ?>
															<?php } ?>
														</select>
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Pekerjaan</b></i>
															</div>
														</div>
														<select class='form-control' name='pekerjaan_ibu' required>
															<option value=''>Pilih Pekerjaan</option>";
															<?php foreach ($pekerjaan as $val) { ?>
																<?php if ($santri['pekerjaan_ibu'] == $val) { ?>
																	<option value='<?= $val ?>' selected><?= $val ?> </option>
																<?php  } else { ?>
																	<option value='<?= $val ?>'><?= $val ?> </option>
																<?php } ?>
															<?php } ?>
														</select>
													</div>
												</div>






											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
												</div>
											</div>
										</form>
									</div>

									<!-- DATA WALI -->
									<div class="tab-pane fade" id="datawali" role="tabpanel" aria-labelledby="data-wali">
										<form id="form-datawali">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="form-row">
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Nama</b></i>
															</div>
														</div>
														<input class="form-control" type="text" name="nama_wali" value="<?= $santri['nama_wali'] ?>"
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tempat Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="text" name="tempat_lahirwali" value="<?= $santri['tempat_lahirwali'] ?>"
															pattern="[A-Za-z\s.,']+" title="Nama tidak boleh mengandung angka"
															oninput="this.value = this.value.replace(/[^a-zA-Z\s.,']/g, '')" />
													</div>
												</div>

												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>Tanggal Lahir</strong></i>
															</div>
														</div>
														<input class="form-control" type="date" name="tanggal_lahirwali" value="<?= $santri['tanggal_lahirwali'] ?>" />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text ">
																<i class="text-info"><strong>NIK</strong></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="16" minlength="16" type="text" name="nik_wali" value="<?= $santri['nik_wali'] ?>" />
													</div>
												</div>
												<div class="form-group col-md-6">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>Hubungan Wali</b></i>
															</div>
														</div>
														<select class='form-control' name='hubungan_wali' required>
															<option value=''>Pilih Hubungan</option>";
															<?php foreach ($hubwali as $val) { ?>
																<?php if ($santri['hubungan_wali'] == $val) { ?>
																	<option value='<?= $val ?>' selected><?= $val ?> </option>
																<?php  } else { ?>
																	<option value='<?= $val ?>'><?= $val ?> </option>
																<?php } ?>
															<?php } ?>
														</select>
													</div>
												</div>
												<div class="form-group col-md-12">
													<div class="input-group">
														<div class="input-group-prepend">
															<div class="input-group-text">
																<i class="text-info"><b>No Hp</b></i>
															</div>
														</div>
														<input class="form-control" onkeypress="return hanyaAngka(this);" maxlength="12" minlength="10" type="text" name="no_hp_wali" value="<?= $santri['no_hp_wali'] ?>" />
													</div>
												</div>



											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<button type="submit" id="btnsimpan" name="submit" class="btn btn-primary">Simpan</button>
												</div>
											</div>
										</form>
									</div>

									<div class="tab-pane fade" id="datadokumen" role="tabpanel" aria-labelledby="data-dokumen">
										<form id="form-berkas">
											<input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
											<div class="card" id="berkas-card">
												<div class="card-body">
													<div class="form-group row align-items-center">
														<label class="form-control-label col-sm-3 text-md-right">Kartu Keluarga</label>
														<div class="col-sm-6 col-md-9">

															<div class="custom-file">
																<input type="file" name="file_kk" class="custom-file-input" id="site-kk">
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
																<a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_kk'] ?>" class=" btn btn-sm btn-info"><i class="fa fa-eye"></i>Lihat File</a>

															<?php } ?>

														</div>
													</div>


													<div class="form-group row align-items-center">
														<label class="form-control-label col-sm-3 text-md-right">Ijazah/SKL</label>
														<div class="col-sm-6 col-md-9">

															<div class="custom-file">
																<input type="file" name="file_ijazah" class="custom-file-input" id="site-ijazah">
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
																<a title="" data-original-title="Cetak Surat" href="../<?= $santri['file_ijazah'] ?>" class=" btn btn-sm btn-info"><i class="fa fa-eye    "></i>Lihat File</a>
															<?php } ?>

														</div>
													</div>


												</div>
												<div class="card-footer bg-whitesmoke text-md-right">
													<button type="submit" class="btn btn-primary" id="save-btn">Save Changes</button>
													<button class="btn btn-secondary" type="button">Reset</button>
												</div>
											</div>
										</form>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		$(document).ready(function() {
			$('#form-dataakademik').submit(function(e) {
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'mod_santri/crud_santri.php?pg=dataakademik',
					data: $(this).serialize(),
					beforeSend: function() {
						$('#btnsimpan').prop('disabled', true);
					},
					success: function(data) {
						$('#btnsimpan').prop('disabled', false);
						swal({
							title: 'Sukses !!',
							text: 'Data Akademik  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
							type: 'success',
						});

					}
				});
				return false;
			});
		});
	</script>

	<script>
		// Fungsi filter anak berdasarkan kode parent & level
		function filterWilayah(parentKode, level) {
			return dataWilayah.filter(w => w.kode.startsWith(parentKode + '.') && w.kode.split('.').length === level);
		}

		// Ambil elemen
		const prov = document.getElementById('prov');
		const kab = document.getElementById('kab');
		const kec = document.getElementById('kec');
		const des = document.getElementById('desa');

		// Reset dropdown
		function resetDropdown(el, text) {
			el.innerHTML = `<option value="">-- Pilih ${text} --</option>`;
		}

		// Load Kabupaten
		function loadKabupaten(selectedNama = '') {
			resetDropdown(kab, "Kabupaten");
			resetDropdown(kec, "Kecamatan");
			resetDropdown(des, "Desa");

			let kodeProv = prov.options[prov.selectedIndex]?.dataset.kode;
			if (!kodeProv) return;

			filterWilayah(kodeProv, 2).forEach(k => {
				let sel = (selectedNama === k.nama) ? 'selected' : '';
				kab.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
			});

			if (selectedNama) loadKecamatan('<?php echo $santri['kec']; ?>');
		}

		// Load Kecamatan
		function loadKecamatan(selectedNama = '') {
			resetDropdown(kec, "Kecamatan");
			resetDropdown(des, "Desa");

			let kodeKab = kab.options[kab.selectedIndex]?.dataset.kode;
			if (!kodeKab) return;

			filterWilayah(kodeKab, 3).forEach(k => {
				let sel = (selectedNama === k.nama) ? 'selected' : '';
				kec.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
			});

			if (selectedNama) loadDesa('<?php echo $santri['desa']; ?>');
		}

		// Load Desa
		function loadDesa(selectedNama = '') {
			resetDropdown(des, "Desa");

			let kodeKec = kec.options[kec.selectedIndex]?.dataset.kode;
			if (!kodeKec) return;

			filterWilayah(kodeKec, 4).forEach(k => {
				let sel = (selectedNama === k.nama) ? 'selected' : '';
				des.innerHTML += `<option data-kode="${k.kode}" value="${k.nama}" ${sel}>${k.nama}</option>`;
			});
		}

		// ✅ Auto Load Saat Edit Data
		window.onload = function() {
			if ('<?php echo $santri['kab']; ?>') {
				loadKabupaten('<?php echo $santri['kab']; ?>');
			}
			if ('<?php echo $santri['kec']; ?>') {
				loadKecamatan('<?php echo $santri['kec']; ?>');
			}
			if ('<?php echo $santri['desa']; ?>') {
				loadDesa('<?php echo $santri['desa']; ?>');
			}
		};
	</script>

	<script>
		$(document).ready(function() {
			$('#form-datadiri').submit(function(e) {
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'mod_santri/crud_santri.php?pg=simpan',
					data: $(this).serialize(),
					beforeSend: function() {
						$('#btnsimpan').prop('disabled', true);
					},
					success: function(data) {
						$('#btnsimpan').prop('disabled', false);
						swal({
							title: 'Sukses !!',
							text: 'Data diri  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
							type: 'success',
						});

					}
				});
				return false;
			});
		});
	</script>



	<!-- simpan ayah -->
	<script>
		$(document).ready(function() {
			$('#form-dataayah').submit(function(e) {
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'mod_santri/crud_santri.php?pg=dataayah',
					data: $(this).serialize(),
					beforeSend: function() {
						$('#btnsimpan').prop('disabled', true);
					},
					success: function(data) {
						$('#btnsimpan').prop('disabled', false);
						swal({
							title: 'Sukses !!',
							text: 'Data Ayah  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
							type: 'success',
						});

					}
				});
				return false;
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
	<!-- simpan ibu -->
	<script>
		$(document).ready(function() {
			$('#form-dataibu').submit(function(e) {
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'mod_santri/crud_santri.php?pg=dataibu',
					data: $(this).serialize(),
					beforeSend: function() {
						$('#btnsimpan').prop('disabled', true);
					},
					success: function(data) {
						$('#btnsimpan').prop('disabled', false);
						swal({
							title: 'Sukses !!',
							text: 'Data ibu  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
							type: 'success',
						});

					}
				});
				return false;
			});
		});
	</script>

	<!-- simpan wali -->
	<script>
		$(document).ready(function() {
			$('#form-datawali').submit(function(e) {
				e.preventDefault();
				$.ajax({
					type: 'POST',
					url: 'mod_santri/crud_santri.php?pg=datawali',
					data: $(this).serialize(),
					beforeSend: function() {
						$('#btnsimpan').prop('disabled', true);
					},
					success: function(data) {
						$('#btnsimpan').prop('disabled', false);
						swal({
							title: 'Sukses !!',
							text: 'Data Wali  <?= $santri['nama_santri'] ?>  Berhasil disimpan',
							type: 'success',
						});

					}
				});
				return false;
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

	<!-- STATUS WALI -->

	<script>
		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=nama_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=nama_wali]").val($("input[name=nama_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=nama_wali]").val($("input[name=nama_ibu]").val());
			} else {
				$("input[name=nama_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("select[name=warga_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("select[name=warga_wali]").val($("select[name=warga_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("select[name=warga_wali]").val($("select[name=warga_ibu]").val());
			} else {
				$("select[name=warga_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=nik_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=nik_wali]").val($("input[name=nik_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=nik_wali]").val($("input[name=nik_ibu]").val());
			} else {
				$("input[name=nik_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=tempat_lahir_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=tempat_lahir_wali]").val($("input[name=tempat_lahir_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=tempat_lahir_wali]").val($("input[name=tempat_lahir_ibu]").val());
			} else {
				$("input[name=tempat_lahir_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=tgl_lahir_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=tgl_lahir_wali]").val($("input[name=tgl_lahir_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=tgl_lahir_wali]").val($("input[name=tgl_lahir_ibu]").val());
			} else {
				$("input[name=tgl_lahir_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("select[name=pendidikan_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("select[name=pendidikan_wali]").val($("select[name=pendidikan_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("select[name=pendidikan_wali]").val($("select[name=pendidikan_ibu]").val());
			} else {
				$("select[name=pendidikan_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("select[name=pekerjaan_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("select[name=pekerjaan_wali]").val($("select[name=pekerjaan_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("select[name=pekerjaan_wali]").val($("select[name=pekerjaan_ibu]").val());
			} else {
				$("select[name=pekerjaan_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("select[name=penghasilan_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("select[name=penghasilan_wali]").val($("select[name=penghasilan_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("select[name=penghasilan_wali]").val($("select[name=penghasilan_ibu]").val());
			} else {
				$("select[name=penghasilan_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=no_hp_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=no_hp_wali]").val($("input[name=no_hp_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=no_hp_wali]").val($("input[name=no_hp_ibu]").val());
			} else {
				$("input[name=no_hp_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=prov_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=prov_wali]").val($("input[name=prov_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=prov_wali]").val($("input[name=prov_ibu]").val());
			} else {
				$("input[name=prov_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=kab_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=kab_wali]").val($("input[name=kab_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=kab_wali]").val($("input[name=kab_ibu]").val());
			} else {
				$("input[name=kab_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=kec_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=kec_wali]").val($("input[name=kec_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=kec_wali]").val($("input[name=kec_ibu]").val());
			} else {
				$("input[name=kec_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=desa_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=desa_wali]").val($("input[name=desa_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=desa_wali]").val($("input[name=desa_ibu]").val());
			} else {
				$("input[name=desa_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=alamat_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=alamat_wali]").val($("input[name=alamat_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=alamat_wali]").val($("input[name=alamat_ibu]").val());
			} else {
				$("input[name=alamat_wali]").attr("readonly", true);
			}
		});

		$("input[name=status_wali]").change(function() {
			var status_wali = $(this).val();

			if (status_wali == 'Lainnya') {
				$("input[name=kodepos_wali]").removeAttr("readonly");
			} else if (status_wali == 'Sama Dengan Ayah') {
				$("input[name=kodepos_wali]").val($("input[name=kodepos_ayah]").val());
			} else if (status_wali == 'Sama Dengan Ibu') {
				$("input[name=kodepos_wali]").val($("input[name=kodepos_ibu]").val());
			} else {
				$("input[name=kodepos_wali]").attr("readonly", true);
			}
		});
	</script>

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
			url: 'mod_santri/crud_berkas.php?pg=ubah',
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