<?php
session_start();
require("../../config/database.php");

header('Content-Type: application/json');

$response = [
    'success' => false,  // Changed from 'status' to consistent 'success' (boolean)
    'message' => 'Terjadi kesalahan'
];

try {
    // Validasi session dan input
    $santri_id = $_SESSION['santri_id'] ?? null;
    $jadwal_id = $_POST['jadwal_id'] ?? null;

    if (!$santri_id || !$jadwal_id) {
        throw new Exception('Session tidak valid atau data tidak lengkap!');
    }

    // Validasi tipe data
    $santri_id = (int)$santri_id;
    $jadwal_id = (int)$jadwal_id;

    if ($santri_id <= 0 || $jadwal_id <= 0) {
        throw new Exception('Data tidak valid!');
    }

    // Mulai transaksi untuk atomic operation
    mysqli_begin_transaction($koneksi);

    // Cek keberadaan data dengan FOR UPDATE untuk consistency
    $cekData = mysqli_query($koneksi, 
        "SELECT id FROM santri_sowan 
         WHERE santri_id = $santri_id AND jadwal_id = $jadwal_id
         FOR UPDATE");

    if (mysqli_num_rows($cekData) == 0) {
        throw new Exception('Data pendaftaran tidak ditemukan!');
    }

    // Proses penghapusan
    $hapus = mysqli_query($koneksi, 
        "DELETE FROM santri_sowan 
         WHERE santri_id = $santri_id AND jadwal_id = $jadwal_id");

    if (!$hapus) {
        throw new Exception('Gagal membatalkan pendaftaran: ' . mysqli_error($koneksi));
    }

    // Update kuota jadwal jika perlu (opsional)
    // mysqli_query($koneksi, "UPDATE jadwal_harian SET ...");

    mysqli_commit($koneksi);
    
    $response = [
        'success' => true,
        'message' => 'Pendaftaran berhasil dibatalkan!'
    ];

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    $response['message'] = $e->getMessage();
}

echo json_encode($response);