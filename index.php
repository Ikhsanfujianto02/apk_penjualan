<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

$allowedPages = [
    'user',
    'produk',
    'pelanggan',
    'pesan',
    'faktur'
];

if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>apk Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuSamping">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand ms-2" href="index.php">APP PENJUALAN</a>
        <span class="text-white"><?= htmlspecialchars($_SESSION['nama']) ?></span>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="menuSamping">
    <div class="offcanvas-header bg-primary text-white">
        <h5>Menu Navigasi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="list-group list-group-flush">
            <a href="index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
                <a href="index.php?page=user" class="list-group-item list-group-item-action">
                    <i class="bi bi-person me-2"></i> Data Pengguna
                </a>
            <?php endif; ?>
            <a href="index.php?page=produk" class="list-group-item list-group-item-action">
                <i class="bi bi-box me-2"></i> Data Produk
            </a>
            <a href="index.php?page=pelanggan" class="list-group-item list-group-item-action">
                <i class="bi bi-people me-2"></i> Data Pelanggan
            </a>
            <a href="index.php?page=pesan" class="list-group-item list-group-item-action">
                <i class="bi bi-cart me-2"></i> Transaksi Pesanan
            </a>
            <a href="index.php?page=faktur" class="list-group-item list-group-item-action">
                <i class="bi bi-receipt me-2"></i> Faktur & Kuitansi
            </a>
        </div>
        <div class="p-3">
            <a href="logout.php" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding-top: 80px;">
    <?php
    if ($page == 'dashboard') {
        include "dashboard.php";
    } else {
        $file = __DIR__ . "/modul/" . $page . "/index.php";
        if ($page == 'user' && $_SESSION['role'] !== 'Admin') {
            echo '<div class="alert alert-danger">Akses ditolak!</div>';
        } elseif (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="alert alert-warning">Modul belum tersedia.</div>';
        }
    }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>