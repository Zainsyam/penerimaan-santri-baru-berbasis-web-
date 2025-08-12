<?php
session_start();
require("../../config/database.php");

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => ''
];

try {
    // Cek session santri_id
    if (!isset($_SESSION['id_santri'])) {
        throw new Exception("Anda belum login. Silakan login terlebih dahulu.");
    }

    $santri_id = (int) ($_SESSION['id_santri'] ?? 0);
    $jadwal_id = isset($_POST['jadwal_id']) ? (int) $_POST['jadwal_id'] : 0;

    // Validasi input
    if ($santri_id <= 0) {
        throw new Exception("Anda belum login. Silakan login terlebih dahulu.");
    }
    if ($jadwal_id <= 0) {
        throw new Exception("Data jadwal tidak valid!");
    }

    // Cek apakah jadwal ada
    $cekJadwal = mysqli_query($koneksi, "SELECT limit_sowan, kiai_id FROM jadwal_harian WHERE id = $jadwal_id");
    if (!$cekJadwal || mysqli_num_rows($cekJadwal) == 0) {
        throw new Exception("Jadwal tidak ditemukan!");
    }

    $dataJadwal = mysqli_fetch_assoc($cekJadwal);
    $limit = (int) $dataJadwal['limit_sowan'];
    $kiai_id = (int) $dataJadwal['kiai_id'];

    // Cek kuota tersedia
    $cekKuota = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM santri_sowan WHERE jadwal_id = $jadwal_id");
    $total = (int) mysqli_fetch_assoc($cekKuota)['total'];
    if ($total >= $limit) {
        throw new Exception("⚠️ Limit Sowan yang kamu pilih sudah penuh!");
    }

    // Cek apakah santri sudah daftar di jadwal ini
    $cekSantri = mysqli_query($koneksi, "SELECT id FROM santri_sowan WHERE santri_id = $santri_id AND jadwal_id = $jadwal_id");
    if (mysqli_num_rows($cekSantri) > 0) {
        throw new Exception("⚠️ Anda sudah terdaftar di jadwal ini!");
    }

    // Cek apakah sudah daftar dengan kiai ini di jadwal lain
    $cekKiai = mysqli_query($koneksi, "
        SELECT kiai.nama_kiai 
        FROM santri_sowan 
        JOIN jadwal_harian ON santri_sowan.jadwal_id = jadwal_harian.id
        JOIN kiai ON jadwal_harian.kiai_id = kiai.id
        WHERE santri_sowan.santri_id = $santri_id 
        AND jadwal_harian.kiai_id = $kiai_id
    ");

    if (mysqli_num_rows($cekKiai) > 0) {
        $dataKiai = mysqli_fetch_assoc($cekKiai);
        throw new Exception("⚠️ Anda sudah terdaftar dengan Kiai {$dataKiai['nama_kiai']} di jadwal lain!");
    }

    // Proses pendaftaran

    $simpan = mysqli_query($koneksi, "INSERT INTO santri_sowan (santri_id, jadwal_id) VALUES ($santri_id, $jadwal_id)");

    if ($simpan) {
        $response['success'] = true;
        $response['message'] = "✅ Pendaftaran berhasil!";
    } else {
        $response['message'] = "❌ Gagal: " . mysqli_error($koneksi);
    }

    // Hanya ini yang di-output
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit; // Penting!

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => "⚠️ Error: " . $e->getMessage()
    ]);
    exit;
}
