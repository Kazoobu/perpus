<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'tampil';
$id_buku = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Aplikasi Perpustakaan</title>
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
        }

        h2 {
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button,
        .btn {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }

        button:hover,
        .btn:hover {
            background-color: #218838;
        }

        .btn-add {
            background-color: #007bff;
        }

        .btn-add:hover {
            background-color: #0056b3;
        }

        .btn-edit {
            background-color: #ffc107;
            color: black;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f1f1f1;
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
        <h2>Data Buku</h2>

        <?php
        if ($mode == 'tambah' && $_SESSION['role'] == 'admin') {
        ?>
            <h3>Tambah Data Buku</h3>
            <form method="POST" action="simpan_buku.php">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" required>
                </div>
                <div class="form-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang" required>
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" required>
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="0" required>
                </div>
                <button type="submit" name="simpan">Simpan</button>
                <a href="buku.php" class="btn">Batal</a>
            </form>
        <?php
        } else {
            if ($_SESSION['role'] == 'admin') {
                echo '<a href="buku.php?mode=tambah" class="btn btn-add">+ Tambah Buku</a>';
            }
        ?>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM buku";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['judul_buku']; ?></td>
                            <td><?php echo $row['pengarang']; ?></td>
                            <td><?php echo $row['penerbit']; ?></td>
                            <td><?php echo $row['tahun_terbit']; ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td>
                                <?php if ($_SESSION['role'] == 'admin') { ?>
                                    <a href="buku.php?mode=edit&id=<?php echo $row['id_buku']; ?>" class="btn btn-edit">Edit</a>
                                    <a href="hapus_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-delete" onclick="return confirm('Yakin dihapus?')">Hapus</a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        <?php
        }
        ?>
    </div>
</body>

</html>