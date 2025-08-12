<?php
ob_start();
require "../../config/database.php";
require "../../config/function.php";
require "../../config/functions.crud.php";
$id_bayar = dekripsi($_GET['id']);
$bayar = fetch($koneksi, 'bayar', ['id_bayar' => $id_bayar]);
$b_total = $bayar['jumlah'];
$santri = fetch($koneksi, 'santri', ['id_santri' => $bayar['id_santri']]);
$user = fetch($koneksi, 'user', ['id_user' => $bayar['id_user']]);
$tgl_bayar = $bayar['tgl_bayar'];
?>

<html>

<head>
    <title>Kwitansi Pembayaran</title>
    <link rel="shortcut icon" href="../../<?= $setting['logo'] ?>">
    <style>
        #tabel {
            font-size: 15px;
            border-collapse: collapse;
        }

        #tabel td {
            padding-left: 5px;
            border: 1px solid black;
        }

        .page_header1 {
            width: 100%;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
        }

        .header1 {
            font-size: 16px;
            font-weight: bold;
        }

        .header2 {
            font-size: 14px;
            font-weight: bold;
        }

        .header3 {
            font-size: 12px;
            font-style: italic;
        }

        .page_header1 td {
            padding: 0px;
        }



        .page_header1 hr {
            margin: 0;
            border: none;
            border-top: 1px solid linear-gradient(135deg, #a8e6cf, #d0f0fd);

        }

        .page_header1 center {
            margin: 10px 0;
        }

        .page_header1 span {
            display: block;
        }

        .page_header1 b {
            font-weight: bold;
        }

        .page_header1 i {
            font-style: italic;
        }

        .page_header1 table {
            width: 100%;
            border-collapse: collapse;
        }

        .page_header1 td {
            vertical-align: top;
        }


        .page_header1 td:last-child {
            text-align: right;
        }

        .page_header1 td:first-child {
            text-align: left;
        }

        .page_header1 td:nth-child(2) {
            text-align: center;
        }

        .page_header1 td:nth-child(3) {
            text-align: right;
        }

        .page_header1 hr {
            margin: 10px 0;
            border: none;
            border-top: 1px solid #000;
        }

        .page_header1 b {
            font-size: 12pt;
        }

        .page_header1 span {
            font-size: 10pt;
        }

        .page_header1 small {
            font-size: 8pt;
        }

        .page_header1 .header1 {
            font-size: 14pt;
            font-weight: bold;
        }

        .page_header1 .header2 {
            font-size: 12pt;
            font-weight: bold;
        }

        .page_header1 .header3 {
            font-size: 10pt;
            font-style: italic;
        }

        .page_header1 .header4 {
            font-size: 8pt;
            font-style: italic;
        }

        .page_header1 .header5 {
            font-size: 6pt;
            font-style: italic;
        }

        .page_header1 .header6 {
            font-size: 4pt;
            font-style: italic;
        }
    </style>
    <style>
        body {
            position: relative;
            font-family: Tahoma;
            font-size: 12pt;
        }

        /* Watermark transparan */
        #watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 250px;
            height: 250px;
            background: url('../../<?= $setting['logo'] ?>') no-repeat center center;
            background-size: contain;
            opacity: 0.1;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
    </style>


</head>

<body style="position:relative; font-family:tahoma; font-size:12pt;">
    <div id="watermark"></div>
    <center>
        <?php if ($setting['_kop'] == "1") { ?>
            <table width="100%" class="page_header1">
                <tbody>
                    <tr>
                        <td style="text-align:center; padding-right:80px; vertical-align:top">
                            <img src="../../<?= $setting['kop_surat'] ?>" style="width:696px; height:auto;">

                        </td>
                    </tr>
                </tbody>
            </table>

        <?php } else { ?>
            <table width="100%" class="page_header1">
                <tbody>
                    <tr>

                        <td style="width:15%; text-align:center;">
                            <img src="../../<?= $setting['logo'] ?>" style="height:75px;">
                        </td>
                        <td style="width:70%; text-align:center;">
                            <span class="header1">PSB ONLINE <?= $setting['tahun_pelajaran'] ?></span><br>
                            <span class="header2"><?= $setting['nama_pondok'] ?></span><br>
                            <span class="header3"><i>NSM <?= $setting['nsm'] ?> / NPSN <?= $setting['npsn'] ?><br>
                                    <?= $setting['alamat'] ?> Kec. <?= $setting['kec'] ?>, Kab. <?= $setting['kab'] ?> - <?= $setting['provinsi'] ?> </i></span>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php } ?>
        <table style='width:850px; font-size:8pt; font-family:calibri; border-collapse: collapse;' border='0'>
            <td width='60%' align='left' style='padding-right:80px; vertical-align:top'>
                <span style='font-size:12pt'><b><?= $setting['nama_pondok'] ?></b></span><br>
                Alamat <?= $setting['alamat'] ?> <br>
                Telp : <?= $setting['no_telp'] ?>
            </td>
            <td style='padding-right:160px; vertical-align:top' width='40%' align='right'>
                <b><span style='font-size:12pt'>BUKTI PEMBAYARAN</span></b><br>
                No Trans. : <?= $id_bayar ?><br>
                Tanggal : <?php echo tgl_indo("$tgl_bayar"); ?></br>
                <br></br>
            </td>
        </table>
        <br>


        <table cellspacing='0' style='width:700px; font-size:12pt; font-family:calibri;  border-collapse: collapse;' border='0'>
            <td width='80%' align='left' style='padding-right:80px; vertical-align:top'>
                Nama Santri : <?= $santri['nama_santri'] ?><br>
                No Daftar : <?= $santri['no_daftar'] ?><br>
                NIS : <?= $santri['nis'] ?><br>
                No Hp : <?= $santri['no_hp'] ?>
            </td>
            <td style='vertical-align:top' width='20%' align='left'>

            </td>
        </table>
        <br>
        <table cellspacing='5' style='width:700px; font-size:10pt; font-family:calibri;  border-collapse: collapse;' border='1'>
            <tr align="center">
                <td colspan='5'>
                    <div><b>SPP Pesantren</b></div>
                </td>
            </tr>
            <thead>
                <tr>
                    <th>
                        #
                    </th>
                    <th colspan='3'>Biaya Pesantren</th>
                    <th>Nominal</th>


                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "select * from biaya where kategori='Biaya Pesantren'");
                $no = 0;
                while ($biaya = mysqli_fetch_array($query)) {
                    $no++;
                ?>
                    <tr align='center'>
                        <td><?= $no; ?></td>
                        <td colspan='3'><?= $biaya['nama_biaya'] ?></td>
                        <td><?= "Rp "  . number_format($biaya['jumlah'], 0, ", ", ".") ?></td>
                    </tr>
                <?php }
                ?>
            </tbody>
            <thead>
                <tr>
                    <th class="text-center">
                        #
                    </th>
                    <th colspan='3'>Hak Milik Santri</th>
                    <th>Nominal</th>


                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($koneksi, "select * from biaya where kategori='Hak Milik'");
                $no = 0;
                while ($biaya = mysqli_fetch_array($query)) {
                    $no++;
                ?>
                    <tr align='center'>
                        <td><?= $no; ?></td>
                        <td colspan='3'><?= $biaya['nama_biaya'] ?></td>
                        <td><?= "Rp "  . number_format($biaya['jumlah'], 0, ", ", ".") ?></td>
                    </tr>
                <?php }
                ?>
            </tbody>
            <tr>
                <td colspan='4'>
                    <div style='text-align:right'><b>Total Yang Sudah Dibayar : </b></div>
                </td>
                <td style='text-align:center; padding:9px'>
                    <?php $query = mysqli_query($koneksi, "
                                SELECT SUM(jumlah) AS total FROM biaya 
                                ");
                    $total = mysqli_fetch_array($query);
                    $s_total = $total['total'];


                    ?><b>
                        <?= "Rp " . number_format($total['total'], 0, ",", ".") ?> </b></td>
            </tr>

            <tr>
                <td colspan='5'>
                    <div style='text-align:right'>Terbilang : <b><?php echo terbilang("$s_total"); ?> rupiah </b></div>
                </td>
            </tr>
        </table>
        <br>
        <table cellspacing='5' style='width:700px; font-size:10pt; font-family:calibri;  border-collapse: collapse;' border='1'>

            <tr align='center'>
                <td width='20%'>No Transaksi</td>
                <td width='80%'>Jenis Pembayaran</td>
                <td width='80%'>Tahap Pembayaran</td>
                <td width='50%'>Jumlah</td>
            <tr>
                <td style='text-align:center; padding:9px'><?= $id_bayar ?></td>
                <td style='text-align:center; padding:9px'><?= $bayar['ket_bayar'] ?></td>
                <td style='text-align:center; padding:9px'><?= $bayar['tahap'] ?></td>
                <td style='text-align:center; padding:9px'><?= "Rp " . number_format($bayar['jumlah'], 0, ",", ".") ?></td>

            <tr>
                <td colspan='3'>
                    <div style='text-align:right'><b>Total Yang Sudah Dibayar : </b></div>
                </td>
                <td style='text-align:center; padding:9px'><b><?= "Rp " . number_format($bayar['jumlah'], 0, ",", ".") ?> </b></td>
            </tr>

            <tr>
                <td colspan='4'>
                    <div style='text-align:right'>Terbilang : <b><?php echo terbilang("$b_total"); ?> rupiah </b></div>
                </td>
            </tr>
        </table>
        <br>
        <table cellspacing='5' style='width:700px; font-size:10pt; font-family:calibri;  border-collapse: collapse;' border='1'>
            <tr>

                <td align='center'>Pendaftar,<br><br><br><u><?= $santri['nama_santri'] ?></u><br><br></td>
                <td align='center' style='border:1px solid black; padding:5px; text-align:center; width:20%'>Ket. <br><br><br><br><br></td>
                <td align='center'>Diterima Oleh,<br><br><br><u><?= $user['nama_user'] ?></u><br><br></td>
            </tr>
        </table>
    </center>
</body>

</html>
<?php

$html = ob_get_clean();
require_once '../../vendor/autoload.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("dompdf_out.pdf", array("Attachment" => false));

exit(0);
?>