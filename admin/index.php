<?php
// Check if the user is logged in and has the correct role

require("../config/database.php");
require("../config/function.php");
require("../config/functions.crud.php");
require("../config/auth.php");
cekAkses('admin');

if (isset($_SESSION['rolers'])) {
  $user = mysqli_fetch_array(mysqli_query($koneksi, "select * from user where rolers='$_SESSION[rolers]'"));
  $kiai = mysqli_fetch_array(mysqli_query($koneksi, "select * from kiai"));

?>

  <head>
    <?php include "template/head.php"; ?>
  </head>
  <script id='pixel-script-poptin' src='https://cdn.popt.in/pixel.js?id=68e723e4e2562' async='true'></script>

  <body class="app sidebar-mini">
    <div class="pre-loader">
      <div class="pre-loader-box">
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
    <header class="app-header"><a class="app-header__logo" href="."><img src="../<?= $setting['logo_psb'] ?>" width="100" alt="psb"></a>
      <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>

      <!-- Navbar Right Menu-->
      <ul class="app-nav">

        <!--Notification Menu-->
        <?php if ($user['rolers'] == "admin") { ?>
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

                  <li><a class="app-notification__item" href="javascript:;"><span class="app-notification__icon"><span class="fa-stack fa-lg"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-envelope fa-stack-1x fa-inverse"></i></span></span>
                      <div>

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
              <li class="app-notification__footer"><a href="?pg=pengumuman">See all notifications.</a></li>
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
                      <h5 class="modal-title"><?= $pengumuman['judul'] ?></h5>
                      <p class="app-notification__meta"><?php echo waktu_lalu("$tgl_pengumuman"); ?></p>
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

        <?php } else { ?>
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

                  <li><a class="app-notification__item" href="javascript:;"><span class="app-notification__icon"><span class="fa-stack fa-lg"><i class="fa fa-circle fa-stack-2x text-primary"></i><i class="fa fa-envelope fa-stack-1x fa-inverse"></i></span></span>
                      <div>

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
              <li class="app-notification__footer"><a href="?pg=pengumuman">See all notifications.</a></li>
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
                      <h5 class="modal-title"><?= $pengumuman['judul'] ?></h5>
                      <p class="app-notification__meta"><?php echo waktu_lalu("$tgl_pengumuman"); ?></p>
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




      </ul>
      </li>

    <?php } ?>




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

    <script type="text/javascript">
      $('#demoNotify').click(function() {
        $.notify({
          title: "Update Complete : ",
          message: "Something cool is just updated!",
          icon: 'fa fa-check'
        }, {
          type: "info"
        });
      });
      $('#demoSwal').click(function() {
        swal({
          title: "Are you sure?",
          text: "You will not be able to recover this imaginary file!",
          type: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes, delete it!",
          cancelButtonText: "No, cancel plx!",
          closeOnConfirm: false,
          closeOnCancel: false
        }, function(isConfirm) {
          if (isConfirm) {
            swal("Deleted!", "Your imaginary file has been deleted.", "success");
          } else {
            swal("Cancelled", "Your imaginary file is safe :)", "error");
          }
        });
      });
    </script>
    <script>
      $(document).ready(function() {
        var elapsedTime = 0;
        var interval = setInterval(function() {
          timer()
        }, 10);

        function progressbar(percent) {
          document.getElementById("bar1").style.width = percent + '%';
          document.getElementById("percent1").innerHTML = percent + '%';
        }

        function deleteCookie(name) {
          document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
        }

        function timer() {
          if (elapsedTime > 10) {
            var RDMData = decodeURIComponent(getCookie("rdmData"));
            if (RDMData !== "") {
              try {
                var login = JSON.parse(RDMData);
                if (login.status && login.status !== "") {
                  clearInterval(interval);
                  deleteCookie("rdmData"); // hapus cookie sebelum redirect
                  window.location.href = "<?= $url ?>/" + login.status;
                  return;
                }
              } catch (e) {
                console.error("Gagal parsing rdmData:", e);
              }
            }
            clearInterval(interval);
            $(".pre-loader").hide();
          } else {
            progressbar(elapsedTime);
          }
          elapsedTime++;
        }

        function getCookie(cname) {
          var name = cname + "=";
          var decodedCookie = decodeURIComponent(document.cookie);
          var ca = decodedCookie.split(';');
          for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
              c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
              return c.substring(name.length, c.length);
            }
          }
          return "";
        }


      });
      $.blockUI.defaults.message = "<h4>Harap bersabar...<br>Sedang memproses data.</h4>";
      $.blockUI.defaults.baseZ = 9000;
      $('a[href$="#"]').click(function(event) {
        event.preventDefault ? event.preventDefault() : event.returnValue = false;

      });
      if ('serviceWorker' in navigator) {

        navigator.serviceWorker.register('https://rdm.ma.nwkaltara.web.id/rdm-sw.js?ver=1.0.3&revision=20210806202524', {
            scope: 'https://rdm.ma.nwkaltara.web.id/'
          })
          .then(function(registration) {

            console.log('Service Worker Registered');
          });

        navigator.serviceWorker.ready.then(function(registration) {
          console.log('Service Worker Ready');
        });

      }
    </script>
    <!-- CORE SCRIPTS-->

    <script>
      $('.preloader').css('display', 'none');
    </script>

    <script type="text/javascript">
      <?php
      $tahun = date('Y') - 3;
      $tahun1 = date('Y') - 2;
      $tahun2 = date('Y') - 1;
      $tahun3 = date('Y');
      $hitung = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun]);
      $hitung1 = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun1]);
      $hitung2 = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun2]);
      $hitung3 = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun3]);


      ?>


      var data = {
        labels: [
          <?php $query = mysqli_query($koneksi, "select * from santri  where status ='3' group by tahun_lulus  ");
          $no = 0;
          while ($tahun_lulus = mysqli_fetch_array($query)) {
            $hitung = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun_lulus['tahun_lulus']]);
            $no++;


          ?>

            "<?= $tahun_lulus['tahun_lulus'] ?>", <?php } ?>
        ],
        datasets: [

          {
            label: "Data Alumni",
            fillColor: "rgba(151,187,205,0.2)",
            strokeColor: "rgba(151,187,205,1)",
            pointColor: "rgba(151,187,205,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(151,187,205,1)",
            data: [
              <?php $query = mysqli_query($koneksi, "select * from santri  where status ='3' group by tahun_lulus  ");
              $no = 0;
              while ($tahun_lulus = mysqli_fetch_array($query)) {
                $hitung = rowcount($koneksi, 'santri', ['tahun_lulus' => $tahun_lulus['tahun_lulus']]);
                $no++;


              ?>

                "<?= $hitung ?>", <?php } ?>
            ],

          },

        ]
      };
      var data22 = {
        labels: [
          <?php
          $query = mysqli_query($koneksi, "select * from santri_sowan");
          $no = 0;
          while ($santri_sowan = mysqli_fetch_array($query)) {

            $hitung = rowcount($koneksi, 'santri', ['id_santri' => $santri_sowan['santri_id']]);
            $no++;
          ?> "<?= $santri_sowan['santri_id'] == $hitung['id_santri'] ?>", <?php } ?>
        ],
        datasets: [{
            label: "Data Alumni",
            fillColor: "rgba(151,187,205,0.2)",
            strokeColor: "rgba(151,187,205,1)",
            pointColor: "rgba(151,187,205,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(151,187,205,1)",
            data: [
              <?php
              $query = mysqli_query($koneksi, "select * from santri_sowan");
              $no = 0;
              while ($santri_sowan = mysqli_fetch_array($query)) {

                $jumlahh = rowcount($koneksi, 'santri', ['id_santri' => $santri_sowan['santri_id']]);
                $no++;
              ?> "<?= $jumlahh ?>", <?php } ?>
            ],
          },

        ]
      };




      var ctxb = $("#barChartDemo2").get(0).getContext("2d");
      var barChart = new Chart(ctxb).Bar(data22);
    </script>
    <script type="text/javascript">
      var data2 = {
        labels: [
          <?php
          $query = mysqli_query($koneksi, "select * from orda where status=1");
          $no = 0;
          while ($ordaa = mysqli_fetch_array($query)) {
            $hitung = rowcount($koneksi, 'santri', ['ordaa' => $ordaa['kode']]);
            $no++;
          ?> "<?= $ordaa['kode'] ?>", <?php } ?>
        ],
        datasets: [{
            label: "Data Alumni",
            fillColor: "rgba(151,187,205,0.2)",
            strokeColor: "rgba(151,187,205,1)",
            pointColor: "rgba(151,187,205,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(151,187,205,1)",
            data: [
              <?php
              $query = mysqli_query($koneksi, "select * from orda");
              $no = 0;
              while ($ordaa = mysqli_fetch_array($query)) {
                $jumlah = rowcount($koneksi, 'santri', ['ordaa' => $ordaa['kode']]);
                $no++;
              ?> "<?= $jumlah ?>", <?php } ?>
            ],
          },

        ]
      };

      var ctxb = $("#barChartDemo3").get(0).getContext("2d");
      var barChart = new Chart(ctxb).Bar(data2);
    </script>


    <script type="text/javascript">
      var data9 = {
        labels: [
          <?php
          $query = mysqli_query($koneksi, "select * from lembaga_formal");
          $no = 0;
          while ($formal = mysqli_fetch_array($query)) {
            $hitung = rowcount($koneksi, 'santri', ['lembaga_formall' => $formal['nama_lembagaformal']]);
            $no++;
          ?> "<?= $formal['nama_lembagaformal'] ?>", <?php } ?>
        ],
        datasets: [{
            label: "Data Santri Baru Di Lembaga Formal",
            fillColor: "rgba(156,8887,7095,0.2)",
            strokeColor: "rgba(151,187,205,1)",
            pointColor: "rgba(151,187,205,1)",
            pointStrokeColor: "#fff",
            pointHighlightFill: "#fff",
            pointHighlightStroke: "rgba(151,187,205,1)",
            data: [
              <?php
              $query = mysqli_query($koneksi, "select * from lembaga_formal");
              $no = 0;
              while ($formal = mysqli_fetch_array($query)) {
                $jumlah = rowcount($koneksi, 'santri', ['lembaga_formall' => $formal['nama_lembagaformal']]);
                $no++;
              ?> "<?= $jumlah ?>", <?php } ?>
            ],
          },

        ]
      };

      var ctxb = $("#barChartDemo4").get(0).getContext("2d");
      var barChart = new Chart(ctxb).Bar(data9);
    </script>
    <!-- dari stisla-->
    <script type="text/javascript" src="../assets/modules/summernote/summernote-bs4.js"></script>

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

    </script>
    <!-- Script Print Copy Excell-->
    <link rel="stylesheet" type="text/css" href="../js/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../js/buttons.dataTables.min.css">



    <script type="text/javascript" language="javascript" src="../js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="../js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" language="javascript" src="../js/jszip.min.js"></script>
    <script type="text/javascript" language="javascript" src="../js/pdfmake.min.js"></script>
    <script type="text/javascript" language="javascript" src="../js/vfs_fonts.js"></script>
    <script type="text/javascript" language="javascript" src="../js/buttons.html5.min.js"></script>
    <script type="text/javascript" language="javascript" src="../js/buttons.print.min.js"></script>
    <script type="text/javascript" class="init">
      $(document).ready(function() {
        $('#example').DataTable({
          dom: 'Bfrtip',
          buttons: [
            'copy', 'excel', 'print'
          ]
        });
      });
    </script>
    <!-- Script Print Copy Excell-->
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
    <?php include "template/footer.php"; ?>
  </footer>

  </html>
<?php
} else {
  include "../login.php";
}
?>