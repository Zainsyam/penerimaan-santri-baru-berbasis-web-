<?php
require("../../config/database.php");
// Skrip berikut ini adalah skrip yang bertugas untuk meng-export data tadi ke excell
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=datasemua_pembayaran.xls");
?>

<table style="font-size: 12px" class="table table-striped table-sm" id="table-1">
    <thead>
        <tr>
            <th class="text-center">
                #
            </th>
            <th>No Transaksi</th>
            <th>No Daftar</th>
            <th>Nama Santri</th>
            <th>Keterangan</th>
            <th>Tahap Pembayaran</th>
            <th>Jumlah Bayar</th>
            <th>Tgl Bayar</th>
            <th>Status</th>

        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "select * from bayar a join santri b ON a.id_santri=b.id_santri order by a.id_santri");
        $no = 0;
        while ($daftar = mysqli_fetch_array($query)) {
            $no++;
        ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $daftar['id_bayar'] ?></td>
                <td><?= $daftar['no_daftar'] ?></td>
                <td><?= $daftar['nama_santri'] ?></td>
                <td><?= $daftar['ket_bayar'] ?></td>
                <td><?= $daftar['tahap'] ?></td>
                <td><?= "Rp. " . number_format($daftar['jumlah'], 0, ",", ".") ?></td>
                <td><?= $daftar['tgl_bayar'] ?></td>
                <td>
                    <?php if ($daftar['verifikasi'] == 1) { ?>
                        <span class="badge badge-success">sudah dicek</span>

                    <?php } else { ?>
                        <span class="badge badge-warning">belum dicek</span>
                    <?php } ?>
                </td>

            </tr>

        <?php }
        ?>


    </tbody>
</table>