<?php
include 'koneksi.php';

if (!isset(GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM tabel_pembayaran WHERE id = '$id";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {
        header("Location: index.php?status=terhapus");  
    } else {
        header("Location: index.php?status=gagal=terhapus");
    }

}
?>