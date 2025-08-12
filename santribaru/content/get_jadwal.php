<?php
session_start();
require("../../config/database.php");

// Ambil santri_id dari session, default 0 jika belum login
$santri_id = $_SESSION['santri_id'] ?? 0;

header('Content-Type: application/json');

// Query ambil jadwal harian gabungan dengan sesi dan kiai
$sql = "
    SELECT j.id, j.tanggal, s.nama_sesi, k.nama_kiai,
           j.limit_sowan,
           (SELECT COUNT(*) FROM santri_sowan ps WHERE ps.jadwal_id = j.id) AS jumlah_daftar,
           (SELECT COUNT(*) FROM santri_sowan ps WHERE ps.jadwal_id = j.id AND ps.santri_id = '$santri_id') AS sudah_daftar
    FROM jadwal_harian j
    JOIN sesi s ON j.sesi_id = s.id
    JOIN kiai k ON j.kiai_id = k.id
    ORDER BY j.tanggal, s.nama_sesi
";

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    echo json_encode(['error' => mysqli_error($koneksi)]);
    exit;
}

$events = [];

while ($row = mysqli_fetch_assoc($query)) {
    $full = $row['jumlah_daftar'] >= $row['limit_sowan'];
    $sudahDaftar = $row['sudah_daftar'] > 0;

    // Siapkan warna event berdasarkan status
    $color = '#28a745'; // hijau untuk tersedia
    if ($full) $color = '#dc3545'; // merah untuk penuh
    if ($sudahDaftar) $color = '#007bff'; // biru jika sudah daftar

    $events[] = [
        'title' => "{$row['nama_sesi']}\n{$row['nama_kiai']}",
        'start' => $row['tanggal'], // format YYYY-MM-DD (dayGridMonth)
        'nama_kiai' => $row['nama_kiai'],
        'allDay' => true,
        'color' => $color,
        'extendedProps' => [
            'jadwal_id' => $row['id'],
            'full' => $full,
            'registered' => $sudahDaftar,
        ]
    ];
}

echo json_encode($events);
