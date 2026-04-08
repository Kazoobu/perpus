<?php
include 'koneksi.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'tampil';
$id_buku = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Aplikasi Perpustakaan</title>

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
        <h2>Data Buku</h2>

        <?php
        if ($mode == 'tambah') {
        ?>
            <h3>Tambah Data Buku</h3>
            <form method="POST" action="simpan_buku.php">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" required>
                </div>
                <div class="form-group">
                    <label>Pengarang</label>
                    <input type="text" name="pengarang">
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit">
                </div>
                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="0">
                </div>
                <button type="submit" name="simpan">Simpan</button>
                <a href="buku.php" class="btn">Batal</a>
            </form>
        <?php
        } else {
        ?>
            <a href="buku.php?mode=tambah" class="btn btn-add">+ Tambah Buku</a>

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
                                <a href="buku.php?mode=edit&id=<?php echo $row['id_buku']; ?>" class="btn btn-edit">Edit</a>
                                <a href="hapus_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-delete" onclick="return confirm('Yakin dihapus?')">Hapus</a>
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