<?php
$totalbayar = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM bayar WHERE verifikasi=1 "));
$pendingbayar = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(id_santri) as penbayar FROM bayar WHERE verifikasi=0 "));
?>
<div class="app-title">
	<div>
		<h1><i class="fa fa-dashboard"></i> Dashboard</h1>
		<p>Selamat Datang <b><?= $user['nama_user'] ?></b> Di Aplikasi PSB Online </p>
	</div>
	<ul class="app-breadcrumb breadcrumb">
		<li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
		<li class="breadcrumb-item"><a href="#">Dashboard</a></li>
	</ul>
</div>

<div class="row">


	<div class="col-md-6 col-lg-4">

		<a href="?pg=santri" style="text-decoration: none;">
			<div class="widget-small primary coloured-icon"><i class="icon fa fa-users fa-3x"></i>
				<div class="info">
					<h4>Pendaftar</h4>
					<p><b><?= rowcount($koneksi, 'santri', ['jenis' => 1]) ?></b></p>
				</div>
			</div>
		</a>
	</div>
	<div class="col-md-6 col-lg-4">
		<a href="?pg=diterima" style="text-decoration: none;">
			<div class="widget-small info coloured-icon"><i class="icon fa fa fa-users fa-3x"></i>
				<div class="info">
					<h4>Terima</h4>
					<p><b><?= rowcount($koneksi, 'santri', ['jenis' => 1, 'status' => 1]) ?></b></p>
				</div>
			</div>
		</a>
	</div>
	<div class="col-md-6 col-lg-4">
		<a href="?pg=mukim" style="text-decoration: none;">
			<div class="widget-small warning coloured-icon"><i class="icon fa fa fa-users fa-3x"></i>
				<div class="info">
					<h4>Mukim</h4>
					<p><b><?= rowcount($koneksi, 'santri', ['jenis' => 1, 'ket_mukim' => 'Mukim']) ?></b></p>
				</div>
			</div>
		</a>
	</div>



	<div class="col-md-6 col-lg-4">
		<a href="?pg=bayar" style="text-decoration: none;">
			<div class="widget-small primary coloured-icon"><i class="icon fa fa-dollar fa-3x"></i>
				<div class="info">
					<h4>Total Pembayaran</h4>
					<p><b><?= "Rp. " . number_format($totalbayar['total'], 0, ",", ".") ?></b></p>
				</div>
			</div>
		</a>
	</div>
	<div class="col-md-6 col-lg-4">
		<a href="?pg=bayar" style="text-decoration: none;">
			<div class="widget-small info coloured-icon"><i class="icon fa fa-dollar fa-3x"></i>
				<div class="info">
					<h4>Sudah Di Cek</h4>
					<p><b><?= rowcount($koneksi, 'bayar', ['verifikasi' => 1]) ?></b></p>
				</div>
			</div>
		</a>
	</div>
	<div class="col-md-6 col-lg-4">
		<a href="?pg=bayar" style="text-decoration: none;">
			<div class="widget-small warning coloured-icon"><i class="icon fa fa-dollar fa-3x"></i>
				<div class="info">
					<h4>Belum Di Cek</h4>
					<p><b><?= rowcount($koneksi, 'bayar',  ['verifikasi' => 0]) ?></b></p>
				</div>
			</div>
		</a>
	</div>

</div>





<?php if ($setting['psb'] == 1) { ?>


	<script>
		$('#hapus').on('click', '.hapus', function() {
			var id = $(this).data('id');
			console.log(id);

			swal({
				title: "Peringatan!!",
				text: "Kamu akan keluar dari halaman ini",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Ya. Lanjutkan!",
				cancelButtonText: "Tidak..Batalkan!",
				closeOnConfirm: false,
				closeOnCancel: false
			}, function(isConfirm) {
				if (isConfirm) {
					$.ajax({
						url: 'logout2.php',
						method: "POST",
						success: function(data) {
							swal({
								title: 'Sukses !!',
								text: 'Logout Berhasil',
								type: 'success',
							});
							setTimeout(function() {
								window.location.reload();
							}, 1000);
						}
					});
				} else {
					swal("Batal !!", "Yakin Anda akan Batalkan :)", "error");
				}
			});
		});
	</script>
<?php } else { ?>
	<script>
		$('#hapus').on('click', '.hapus', function() {
			var id = $(this).data('id');
			console.log(id);

			swal({
				title: "Peringatan!!",
				text: "Kamu akan keluar dari halaman ini",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Ya. Lanjutkan!",
				cancelButtonText: "Tidak..Batalkan!",
				closeOnConfirm: false,
				closeOnCancel: false
			}, function(isConfirm) {
				if (isConfirm) {
					$.ajax({
						url: 'logout.php',
						method: "POST",
						success: function(data) {
							swal({
								title: 'Sukses !!',
								text: 'Logout Berhasil',
								type: 'success',
							});
							setTimeout(function() {
								window.location.reload();
							}, 1000);
						}
					});
				} else {
					swal("Batal !!", "Yakin Anda akan Batalkan :)", "error");
				}
			});
		});
	</script>
<?php } ?>


<div class="row">
	<div class="col-md-6 mb-5">
		<div class="card-header text-white" style="background-color: #00a65a">
			<h5>Statistik Organisasi Daerah</h5>
		</div>

		<div class="tile">
			<div class="embed-responsive embed-responsive-16by9">
				<canvas class="embed-responsive-item" id="barChartDemo3"></canvas>
			</div>
		</div>
	</div>

	<div class="col-md-6 mb-5">
		<div class="card-header text-white" style="background-color: #ffc107">
			<h5>Statistik Lembaga Formal</h5>
		</div>

		<div class="tile">
			<div class="embed-responsive embed-responsive-16by9">
				<canvas class="embed-responsive-item" id="barChartDemo4"></canvas>
			</div>
		</div>
	</div>



</div>