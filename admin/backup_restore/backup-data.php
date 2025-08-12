<?php
error_reporting(0);

function & backup_tables($host, $user, $pass, $name, $tables = '*') {
    $data = "\n/*---------------------------------------------------------------" .
        "\n  SQL DB BACKUP " . date("d.m.Y H:i") . " " .
        "\n  HOST: {$host}" .
        "\n  DATABASE: {$name}" .
        "\n  TABLES: {$tables}" .
        "\n  ---------------------------------------------------------------*/\n";
    
    $con = mysqli_connect($host, $user, $pass);
    mysqli_select_db($con, $name);
    mysqli_query($con, "SET NAMES `utf8` COLLATE `utf8_general_ci`");

    if ($tables == '*') {
        $tables = array();
        $result = mysqli_query($con, "SHOW TABLES");
        while ($row = mysqli_fetch_row($result)) {
            $tables[] = $row[0];
        }
    } else {
        $tables = is_array($tables) ? $tables : explode(',', $tables);
    }

    foreach ($tables as $table) {
        $data .= "\n/*---------------------------------------------------------------" .
            "\n  TABLE: `{$table}`" .
            "\n  ---------------------------------------------------------------*/\n";
        $data .= "DROP TABLE IF EXISTS `{$table}`;\n";
        $res = mysqli_query($con, "SHOW CREATE TABLE `{$table}`");
        $row = mysqli_fetch_row($res);
        $data .= $row[1] . ";\n";

        $result = mysqli_query($con, "SELECT * FROM `{$table}`");
        $num_rows = mysqli_num_rows($result);

        if ($num_rows > 0) {
            $vals = array();
            for ($i = 0; $i < $num_rows; $i++) {
                $items = mysqli_fetch_row($result);
                $vals[] = "(" . implode(",", array_map(function($item) use ($con) {
                    return isset($item) ? "'" . mysqli_real_escape_string($con, $item) . "'" : "NULL";
                }, $items)) . ")";
            }
            $data .= "INSERT INTO `{$table}` VALUES " . implode(",\n", $vals) . ";\n";
        }
    }

    mysqli_close($con);
    return $data;
}

// Proses Backup
if (!file_exists('backup')) {
    mkdir('backup', 0755, true);
}

$backup_file = 'backup/backup_psb_' . date('Ymd_His') . '.sql';
$mybackup = backup_tables("localhost", "u784133179_userpsb_v2", "Muhibbin.1887", "u784133179_psb_v2");

// Simpan ke file
file_put_contents($backup_file, $mybackup);

// Handle Download
if (isset($_GET['download'])) {
    if (file_exists($backup_file)) {
        // Clear output buffer
        while (ob_get_level()) ob_end_clean();
        
        // Set headers
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($backup_file).'"');
        header('Content-Length: ' . filesize($backup_file));
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        readfile($backup_file);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Backup Database</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <h4 class="alert-heading">Backup Berhasil!</h4>
            <p>Database telah berhasil di-backup.</p>
            <hr>
            <p class="mb-0">Klik tombol berikut untuk download:</p>
            <a href="?download=1" class="btn btn-danger mt-2">Download Backup SQL</a>
            <div class="mt-2">
                <small>File: <code><?= htmlspecialchars(basename($backup_file)) ?></code></small>
            </div>
            <div class="mt-2">
                <small>Gunakan file ini untuk restore database.</small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>