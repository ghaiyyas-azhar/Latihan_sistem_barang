<?php 
session_start(); 
include 'connection.php';

// Ambil input dari form login
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Query user berdasarkan username dan password
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);

// Cek hasil query
if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    // Simpan data user ke session
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    // Arahkan berdasarkan role
    if ($data['role'] == 'admin') {
        header("Location: admin/index.php");
        exit();
    } elseif ($data['role'] == 'pengguna') {
        header("Location: pengguna/index.php");
        exit();
    } else {
        $_SESSION['error'] = "Role tidak dikenal!";
        header("Location: index.php");
        exit();
    }

} else {
    // Jika login gagal
    $_SESSION['error'] = "Username atau Password salah!";
    header("Location: index.php");
    exit();
}
?>
