<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // hanya start jika belum ada session
}


function cekAkses($roleWajib)
{
    if (!isset($_SESSION['rolers']) || $_SESSION['rolers'] !== $roleWajib) {
        session_unset();
        session_destroy();

        // Redirect ke login sesuai role
        switch ($roleWajib) {
            case 'admin':
                header("Location: ../login.php");
                break;
            case 'panitia':
                header("Location: ../login.php");
                break;
            case 'bendahara':
                header("Location: ../login.php");
                break;
            case 'asistenpengasuh':
                header("Location: ../login.php");
                break;
            default:
                header("Location: ../");
        }
        exit;
    }
}
