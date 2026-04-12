<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_buku = $_GET['id'];

    $query = "DELETE FROM buku WHERE id_buku = '$id_buku'";

    if (mysqli_query($koneksi, $query)) {
        header('Location: buku.php?pesan=deleted');
    } else {
        header('Location: buku.php?pesan=error');
    }
}
