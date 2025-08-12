<?php
include "../../config/database.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM santri WHERE id_santri='$id'");
$data = mysqli_fetch_assoc($query);

$kk = $data['file_kk'];
$ijazah = $data['file_ijazah'];

function tampilkanBerkas($file, $judul, $orientasi = 'portrait')
{
    $filePath = '../../' . $file;
    if (!file_exists($filePath) || filesize($filePath) < 1024) return; // Abaikan file kosong / tidak ada

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    echo "<div class='halaman $orientasi'>";
    echo "<div class='judul-santri'>$judul</div>";

    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        echo "<div class='gambar-wrapper'><img src='../../$file' alt='$judul'></div>";
    } elseif ($ext === 'pdf') {
        echo "<embed src='../../$file' type='application/pdf' class='pdf-full'/>";
    } else {
        echo "<p>File tidak dapat ditampilkan (format tidak didukung).</p>";
    }

    echo "</div>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Cetak Berkas Santri</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 20mm 10mm;
            }

            body,
            html {
                margin: 0;
                padding: 0;
                width: 100%;
                height: 100%;
            }

            .halaman {
                page-break-after: always;
                position: relative;
                width: 100%;
                height: 100%;
                box-sizing: border-box;
                padding: 0;
            }

            .judul-santri {
                text-align: center;
                font-size: 16px;
                font-weight: bold;
                margin: 10px 0;
            }

            .gambar-wrapper {
                height: calc(100% - 60px);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .gambar-wrapper img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
            }

            embed.pdf-full {
                display: block;
                width: 100%;
                height: calc(100% - 40px);
                border: none;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .halaman {
            width: 100%;
            margin: 0 auto;
            text-align: center;
            position: relative;
            box-sizing: border-box;
        }

        .judul-santri {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 16px 0;
        }

        .gambar-wrapper {
            height: calc(100% - 60px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gambar-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        embed.pdf-full {
            display: block;
            width: 100%;
            height: calc(100% - 40px);
            border: none;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="judul-santri">Berkas Atas Nama: <?= htmlspecialchars($data['nama_santri']) ?></div>
    <?php
    tampilkanBerkas($kk, 'Scan Kartu Keluarga', 'portrait');
    tampilkanBerkas($ijazah, 'Scan Ijazah / SKL', 'portrait');
    ?>
</body>

</html>