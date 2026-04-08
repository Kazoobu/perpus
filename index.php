<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Perpustakaan</title>

</head>

<body>
    <header>
        <h1>Aplikasi Perpustakaan Sekolah Digital</h1>
    </header>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Data Peminjaman</a>
    </nav>

    <div class="container">
        <div class="dashboard-content">
            <h2>Selamat Datang di Aplikasi Perpustakaan</h2>
            <p>Kelola data buku, anggota, dan peminjaman dengan mudah.</p>
        </div>
    </div>
</body>

</html>