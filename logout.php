<?php
session_start();

// Hapus semua data sesi
session_unset();
session_destroy();

// Hapus cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/*Proses logout*/
// Arahkan ke halaman login setelah klik tombol logout
header("Location: index.php");
exit();
?>