<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
        }

        nav {
            background-color: #343a40;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            color: #333;
        }

        p {
            color: #666;
        }
    </style>
</head>

<body>
    <header>
        <h1>Aplikasi Perpustakaan Sekolah Digital</h1>
        <p>Login sebagai: <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>) | <a href="logout.php">Logout</a></p>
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