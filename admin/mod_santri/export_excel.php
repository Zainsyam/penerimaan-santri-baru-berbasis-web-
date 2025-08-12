<?php
require("../../config/database.php");
// Skrip berikut ini adalah skrip yang bertugas untuk meng-export data tadi ke excell
$namaFile = "DATA_PENDAFTAR_DITERIMA_";
header("Content-type: application/vnd-ms-excel");
header('Content-Disposition: attachment;filename="' . $namaFile . date('d_m_Y') . '.xls"');
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
?>
<style>
    .str {
        mso-number-format: \@;
    }
</style>

<left>
    <h3>DATA PENDAFTAR SANTRI BARU LUBANGSA ONLINE </h3>
</left>
<table border="1">
    <thead>
        <tr>
            <th class="text-left">
                Nomor
            </th>
            <th>No Daftar</th>
            <th>NIS </th>
            <th>NISN</th>
            <th>NIK</th>
            <th>Nama Lengkap</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jumlah Saudara</th>
            <th>Anak Ke</th>
            <th>Blok</th>
            <th>No</th>
            <th>Nama Jalan/Dusun</th>
            <th>Desa/Kelurahan</th>
            <th>Kecamatan</th>
            <th>Kab/Kota</th>
            <th>Provinsi</th>
            <th>Lembaga Formal</th>
            <th>Organisasi Daerah</th>
            <th>No KK</th>
            <th>Nama Lengkap Ayah</th>
            <th>NIK Ayah</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Pendidikan Ayah</th>
            <th>Pekerjaan Ayah</th>
            <th>No HP</th>
            <th>Nama Lengkap Ibu</th>
            <th>NIK Ibu</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Pedidikan Ibu</th>
            <th>Pekerjaan Ibu</th>
            <th>Nama Lengkap Wali</th>
            <th>NIK Wali</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Hubungan Wali</th>
            <th>No HP Wali</th>
            <th>Ukuran Seragam</th>

        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "select id_santri,
            no_daftar, nama_santri, nis, nisn, nik, tempat_lahir, tgl_lahir, anak_ke, saudara, lembaga_formall, ordaa, alamat_santri, desa, kec, kab, prov, no_kk, 
            nama_ayah, nik_ayah, tempat_lahirayah, tanggal_lahirayah, pendidikan_ayah, pekerjaan_ayah, no_hp, 
            nama_ibu, nik_ibu, tempat_lahiribu, tanggal_lahiribu, pendidikan_ibu, pekerjaan_ibu,  
            nama_wali, nik_wali, hubungan_wali, tempat_lahirwali, tanggal_lahirwali, no_hp_wali, blok_santri, no_blok, seragam_hadiran, seragam_olahraga, ket_seragam 
            from santri 
            WHERE santri.status in (1) 
            AND ket_mukim = 'Mukim'");
            
        $no = 0;
        while ($santri = mysqli_fetch_array($query)) {
            $no++;
        ?>
            <tr>
                <td><?= $no; ?></td>
                <td><?= $santri['no_daftar'] ?></td>
                <td class="str"><?= $santri['nis'] ?></td>
                <td class="str"><?= $santri['nisn'] ?></td>
                <td class="str"><?= $santri['nik'] ?></td>
                <td><?= strtoupper($santri['nama_santri']) ?></td>
                <td><?= $santri['tempat_lahir'] ?></td>
                <td class="str"><?= $santri['tgl_lahir'] ?></td>
                <td><?= $santri['anak_ke'] ?></td>
                <td><?= $santri['saudara'] ?></td>
                <td><?= $santri['blok_santri'] ?></td>
                <td><?= $santri['no_blok'] ?></td>
                <td><?= $santri['alamat_santri'] ?></td>
                <td><?= $santri['desa'] ?></td>
                <td><?= $santri['kec'] ?></td>
                <td><?= $santri['kab'] ?></td>
                <td><?= $santri['prov'] ?></td>
                <td><?= $santri['lembaga_formall'] ?></td>
                <td><?= $santri['ordaa'] ?></td>
                <td class="str"><?= $santri['no_kk'] ?></td>
                <td><?= $santri['nama_ayah'] ?></td>
                <td class="str"><?= $santri['nik_ayah'] ?></td>
                <td><?= $santri['tempat_lahirayah'] ?></td>
                <td class="str"><?= $santri['tanggal_lahirayah'] ?></td>
                <td><?= $santri['pendidikan_ayah'] ?></td>
                <td><?= $santri['pekerjaan_ayah'] ?></td>
                <td class="str"><?= $santri['no_hp'] ?></td>
                <td><?= $santri['nama_ibu'] ?></td>
                <td class="str"><?= $santri['nik_ibu'] ?></td>
                <td><?= $santri['tempat_lahiribu'] ?></td>
                <td class="str"><?= $santri['tanggal_lahiribu'] ?></td>
                <td><?= $santri['pendidikan_ibu'] ?></td>
                <td><?= $santri['pekerjaan_ibu'] ?></td>
                <td><?= $santri['nama_wali'] ?></td>
                <td class="str"><?= $santri['nik_wali'] ?></td>
                <td><?= $santri['tempat_lahirwali'] ?></td>
                <td class="str"><?= $santri['tanggal_lahirwali'] ?></td>
                <td><?= $santri['hubungan_wali'] ?></td>
                <td class="str"><?= $santri['no_hp_wali'] ?></td>
                <td><?= $santri['seragam_hadiran'] ?> / <?= $santri['seragam_olahraga'] ?> / <?= $santri['ket_seragam'] ?></td>
            </tr>

        <?php }
        ?>


    </tbody>
</table>