<?php
include 'koneksi.php';

$id = (int) $_GET['id'];

if (mysqli_query($koneksi, "DELETE FROM pesanan WHERE id=$id")) {
    echo "<script>alert('Data pesanan berhasil dihapus!'); window.location='data_pesanan.php';</script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>