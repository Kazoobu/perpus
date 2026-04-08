<?php
include 'koneksi.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'tampil';
$id_peminjaman = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - Aplikasi Perpustakaan</title>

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
        <h2>Data Peminjaman</h2>

        <?php
        if ($mode == 'tambah') {
        ?>
            <h3>Input Peminjaman</h3>
            <form method="POST" action="simpan_peminjaman.php">
                <div class="form-group">
                    <label>Pilih Anggota</label>
                    <select name="id_anggota" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php
                        $query_anggota = "SELECT * FROM anggota";
                        $result_anggota = mysqli_query($koneksi, $query_anggota);
                        while ($row = mysqli_fetch_assoc($result_anggota)) {
                            echo '<option value="' . $row['id_anggota'] . '">' . $row['nama_anggota'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pilih Buku</label>
                    <select name="id_buku" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php
                        $query_buku = "SELECT * FROM buku WHERE stok > 0";
                        $result_buku = mysqli_query($koneksi, $query_buku);
                        while ($row = mysqli_fetch_assoc($result_buku)) {
                            echo '<option value="' . $row['id_buku'] . '">' . $row['judul_buku'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" required>
                </div>
                <button type="submit" name="simpan">Simpan</button>
                <a href="peminjaman.php" class="btn">Batal</a>
            </form>
        <?php
        } else {
        ?>
            <a href="peminjaman.php?mode=tambah" class="btn btn-add">+ Input Peminjaman</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, a.nama_anggota, b.judul_buku FROM peminjaman p
                              JOIN anggota a ON p.id_anggota = a.id_anggota
                              JOIN buku b ON p.id_buku = b.id_buku";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nama_anggota']; ?></td>
                            <td><?php echo $row['judul_buku']; ?></td>
                            <td><?php echo $row['tanggal_pinjam']; ?></td>
                            <td><?php echo $row['tanggal_kembali'] ?? '-'; ?></td>
                            <td><?php echo $row['status_peminjaman']; ?></td>
                            <td>
                                <a href="hapus_peminjaman.php?id=<?php echo $row['id_peminjaman']; ?>" class="btn btn-delete" onclick="return confirm('Yakin dihapus?')">Hapus</a>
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