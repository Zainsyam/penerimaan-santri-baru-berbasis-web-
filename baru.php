<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $setting['nama_pondok'] ?></title>
  <meta content="psb" name="psb online, madrasah, siswa, baru, daftar, sumbersari">
  <meta content="sumbersari, santri, baru" name="pesantren">

  <!-- Favicons -->
  <link href="<?= $setting['logo'] ?>" rel="icon">
  <link href="<?= $setting['logo'] ?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="views/vendor/aos/aos.css" rel="stylesheet">
  <link href="views/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="views/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="views/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="views/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="views/vendor/remixicon/remixicon.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <?php if ($setting['psb'] == 2) { ?>
    <link href="views/css/kuning.css" rel="stylesheet">
  <?php } ?>
  <?php if ($setting['psb'] == 3) { ?>
    <link href="views/css/hijau.css" rel="stylesheet">
  <?php } ?>
  <?php if ($setting['psb'] == 4) { ?>
    <link href="views/css/biru.css" rel="stylesheet">
  <?php } ?>
  <?php if ($setting['psb'] == 5) { ?>
    <link href="views/css/style.css" rel="stylesheet">
  <?php } ?>

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center header-transparent">
    <div class="container d-flex align-items-center justify-content-between">

      <div class="logo">
        <!-- <h1><a href="index.php"><?= $setting['logo_psb'] ?></a></h1> -->
        <img src="<?= $setting['logo_psb'] ?>" alt="">
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">Ekstrakurikuler</a></li>
           <li><a class="nav-link scrollto" href="#pengumuman">pengumuman</a></li>
          <li><a class="nav-link scrollto" href="#alur">Alur Pendaftaran</a></li>
          <li><a class="nav-link scrollto" href="#sarat">Persyaratan</a></li>
          <li><a class="nav-link scrollto" href="./datadaftar.php">Cek Pendaftar</a></li>

        </ul>
      </nav>
      <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero">

    <div class="container">
      <div class="row justify-content-between">
        <div class="col-lg-7 pt-5 pt-lg-0 order-2 order-lg-1 d-flex align-items-center">
          <div data-aos="zoom-out">

            <h1>Selamat Datang di Website<br><span>PENERIMAAN SANTRI BARU</span></h1>
            <h2><?= $setting['nama_pondok'] ?></h2>
            <div class="text-center text-lg-start">
              <a class="btn-get-started scrollto " href="daftar.php">DAFTAR</a>
              <a target="_blank" href="https://drive.google.com/file/d/1YrPiqg-tqGZtUHTizZaR4C4kpzNd6RnE/view?usp=sharing" class="btn-get-started scrollto">BROSUR</a>
              <a href="santribaru" class="btn btn-warning" style="margin: 5px; border-radius: 50px;">
                <i class="bi bi-door-open"></i> &nbsp;
                <b>LOGIN</b></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="300">
          <img src="<?= $setting['logo'] ?>" class="img-fluid animated" alt="">
        </div>
      </div>
    </div>

    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
      <defs>
        <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z">
      </defs>
      <g class="wave1">
        <use xlink:href="#wave-path" x="50" y="3" fill="rgba(255,255,255, .1)">
      </g>
      <g class="wave2">
        <use xlink:href="#wave-path" x="50" y="0" fill="rgba(255,255,255, .2)">
      </g>
      <g class="wave3">
        <use xlink:href="#wave-path" x="50" y="9" fill="#fff">
      </g>
    </svg>

  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch" data-aos="fade-right">
            <a target="_blank" href="https://youtu.be/ZW2819K2ino" class="venobox play-btn mb-4" data-vbtype="video" data-autoplay="true"></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5" data-aos="fade-left">
            <h3>EKSTRAKURIKULER</h3>
            <p>PP. Annuqayah daerah Lubangsa menyediakan ekstrakurikuler bagi santri untuk meningkatkan kualitas di berbagai bidang sebagaimana berikut,</p>

            <div class="icon-box" data-aos="zoom-in" data-aos-delay="100">
              <div class="icon"><i class="bx bx-trophy"></i></div>
              <h4 class="title"><a href="">Organisasi Daerah</a></h4>
              <p class="description">Merupakan wadah berproses dalam berorganisasi bagi seluruh santri yang diklasifikasi sesuai daerah asal. </p>
            </div>

            <div class="icon-box" data-aos="zoom-in" data-aos-delay="200">
              <div class="icon"><i class="bx bx-gift"></i></div>
              <h4 class="title"><a href="">Lembaga Pembidangan</a></h4>
              <p class="description">Merupakan tempat pembelajaran dan pengembangan bagi santri sesuai minat dan bakatnya masing-masing yang disediakan asrama khusus.</p>
            </div>

            <div class="icon-box" data-aos="zoom-in" data-aos-delay="300">
              <div class="icon"><i class="bx bx-building"></i></div>
              <h4 class="title"><a href="lubangsa.org">Komunitas</a></h4>
              <p class="description">Merupakan ruang berekspresi santri dalam bidang seni-budaya, olahraga dll.</p>
            </div>

          </div>
        </div>

      </div>
    </section>
<section id="pengumuman" class="faq section-bg">

      <div class="container">

        <div class="row gy-4">

          <div class="row mt-12">
            <?php $query = mysqli_query($koneksi, "SELECT * FROM pengumuman where jenis='2'");
            while ($data = mysqli_fetch_array($query)) {
            ?>
              <div class="col-sm-6">
                <div class="card">
                  <div class="card-header text-white" style="background-color: #006b49ff">
                    <h4><?= $data['judul'] ?></h4>

                  </div>
                  <div class="card-body">
                    <div class="activities">
                      <div class="activity">
                        <div class="activity-icon bg-primary text-white shadow-primary">
                          <i class="fa fa-bullhorn"></i>
                        </div>
                        <div class="activity-detail">


                          <p><?= $data['pengumuman'] ?></p>
                        </div>
                      </div>

                    </div>
                  </div>


                </div>


              </div>
            <?php } ?>
          </div>

        </div>

      </div>

    </section>

    <!-- ======= Details Section ======= -->
    <section id="alur" class="alur">
      <div class="container">

        <div class="row content">
          <div class="col-md-4" data-aos="fade-right">
            <img src="views/img/alir.png" class="img-fluid" alt="">
          </div>
          <div class="col-md-8 pt-4" data-aos="fade-up">
            <h3>ALUR PENDAFTARAN</h3>
            <p class="fst-italic">
              Silakan Simak Alur Pendaftaran sebelum Melakukan Pendaftaran di PSB Online <?= $setting['nama_pondok'] ?>
            </p>
            <ul>
              <li><i class="bi bi-check"></i> Daftar di portal PSB <?= $setting['nama_pondok'] ?> untuk mendapatkan akun calon Santri <a href="./daftar.php" class="btn btn-primary btn-block btn-login">Daftar Sekarang</a></li>
              <li><i class="bi bi-check"></i> Jika sukses mendapatkan akun, silakan gunakan username dan password saat pendaftaran untuk <a href="./santribaru" class="btn btn-success btn-block btn-login">Login</a></p>
              </li>
              <li><i class="bi bi-check"></i> Lengkapi formulir pendaftaran online dengan data yang lengkap dan dengan sebenar-benarnya.</li>
              <li><i class="bi bi-check"></i> Cetak formulir PSB yang sudah diisi dengan data lengkap dan cetak bukti pembayaran.</li>
              <li><i class="bi bi-check"></i> Jika pendaftaranmu diterima, maka bawa hasil cetak formulir dan bukti pembayaran sebagai verifikasi pendaftaranmu ke Sekretariat PSB Lubangsa.</li>
            </ul>
            <p>Mudah kan? Ayo bergabung bersama kami. Kami tunggu pilihan tepatmu. Jika ada pertanyaan, jangan ragu, segera hubungi kami di <a href="https://api.whatsapp.com/send/?phone=<?= $setting['nolivechat'] ?>&text=Assalamulaikum Wr. Wb." class="btn btn-success btn-block btn-login">Whatsapp</a></p>

          </div>
        </div>
      </div>
    </section>

    <section id="sarat" class="sarat">
      <div class="container">
        <div class="row content">
          <div class="col-md-4 order-1 order-md-2" data-aos="fade-left">
            <img src="views/img/aduh.png" class="img-fluid" alt="">
          </div>
          <div class="col-md-8 pt-5 order-2 order-md-1" data-aos="fade-up">
            <h3>PERSYARATAN</h3>
            <p class="fst-italic">
              Sebelum mendaftarkan diri, silakan simak persyaratan pendaftaran berikut :
            </p>
            <ul>
              <li><i class="bi bi-journal-richtext "></i> Isi Formulir</li>
              <li><i class="bi bi-journal-richtext "></i> Pas Foto 3x4 *</li>
              <li><i class="bi bi-journal-richtext "></i> Kartu Keluarga *</li>
              <li><i class="bi bi-journal-richtext "></i> Ijazah / SKL *</li>

            </ul>
            <p class="fst-italic">
              * nb : bisa dengan file jpg / png /
            </p>
          </div>
        </div>
      </div>
    </section>




    <!-- ======= F.A.Q Section ======= -->
    <section id="faq" class="faq section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>F.A.Q</h2>
          <p>Pertanyaan yang Sering Diajukan</p>
        </div>

        <div class="faq-list">
          <ul>
            <li data-aos="fade-up">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse" data-bs-target="#faq-list-1">Jika Ijazah belum diterbitkan, apakah tetap bisa mendaftar? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse show" data-bs-parent=".faq-list">
                <p>
                  Tetap bisa. Kamu dapat melampirkan Surat Keterangan Lulus (SKL) dari pondokmu.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="100">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-2" class="collapsed">Saya kesulitan mendaftarkan diri, apakah siap dibantu? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Kami siap membantu proses pendaftaranmu sampai sukses. Segara hubungi kami.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-3" class="collapsed">Ketika sowan Pengasuh, apakah seluruh berkas yang diupload di PSB Online harus dibawa? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Tidak. Seluruh berkas yang kamu upload di PSB Online tidak perlu dibawa saat Sowan ke Pengasuh. kamu cukup membawa hasil cetak formulir pendaftaran sebagai verifikasi pendaftaranmu ke sekretariat PSB Lubangsa.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="300">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-4" class="collapsed">Jika pendaftaran saya sudah diterima, apakah harus bertempat di kamar yang ditentukan panitia? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                <p>
                  Tidak. Kamu bisa memilih kamarmu sendiri sesuai keinginan. Akan tetapi kamu dapat meminta bantuan panitia untuk menentukan kamarmu nanti.
                </p>
              </div>
            </li>

          </ul>
        </div>

      </div>
    </section><!-- End F.A.Q Section -->



  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-12 col-md-6">
            <div class="footer-info">
              <h3><?= $setting['nama_pondok'] ?></h3>
              <p class="pb-3"><?= $setting['alamat'] ?>, <?= $setting['kec'] ?>, <?= $setting['kab'] ?>, <?= $setting['provinsi'] ?></p>
              <p>

                <!-- <?= $setting['kota'] ?><br><br>
                <?= $setting['provinsi'] ?><br><br> -->
                <strong>Phone:</strong> <?= $setting['no_telp'] ?><br>
                <strong>Email:</strong> <?= $setting['email'] ?><br>
              </p>


            </div>
          </div>
        </div>

        <div class="container">
          <div class="copyright">
            Copyright <strong><span><?= $setting['nama_pondok'] ?></span></strong>. All Rights Reserved
          </div>
          <div class="credits">
            Designed by <a href="./login.php">IT Lubangsa</a>
          </div>
        </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>
</body>

</html>

<!-- Vendor JS Files -->
<script src="views/vendor/aos/aos.js"></script>
<script src="views/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="views/vendor/glightbox/js/glightbox.min.js"></script>
<script src="views/vendor/swiper/swiper-bundle.min.js"></script>


<!-- Template Main JS File -->
<script src="views/js/main.js"></script>
<script type="text/javascript">
  (function() {
    var options = {
      whatsapp: "<?= $setting['nolivechat'] ?>", // WhatsApp number
      email: "<?= $setting['email'] ?>", // Email
      call_to_action: "Hubungi Kami!!!", // Call to action
      button_color: "#129BF4", // Color of button
      position: "left", // Position may be 'right' or 'left'
      order: "whatsapp,email", // Order of buttons
      pre_filled_message: "<?= $setting['livechat'] ?>", // WhatsApp pre-filled message
    };
    var proto = document.location.protocol,
      host = "getbutton.io",
      url = proto + "//static." + host;
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url + '/widget-send-button/js/init.js';
    s.onload = function() {
      WhWidgetSendButton.init(host, proto, options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
  })();
</script>