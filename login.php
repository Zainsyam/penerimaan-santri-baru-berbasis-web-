<?php
require "config/database.php";
$setting = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM setting"));
?>
<!DOCTYPE html>

<html lang="en" translate="no">

<head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="google" content="notranslate" />
    <meta name="description" content="Aplikasi Database | <?= $setting['nama_pondok'] ?>">
    <meta name="author" content="Nasrul Creative">
    <meta name="theme-color" content="#317EFB" />
    <meta name="keyword" content="Aplikasi database,database madrasah,database pondok">
    <title> ADMIN PSB Online | <?= $setting['nama_pondok'] ?> </title>

    <link rel="icon" type="image/png" sizes="192x192" href="<?= $setting['logo'] ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $setting['logo'] ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= $setting['logo'] ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $setting['logo'] ?>">


    <meta name="msapplication-navbutton-color" content="#4285f4">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="msapplication-TileColor" content="#ffffff">

    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="assets/modules/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" href="assets/modules/izitoast/css/iziToast.min.css">

    <link rel="stylesheet" href="css/login.bundle.1.0.3.min.css">
    <script src="css/login.bundle.1.0.3.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <style>
        @media screen and (max-width: 360px) {

            #rc-imageselect,
            .g-recaptcha {
                transform: scale(0.66);
                -webkit-transform: scale(0.66);
                transform-origin: 0 0;
                -webkit-transform-origin: 0 0;
            }
        }

        @media screen and (min-width: 361px, max-width: 720px) {

            #rc-imageselect,
            .g-recaptcha {
                transform: scale(0.88);
                -webkit-transform: scale(0.88);
                transform-origin: 0 0;
                -webkit-transform-origin: 0 0;
            }
        }
    </style>
    <style>
        .pre-loader {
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

        .pre-loader .loader-logo {
            padding-bottom: 15px;
        }

        .pre-loader .loader-progress {
            height: 8px;
            border-radius: 15px;
            max-width: 200px;
            margin: 0 auto;
            display: block;
            background: #ecf0f4;
            overflow: hidden
        }

        .pre-loader .bar {
            width: 0%;
            height: 8px;
            display: block;
            background: #029658ff
        }

        .pre-loader .percent {
            text-align: center;
            font-size: 24px;
        }

        .pre-loader .loading-text {
            text-align: center;
            font-size: 18px;
            font-weight: 500;
            padding-top: 15px
        }
    </style>
</head>

<body style="background-color: #666666;">
    <noscript>
        <form action="" style="background-color:#fff;position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999">
            <div style="font-size:18px;font-family:Helvetica,sans-serif;line-height:24px;margin:10%;width:80%">
                <p>Oh no! It looks like JavaScript is not enabled in your browser.</p>
                <p style="margin:20px 0"><button type="submit" style="background-color:#4630eb;border-radius:100px;border:none;box-shadow:none;color:#fff;cursor:pointer;font-weight:700;line-height:20px;padding:6px 16px">Reload</button></p>
            </div>
        </form>
    </noscript>

    <div class="pre-loader">
        <div class="pre-loader-box">
            <div class="loader-logo"><img src="assets/back/loading.gif" width="160px" alt=""></div>
            <div class="loader-progress" id="progress_div">
                <div class="bar" id="bar1" style="width: 100%;"></div>
            </div>
            <div class="percent" id="percent1">100%</div>
            <div class="loading-text">
                Mohon Menunggu...
            </div>
        </div>
    </div>
    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100" style="height:100vh">
                <div style="overflow-y: auto; height: 100vh;">

                    <form id="form-login" class="login100-form validate-form">

                        <div class="card">
                            <div class="card-body">
                                <div class="c-mb-none mb-3 text-center">
                                    <img width="110px" height="110px" src="<?= $setting['logo'] ?>" alt="Logo">

                                    </img>
                                </div>
                                <center>
                                    <h5>HALAMAN LOGIN</h5>
                                </center>
                                <center>
                                    <h4 style="font-weight:bold;"> <?= $setting['nama_pondok'] ?></h4>
                                </center>

                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div>
                                    <input class="form-control" type="username" name="username" placeholder="Username" required>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-key"></i></span>
                                    </div>
                                    
                                    <input class="form-control" type="password" name="password" placeholder="Password" required autocomplete="off" id="passwordField">
                    <span style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" onclick="
                    const field = document.getElementById('passwordField');
                    const icon = this.querySelector('i');
                    if(field.type === 'password') {
                    field.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                    field.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                    ">
                    <i class="fa fa-eye"></i>
                    </span>
                                </div>



                                <div class="row">
                                    <div class="col-md-4 col-lg-4">
                                        <a class="btn btn-success btn-block" href=""><i class="fa fa-sign-out fa-lg fa-fw"></i>Keluar</a>
                                    </div>
                                    <div class="col-md-8 col-lg-8">
                                        <button type="submit" name="login" class="btn btn-success btn-block"><i class="fa fa-sign-in fa-lg fa-fw"></i>Masuk</button>
                                    </div>


                                </div>

                                <div class="row mt-3">




                                </div>
                            </div>
                    </form>
                    <!-- Essential javascripts for application to work-->
                    <script src="js/jquery-3.3.1.min.js"></script>
                    <script src="js/popper.min.js"></script>
                    <script src="js/bootstrap.min.js"></script>
                    <script src="js/main.js"></script>
                    <!-- The javascript plugin to display page loading on top-->
                    <script src="js/plugins/pace.min.js"></script>
                    <!-- Page specific javascripts-->
                    <script type="text/javascript" src="js/plugins/bootstrap-notify.min.js"></script>
                    <script type="text/javascript" src="js/plugins/sweetalert.min.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <style>
  .swal2-icon.swal2-warning {
    width: 60px !important;
    height: 60px !important;
    font-size: 60px !important;
  }
  .swal2-icon.swal2-warning .swal2-icon-content {
    font-size: 60px !important;
  }
</style>

                    <script>
                        $('#form-login').submit(function(e) {
  e.preventDefault();
  $.ajax({
    type: 'POST',
    url: 'login_cek.php',
    data: $(this).serialize(),
    dataType: 'json',
    success: function(res) {
      if (res.status === "ok") {
        Swal.fire({
          title: 'Login Berhasil',
          text: 'Anda Akan Segera Di Alihkan',
          icon: 'success',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          willClose: () => {
            window.location.href = res.redirect;
          }
        });
      } else if (res.status === "salah") {
        Swal.fire({
          title: 'Maaf',
          text: 'Password Salah',
          icon: 'warning'
        });
      } else if (res.status === "oo") {
        Swal.fire({
          title: 'Maaf',
          text: 'Username Tidak Ditemukan',
          icon: 'warning'
        });
      } else if (res.status === "noakses") {
        Swal.fire({
          title: 'Maaf',
          text: 'Anda Tidak Memiliki Akses',
          icon: 'warning'
        });
      } else {
        Swal.fire({
          title: 'Error',
          text: 'Terjadi kesalahan, silakan coba lagi',
          icon: 'error'
        });
      }
    },
    error: function() {
      Swal.fire({
        title: 'Error',
        text: 'Tidak bisa menghubungi server',
        icon: 'error'
      });
    }
  });
});



                </script>

                </div>
                <div class="login100-more" style="background-image: url('<?= $setting['bg_log'] ?>?1.0.3');height: 100vh;position: absolute;top: 0px;left: 0px;">
                </div>
            </div>
        </div>
    </div>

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

            function timer() {
                if (elapsedTime > 100) {
                    var RDMData = decodeURIComponent(getCookie("rdmData"));
                    if (RDMData !== "") {
                        var login = JSON.parse(RDMData);
                        if (login.status !== "") {
                            clearInterval(interval);
                            window.location.href = "./" + login.status;
                        }
                    }
                    if (elapsedTime >= 107) {
                        clearInterval(interval);
                        $(".pre-loader").hide();
                    }
                } else {
                    progressbar(elapsedTime);
                }
                elapsedTime++;
            }
            //setTimeout(function(){ $(".pre-loader").hide(); }, 2000);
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
    </script>

</body>

</html>