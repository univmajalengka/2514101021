<?php
include 'koneksi.php';

$id = (int) $_GET['id'];

$daftar_paket = [
    "Paket Wisata Candi Prambanan",
    "Paket Wisata Candi Sewu",
    "Paket Wisata Candi Lumbung",
    "Paket Pertunjukan Tari Kolosal"
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_paket     = $_POST['nama_paket'];
    $nama_pemesan   = $_POST['nama_pemesan'];
    $no_hp          = $_POST['no_hp'];
    $tanggal_pesan  = $_POST['tanggal_pesan'];
    $jumlah_hari    = (int) $_POST['jumlah_hari'];
    $jumlah_peserta = (int) $_POST['jumlah_peserta'];

    $penginapan     = isset($_POST['penginapan']) ? 'Y' : 'N';
    $transportasi   = isset($_POST['transportasi']) ? 'Y' : 'N';
    $makanan        = isset($_POST['makanan']) ? 'Y' : 'N';

    $harga_paket = 0;
    if ($penginapan == 'Y')   $harga_paket += 300000;
    if ($transportasi == 'Y') $harga_paket += 450000;
    if ($makanan == 'Y')      $harga_paket += 150000;

    $total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

    $update = "UPDATE pesanan SET
                nama_paket='$nama_paket',
                nama_pemesan='$nama_pemesan',
                no_hp='$no_hp',
                tanggal_pesan='$tanggal_pesan',
                jumlah_hari='$jumlah_hari',
                jumlah_peserta='$jumlah_peserta',
                penginapan='$penginapan',
                transportasi='$transportasi',
                makanan='$makanan',
                harga_paket='$harga_paket',
                total_tagihan='$total_tagihan'
               WHERE id=$id";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data pesanan berhasil diperbarui!'); window.location='data_pesanan.php';</script>";
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan Paket Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.nav-custom { background-color: #90caf9; }</style>
</head>
<body>

<div class="container my-3 shadow-sm p-0 bg-white border">
    <nav class="navbar navbar-expand-lg nav-custom px-3">
        <div class="navbar-nav">
            <a class="nav-link fw-semibold text-dark" href="index.php">Beranda</a>
            <a class="nav-link fw-semibold text-dark" href="pemesanan.php">Daftar Paket Wisata</a>
            <a class="nav-link fw-semibold text-dark active" href="data_pesanan.php">Modifikasi Pesanan</a>
        </div>
    </nav>

    <div class="p-4">
        <h2 class="mb-4">Form Edit Pemesanan Paket Wisata</h2>

        <form method="POST" onsubmit="return hitungDanValidasi()">
            <div class="mb-3">
                <label class="form-label">Paket Wisata:</label>
                <select class="form-select" name="nama_paket" required>
                    <?php foreach ($daftar_paket as $paket): ?>
                        <option value="<?= htmlspecialchars($paket); ?>" <?= ($paket === ($data['nama_paket'] ?? '')) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($paket); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pemesan:</label>
                <input type="text" class="form-control" name="nama_pemesan" value="<?= htmlspecialchars($data['nama_pemesan']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP/Telp:</label>
                <input type="text" class="form-control" name="no_hp" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pesan:</label>
                <input type="date" class="form-control" name="tanggal_pesan" value="<?= $data['tanggal_pesan']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Waktu Pelaksanaan Perjalanan (Hari):</label>
                <input type="number" class="form-control" name="jumlah_hari" id="jumlah_hari" min="1" value="<?= $data['jumlah_hari']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Pelayanan Paket Perjalanan:</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="penginapan" id="penginapan" value="Y" <?= ($data['penginapan'] == 'Y') ? 'checked' : ''; ?> onchange="hitungTotal()">
                    <label class="form-check-label" for="penginapan">Penginapan (Rp 300.000)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="transportasi" id="transportasi" value="Y" <?= ($data['transportasi'] == 'Y') ? 'checked' : ''; ?> onchange="hitungTotal()">
                    <label class="form-check-label" for="transportasi">Transportasi (Rp 450.000)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="makanan" id="makanan" value="Y" <?= ($data['makanan'] == 'Y') ? 'checked' : ''; ?> onchange="hitungTotal()">
                    <label class="form-check-label" for="makanan">Servis/Makan (Rp 150.000)</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Peserta:</label>
                <input type="number" class="form-control" name="jumlah_peserta" id="jumlah_peserta" min="1" value="<?= $data['jumlah_peserta']; ?>" oninput="hitungTotal()" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Paket Perjalanan:</label>
                <input type="number" class="form-control" name="harga_paket" id="harga_paket" value="<?= $data['harga_paket']; ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Tagihan:</label>
                <input type="number" class="form-control" name="total_tagihan" id="total_tagihan" value="<?= $data['total_tagihan']; ?>" readonly>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="data_pesanan.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</div>

<script>
document.getElementById('jumlah_hari').addEventListener('input', hitungTotal);

function hitungTotal() {
    let hari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    let peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

    let harga = 0;
    if (document.getElementById('penginapan').checked) harga += 300000;
    if (document.getElementById('transportasi').checked) harga += 450000;
    if (document.getElementById('makanan').checked) harga += 150000;

    document.getElementById('harga_paket').value = harga;
    document.getElementById('total_tagihan').value = hari * peserta * harga;
}

function hitungDanValidasi() {
    hitungTotal();
    let harga = parseInt(document.getElementById('harga_paket').value) || 0;
    if (harga === 0) {
        alert("Minimal pilih satu pelayanan paket perjalanan!");
        return false;
    }
    return true;
}
</script>

</body>
</html>