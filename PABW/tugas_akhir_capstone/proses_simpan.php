<?php
include 'koneksi.php';

$nama_paket    = $_POST['nama_paket'] ?? '';
$nama_pemesan  = $_POST['nama_pemesan'];
$no_hp         = $_POST['no_hp'];
$tanggal_pesan = $_POST['tanggal_pesan'];
$jumlah_hari   = (int) $_POST['jumlah_hari'];
$jumlah_peserta= (int) $_POST['jumlah_peserta'];

$penginapan    = isset($_POST['penginapan']) ? 'Y' : 'N';
$transportasi  = isset($_POST['transportasi']) ? 'Y' : 'N';
$makanan       = isset($_POST['makanan']) ? 'Y' : 'N';

$harga_paket = 0;
if ($penginapan == 'Y')   $harga_paket += 1000000;
if ($transportasi == 'Y') $harga_paket += 1200000;
if ($makanan == 'Y')      $harga_paket += 500000;

$total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

$query = "INSERT INTO pesanan
          (nama_paket, nama_pemesan, no_hp, tanggal_pesan, jumlah_hari, jumlah_peserta, penginapan, transportasi, makanan, harga_paket, total_tagihan)
          VALUES
          ('$nama_paket', '$nama_pemesan', '$no_hp', '$tanggal_pesan', '$jumlah_hari', '$jumlah_peserta', '$penginapan', '$transportasi', '$makanan', '$harga_paket', '$total_tagihan')";
if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Pesanan berhasil disimpan!'); window.location='data_pesanan.php';</script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>