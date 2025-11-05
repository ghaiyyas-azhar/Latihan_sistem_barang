<?php
session_start();

// Cegah caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Cek login admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// Tentukan halaman yang akan dimuat
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$pagePath = __DIR__ . '/pages/' . $page . '.php';
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<body>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <?php include 'sidebar.php'; ?>
        </div>

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-content">
                <?php
                // Muat halaman jika ada
                if (file_exists($pagePath)) {
                    include $pagePath;
                } else {
                    echo "<h4>Halaman tidak ditemukan.</h4>";
                }
                ?>
            </div>
            <!--Memanggil isi footer pada file footer.php-->
            <?php include 'footer.php'; ?>
        </div>
    </div>

    <script src="assets/static/js/components/dark.js"></script>
    <script src="assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/compiled/js/app.js"></script>
</body>
</html>