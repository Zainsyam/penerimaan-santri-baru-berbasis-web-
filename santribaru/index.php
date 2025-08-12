<?php
session_start();
require("../config/database.php");
require("../config/function.php");
require("../config/functions.crud.php");


if (isset($_SESSION['id_santri'])) {
  $santri = fetch($koneksi, 'santri', ['id_santri' => $_SESSION['id_santri']]);
  $tgl_lahirsantri = $santri['tgl_lahir'];
  // $tgl_mutasi = $santri['tgl_mutasi'];


?>


  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>PSB Online | <?= $setting['nama_pondok'] ?></title>
    <link rel="shortcut icon" href="<?= $url ?>/<?= $setting['logo'] ?>">

    <!-- Open Graph Meta-->
    <meta property="og:type" content="website">
    <meta http-equiv="Conten-Type" content="text/html; charset=utf-8" />

    <style>
      .btn {
        cursor: pointer
      }
    </style>


    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" href="../assets/modules/font-awesome/css/font-awesome.css">

    <link rel="stylesheet" href="../assets/modules/summernote/summernote-bs4.css">






    <script type="text/javascript">
      $(document).ready(function() {
        $('#santri').select2({
          placeholder: "Pilih santri",
          allowClear: true,
          language: "id"
        });
      });
    </script>
    <script src="../vendor/jquery-2.0.3.min.js" data-semver="2.0.3" data-require="jquery"></script>
    <style>
      .btn {
        cursor: pointer
      }

      .preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background-color: #fff;

      }

      .preloader .loading {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        font: 14px arial;
      }
    </style>
    <style>
      .modal-backdrop {
        position: inherit;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 900;
        background-color: #000;
      }
    </style>
    <style>
      .preloader {
        background: #fff;
        background-position: center center;
        background-size: 13%;
        position: fixed;
        left: 0;

        top: 0;
        width: 100%;
        height: 100%;
        z-index: 12345;
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center
      }

      .preloader .loader-logo {
        padding-bottom: 15px;
      }

      .preloader .loader-progress {
        height: 8px;
        border-radius: 15px;
        max-width: 200px;
        margin: 0 auto;
        display: block;
        background: #ecf0f4;
        overflow: hidden
      }

      .preloader .bar {
        width: 0%;
        height: 8px;
        display: block;
        background: #1b00ff
      }

      .preloader .percent {
        text-align: center;
        font-size: 24px;
      }

      .preloader .loading-text {
        text-align: center;
        font-size: 18px;
        font-weight: 500;
        padding-top: 15px
      }
    </style>
    <script type="text/javascript">
      function pilihan() {
        // membaca jumlah komponen dalam form bernama 'myform'
        var jumKomponen = document.myform.length;
        // jika checkbox 'Pilih Semua' dipilih   
        if (document.myform[0].checked == true) {
          // semua checkbox pada data akan terpilih
          for (i = 1; i <= jumKomponen; i++) {
            if (document.myform[i].type == "checkbox") document.myform[i].checked = true;
          }
        }
        // jika checkbox 'Pilih Semua' tidak dipilih
        else if (document.myform[0].checked == false) {
          // semua checkbox pada data tidak dipilih
          for (i = 1; i <= jumKomponen; i++) {
            if (document.myform[i].type == "checkbox") document.myform[i].checked = false;
          }
        }
      }
    </script>

  </head>

  <body class="app sidebar-mini">
    <div class="preloader">
      <div class="preloader-box">
        <div class="loader-logo"><img src="../assets/back/load.gif" width="160px" alt=""></div>
        <div class="loader-progress" id="progress_div">
          <div class="bar" id="bar1" style="width: 100%;"></div>
        </div>
        <div class="percent" id="percent1">100%</div>
        <div class="loading-text">
          Mohon Menunggu...
        </div>
      </div>
    </div>
    <!-- Navbar-->
    <header class="app-header">
      <a class="app-header__logo" href=".">
        <img src="../<?= $setting['logo_psb'] ?>" width="50" length="50" alt="PSB">
      </a>
      <!-- Sidebar toggle button-->
      <a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>

      <!-- Navbar Right Menu-->
      <ul class="app-nav">

        <?php
        if (!empty($santri['file_ijazah'])):
        ?>

          <!-- WA -->
          <li class="dropdown">
            <a class="app-nav__item" target="_blank"
              href="https://chat.whatsapp.com/GZZkGpahNtbJAfUyGmiKZB"
              aria-label="Open Profile Menu">
              <i class="fa fa-whatsapp fa-lg"></i>
            </a>
          </li>

        <?php endif; ?>



        <!--Notification Menu-->
        <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Show notifications"><i class="fa fa-bell-o fa-lg"></i><small class="label pull-right badge badge-danger"><?= rowcount($koneksi, 'pengumuman', ['jenis' => 1]) ?></small></a>
          <ul class="app-notification dropdown-menu dropdown-menu-right">
            <li class="app-notification__title">Kamu Mempunyai <?= rowcount($koneksi, 'pengumuman', ['jenis' => 1]) ?> Pesan Baru.</li>
            <div class="app-notification__content">
              <?php
              $query = mysqli_query($koneksi, "select * from pengumuman where jenis='1'");
              $no = 0;
              while ($pengumuman = mysqli_fetch_array($query)) {
                $tgl_pengumuman = strtotime($pengumuman['tgl']);
                $no++;

              ?>

                <li data-toggle="modal" data-target="#info<?= $no ?>"><a class="app-notification__item" href="javascript:;"><span class="app-notification__icon"><span class="fa-stack fa-lg"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-envelope fa-stack-1x fa-inverse"></i></span></span>
                    <div>
                      <!-- <a class="label pull-right badge badge-info" data-toggle="modal" href="#info<?= $no ?>"></a> -->
                      <button type="button" class="label pull-right badge badge-info" data-toggle="modal" data-target="#info<?= $no ?>">
                        Lihat
                      </button>


                      <p class="app-notification__message"><?= $pengumuman['judul'] ?></p>
                      <p class="app-notification__meta"><?php echo waktu_lalu("$tgl_pengumuman"); ?></p>
                    </div>
                  </a>
                </li>

              <?php }
              ?>


            </div>

          </ul>
        </li>
        <?php
        $query = mysqli_query($koneksi, "select * from pengumuman where jenis='1'");
        $no = 0;
        while ($pengumuman = mysqli_fetch_array($query)) {
          $no++;

          $tgl_pengumuman = strtotime($pengumuman['tgl']);
        ?>
          <div class="modal fade" id="info<?= $no ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <form id="form-foto<?= $no ?>">
                  <input type="hidden" value="<?= $santri['id_santri'] ?>" name="id_santri" class="form-control"="">
                  <div class="modal-header">
                    <h5 class="modal-title"><?= $pengumuman['judul'] ?><p class="app-notification__meta"><?php echo waktu_lalu("$tgl_pengumuman"); ?></p>
                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">

                    <div class="card" id="settings-card">

                      <div class="card-body">
                        <p><?= $pengumuman['pengumuman'] ?></p>

                      </div>
                      <div class="card-footer bg-whitesmoke text-md-right">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php }
        ?>

        <!-- User Menu-->
        <li><a class="app-nav__item" href="logout.php" ><i class="fa fa-sign-out fa-lg"></i></a>
        </li>

      </ul>

    </header>

    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar ">
      <?php include "menu.php" ?>
    </aside>
    <main class="app-content">
      <?php include "content.php"; ?>

    </main>
    <!-- Essential javascripts for application to work-->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="../js/plugins/pace.min.js"></script>
    <!-- Page specific javascripts-->
    <script type="text/javascript" src="../js/plugins/bootstrap-notify.min.js"></script>
    <script type="text/javascript" src="../js/plugins/sweetalert.min.js"></script>


    <!-- Page specific javascripts-->
    <script type="text/javascript" src="../js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/plugins/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">
      $('#sampleTable').DataTable();
    </script>


    <script type="text/javascript" src="../js/plugins/chart.js"></script>


    <!-- CORE SCRIPTS-->

    <script>
      $('.preloader').css('display', 'none');
    </script>
    <?php if ($setting['orda'] == 1) { ?>
      <?php


      //Inisialisasi nilai variabel awal
      $nama_kelas = "";
      $total = null;

      //Query SQL
      $sql = "SELECT nama_orda FROM orda GROUP BY id_orda";
      $hasil = mysqli_query($koneksi, $sql);

      while ($data = mysqli_fetch_array($hasil)) {

        //Mengambil nilai nama_jurusan dari database
        $jur = $data['nama_orda'];
        $nama_kelas .= "'$jur'" . ", ";
      }



      ?>
      <script type="text/javascript">
        var data = {
          labels: [<?php echo $nama_kelas; ?>],
          datasets: [{
            label: "My First dataset",
            fillColor: "rgba(220,220,220,0.2)",
            strokeColor: "rgba(220,220,220,1)",
            pointColor: "rgba(220,220,220,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(220,220,220,1)",
            data: [<?php echo $total; ?>],
          }, ]
        };
        var pdata = [{
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'l', 'status' => 1,]) ?>,
            color: "#46BFBD",
            highlight: "#5AD3D1",
            label: "Laki Laki"
          },
          {
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'p', 'status' => 1]) ?>,
            color: "#F7464A",
            highlight: "#FF5A5E",
            label: "Perempuan"
          }
        ]
        var ctxb = $("#barChartDemo").get(0).getContext("2d");
        var barChart = new Chart(ctxb).Bar(data);
        var ctxp = $("#pieChartDemo").get(0).getContext("2d");
        var pieChart = new Chart(ctxp).Pie(pdata);
      </script>
    <?php } ?>
    <?php if ($setting['orda'] == 2) { ?>
      <script type="text/javascript">
        var data = {
          labels: ["Kelas 7", "Kelas 8", "Kelas 9"],
          datasets: [{
            label: "My First dataset",
            fillColor: "rgba(220,220,220,0.2)",
            strokeColor: "rgba(220,220,220,1)",
            pointColor: "rgba(220,220,220,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(220,220,220,1)",
            data: [<?= rowcount($koneksi, 'santri', ['kelas' => 7]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 8]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 9]) ?>]
          }, ]
        };
        <?php $query = mysqli_query($koneksi, "select * from santri where status = '1'");
        ?>
        var pdata = [{
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'l', 'status' => 1,]) ?>,
            color: "#46BFBD",
            highlight: "#5AD3D1",
            label: "Laki Laki"
          },
          {
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'p', 'status' => 1,]) ?>,
            color: "#F7464A",
            highlight: "#FF5A5E",
            label: "Perempuan"
          }
        ]
        var ctxb = $("#barChartDemo").get(0).getContext("2d");
        var barChart = new Chart(ctxb).Bar(data);
        var ctxp = $("#pieChartDemo").get(0).getContext("2d");
        var pieChart = new Chart(ctxp).Pie(pdata);
      </script>
    <?php } ?>
    <?php if ($setting['orda'] == 3) { ?>
      <script type="text/javascript">
        var data = {
          labels: ["Kelas 1", "Kelas 2", "Kelas 3", "Kelas 4", "Kelas 5", "Kelas 6"],
          datasets: [{
            label: "My First dataset",
            fillColor: "rgba(220,220,220,0.2)",
            strokeColor: "rgba(220,220,220,1)",
            pointColor: "rgba(220,220,220,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(220,220,220,1)",
            data: [<?= rowcount($koneksi, 'santri', ['kelas' => 1]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 2]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 3]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 4]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 5]) ?>, <?= rowcount($koneksi, 'santri', ['kelas' => 6]) ?>]
          }, ]
        };
        var pdata = [{
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'l', 'status' => 1,]) ?>,
            color: "#46BFBD",
            highlight: "#5AD3D1",
            label: "Laki Laki"
          },
          {
            value: <?= rowcount($koneksi, 'santri', ['jenkel' => 'p', 'status' => 1,]) ?>,
            color: "#F7464A",
            highlight: "#FF5A5E",
            label: "Perempuan"
          }
        ]
        var ctxb = $("#barChartDemo").get(0).getContext("2d");
        var barChart = new Chart(ctxb).Bar(data);
        var ctxp = $("#pieChartDemo").get(0).getContext("2d");
        var pieChart = new Chart(ctxp).Pie(pdata);
      </script>
    <?php } ?>
    <!-- dari stisla-->
    <script type="text/javascript" src="../assets/modules/summernote/summernote-bs4.js"></script>

    <!-- General JS Scripts -->
    <script src="../assets/modules/popper.js"></script>

    <script src="../assets/modules/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/modules/nicescroll/jquery.nicescroll.min.js"></script>
    <script src="../assets/modules/moment.min.js"></script>
    <script src="../assets/js/stisla.js"></script>


    <script src="../assets/js/custom.js"></script>
    <script>
      $(document).ready(function() {
        $('#summernote').summernote();
      });
    </script>
    <script type="text/javascript">
      var url = window.location;
      // for sidebar menu entirely but not cover treeview
      $('ul.sidebar-menu a').filter(function() {
        return this.href == url;
      }).parent().addClass('active');
      // for treeview
      $('ul.dropdown-menu a').filter(function() {
        return this.href == url;
      }).closest('.treeview').addClass('active');
    </script>
    <script src="../assets/modules/bootstrap-daterangepicker/daterangepicker.js"></script>

    <script>
      function hanyaAngka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))

          return false;
        return true;
      }
    </script>

  </body>
  <footer>
    <div class="page-footer">

      <div class="col text-right">
        <br>
        <a class="text-muted">Powered by <a href="https://psb.lubangsa.org/" target="_blank">IT Lubangsa</a></a>
        <p class="text-muted">© <?= date('Y') ?> <?= $setting['nama_pondok'] ?>. All rights reserved.</p>
      </div>
      <div class="col text-center">
      </div>
    </div>
  </footer>

  </html>
<?php
} else {
  include "masuk.php";
}
?>