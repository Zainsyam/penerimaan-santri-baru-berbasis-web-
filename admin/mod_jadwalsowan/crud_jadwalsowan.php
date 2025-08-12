<?php
require("../../config/database.php");
require("../../config/function.php");
require("../../config/functions.crud.php");
// Tambahkan di bagian atas file (setelah koneksi database)
session_start();
if (!isset($_SESSION['id_user'])) {
    die('Anda tidak diijinkan mengakses langsung');
}
if ($pg == 'ubah') {
    $data = [
        'tanggal'     => $_POST['tanggal'],
        'sesi_id'   => $_POST['sesi_id'],
        'kiai_id'   => $_POST['kiai_id'],
        'limit_sowan'   => $_POST['limit_sowan'],
        'dibuat_oleh'   => $_SESSION['id_user']
    ];
    $id = $_POST['id'];
    update($koneksi, 'jadwal_harian', $data, ['id' => $id]);
}
if ($pg == 'tambah') {
    $data = [
        'tanggal'     => $_POST['tanggal'],
        'sesi_id'   => $_POST['sesi_id'],
        'kiai_id'   => $_POST['kiai_id'],
        'limit_sowan'   => $_POST['limit_sowan'],
        'dibuat_oleh'   => $_SESSION['id_user']

    ];
    $exec = insert($koneksi, 'jadwal_harian', $data);
    echo $exec;
}
if ($pg == 'hapus') {
    header('Content-Type: application/json');
    $response = ['status' => 'error', 'message' => ''];

    try {
        // Validasi ID
        $id_jadwal_lama = (int)$_POST['id'];
        if ($id_jadwal_lama <= 0) {
            throw new Exception("ID jadwal tidak valid");
        }

        // 1. Dapatkan info jadwal yang akan dihapus
        $jadwal_lama = mysqli_fetch_assoc(mysqli_query(
            $koneksi,
            "SELECT kiai_id, limit_sowan FROM jadwal_harian WHERE id = $id_jadwal_lama"
        ));

        if (!$jadwal_lama) {
            throw new Exception("Jadwal tidak ditemukan");
        }

        // 2. Hitung jumlah santri yang perlu dipindahkan
        $total_santri = mysqli_fetch_assoc(mysqli_query(
            $koneksi,
            "SELECT COUNT(*) as total FROM santri_sowan WHERE jadwal_id = $id_jadwal_lama"
        ))['total'];

        // 3. Cari jadwal alternatif yang tersedia
        $jadwal_tersedia = mysqli_query($koneksi, "
            SELECT 
                jh.id,
                jh.limit_sowan,
                (jh.limit_sowan - COUNT(ss.id)) as sisa_kuota
            FROM jadwal_harian jh
            LEFT JOIN santri_sowan ss ON jh.id = ss.jadwal_id
            WHERE 
                jh.kiai_id = {$jadwal_lama['kiai_id']} AND
                jh.id != $id_jadwal_lama
            GROUP BY jh.id
            HAVING sisa_kuota > 0
            ORDER BY jh.tanggal ASC
        ");

        // 4. Proses pemindahan bertahap
        mysqli_begin_transaction($koneksi);

        $santri_terpindahkan = 0;
        $santri_remaining = $total_santri;
        $jadwal_pengganti = [];

        while ($row = mysqli_fetch_assoc($jadwal_tersedia)) {
            if ($santri_remaining <= 0) break;

            $kuota_tersedia = $row['sisa_kuota'];
            $jumlah_pindah = min($kuota_tersedia, $santri_remaining);

            // Pindahkan santri sebanyak kuota tersedia
            mysqli_query($koneksi, "
                UPDATE santri_sowan 
                SET jadwal_id = {$row['id']}
                WHERE jadwal_id = $id_jadwal_lama
                LIMIT $jumlah_pindah
            ");

            $santri_terpindahkan += $jumlah_pindah;
            $santri_remaining -= $jumlah_pindah;

            $jadwal_pengganti[] = [
                'id_jadwal' => $row['id'],
                'jumlah_santri' => $jumlah_pindah
            ];
        }

        // 5. Jika masih ada sisa santri yang belum terpindah
        if ($santri_remaining > 0) {
            throw new Exception("Tidak cukup kuota tersedia. {$santri_remaining} santri tidak bisa dipindahkan");
        }

        // 6. Hapus jadwal lama
        mysqli_query($koneksi, "DELETE FROM jadwal_harian WHERE id = $id_jadwal_lama");

        mysqli_commit($koneksi);

        // Format pesan sukses
        $message = "Berhasil menghapus jadwal. {$santri_terpindahkan} santri dipindahkan: ";
        foreach ($jadwal_pengganti as $jadwal) {
            $message .= "{$jadwal['jumlah_santri']} santri ke jadwal #{$jadwal['id_jadwal']}, ";
        }

        $response = [
            'status' => 'success',
            'message' => rtrim($message, ', ')
        ];
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
    exit;
}
