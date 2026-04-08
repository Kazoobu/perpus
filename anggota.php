<?php
include 'koneksi.php';

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'tampil';
$id_anggota = isset($_GET['id']) ? $_GET['id'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Aplikasi Perpustakaan</title>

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
        <h2>Data Anggota</h2>

        <?php
        if ($mode == 'tambah') {
        ?>
            <h3>Tambah Data Anggota</h3>
            <form method="POST" action="simpan_anggota.php">
                <div class="form-group">
                    <label>Nama Anggota</label>
                    <input type="text" name="nama_anggota" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas">
                </div>
                <div class="form-group">
                    <label>Nomor Identitas</label>
                    <input type="text" name="nomor_identitas">
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3"></textarea>
                </div>
                <button type="submit" name="simpan">Simpan</button>
                <a href="anggota.php" class="btn">Batal</a>
            </form>
        <?php
        } else {
        ?>
            <a href="anggota.php?mode=tambah" class="btn btn-add">+ Tambah Anggota</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Kelas</th>
                        <th>Nomor Identitas</th>
                        <th>Alamat</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM anggota";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nama_anggota']; ?></td>
                            <td><?php echo $row['kelas']; ?></td>
                            <td><?php echo $row['nomor_identitas']; ?></td>
                            <td><?php echo $row['alamat']; ?></td>
                            <td><?php echo $row['tanggal_daftar']; ?></td>
                            <td>
                                <a href="anggota.php?mode=edit&id=<?php echo $row['id_anggota']; ?>" class="btn btn-edit">Edit</a>
                                <a href="hapus_anggota.php?id=<?php echo $row['id_anggota']; ?>" class="btn btn-delete" onclick="return confirm('Yakin dihapus?')">Hapus</a>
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