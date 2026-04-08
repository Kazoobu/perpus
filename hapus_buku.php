<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_buku = $_GET['id'];

    $query = "DELETE FROM buku WHERE id_buku = '$id_buku'";

    if (mysqli_query($koneksi, $query)) {
        header('Location: buku.php?pesan=deleted');
    } else {
        header('Location: buku.php?pesan=error');
    }
}
