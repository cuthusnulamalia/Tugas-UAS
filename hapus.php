<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_umkm = (int) $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM umkm WHERE id_umkm = $id_umkm");
}

header("Location: crud_pinjaman.php");
exit;
?>