<!DOCTYPE html>
<html lang="en">


<meta charset="UTF-8">
<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
<title>ASISTEN PENGASUH PSB | <?= $setting['nama_pondok'] ?></title>
<link href="<?= $url ?>/<?= $setting['logo'] ?>" rel="icon">
<link href="<?= $url ?>/<?= $setting['logo'] ?>" rel="shortcut icon">

<!-- Open Graph Meta-->
<meta property="og:type" content="website">
<meta http-equiv="Conten-Type" content="text/html; charset=UTF-8" />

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


<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    #calendar {
        min-height: 600px;
        /* Atur tinggi minimum */
    }

    .fc-event {
        cursor: pointer;
        padding: 2px 3px;
        font-size: 0.80em;


    }

    .fc-daygrid-event-dot {
        display: none !important;
    }
</style>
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
        opacity: 0.8;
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
        background: #1b00ff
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