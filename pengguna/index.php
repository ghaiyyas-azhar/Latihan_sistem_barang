<?php 
    session_start();
    if(!isset($_SESSION['username']) || $_SESSION['role']!= 'pengguna'){
        header("Location:../index.php");
        exit();
    }
?>

<h1>Ini Halaman Pengguna</h1>