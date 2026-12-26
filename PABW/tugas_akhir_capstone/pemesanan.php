<?php
include 'koneksi.php';

$daftar_paket = [
    "Paket Wisata Candi Prambanan",
    "Paket Wisata Candi Sewu",
    "Paket Wisata Candi Lumbung",
    "Paket Pertunjukan Tari Kolosal"
];

$paket_terpilih     = $_GET['paket'] ?? $daftar_paket[0];
$harga_penginapan   = 300000;
$harga_transportasi = 450000;
$harga_makanan      = 150000;
$tanggal_default    = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Paket Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>.nav-custom { background-color: #90caf9; }</style>
</head>
<body>
<div class="container my-3 shadow-sm p-0 bg-white border">
    <nav class="navbar navbar-expand-lg nav-custom px-3">
        <div class="navbar-nav">
            <a class="nav-link fw-semibold text-dark" href="index.php">Beranda</a>
            <a class="nav-link fw-semibold text-dark active" href="pemesanan.php">Daftar Paket Wisata</a>
            <a class="nav-link fw-semibold text-dark" href="data_pesanan.php">Modifikasi Pesanan</a>
        </div>
    </nav>

    <div class="p-4">
        <h2 class="mb-4">Form Pemesanan Paket Wisata</h2>

        <form action="proses_simpan.php" method="POST" onsubmit="return validasiForm()">
            <div class="mb-3">
                <label class="form-label">Nama Pemesan:</label>
                <input type="text" class="form-control" name="nama_pemesan" id="nama_pemesan">
            </div>
            <div class="mb-3">
    <label class="form-label">Paket Wisata:</label>
    <select class="form-select" name="nama_paket" id="nama_paket" required>
        <?php foreach ($daftar_paket as $paket): ?>
            <option value="<?= htmlspecialchars($paket); ?>" <?= ($paket === $paket_terpilih) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($paket); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="mb-3">
                <label class="form-label">Nomor HP/Telp:</label>
                <input type="text" class="form-control" name="no_hp" id="no_hp">
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Pesan:</label>
                <input type="date" class="form-control" name="tanggal_pesan" id="tanggal_pesan" value="<?= $tanggal_default; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Waktu Pelaksanaan Perjalanan (Hari):</label>
                <input type="number" class="form-control" name="jumlah_hari" id="jumlah_hari" min="1">
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Pelayanan Paket Perjalanan:</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="penginapan" id="penginapan" value="Y">
                    <label class="form-check-label" for="penginapan">Penginapan (Rp <?= number_format($harga_penginapan, 0, ',', '.'); ?>)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="transportasi" id="transportasi" value="Y">
                    <label class="form-check-label" for="transportasi">Transportasi (Rp <?= number_format($harga_transportasi, 0, ',', '.'); ?>)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="makanan" id="makanan" value="Y">
                    <label class="form-check-label" for="makanan">Servis/Makan (Rp <?= number_format($harga_makanan, 0, ',', '.'); ?>)</label>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Peserta:</label>
                <input type="number" class="form-control" name="jumlah_peserta" id="jumlah_peserta" min="1">
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Paket Perjalanan:</label>
                <input type="number" class="form-control" name="harga_paket" id="harga_paket" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Tagihan:</label>
                <input type="number" class="form-control" name="total_tagihan" id="total_tagihan" readonly>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-info text-white" onclick="hitungTotal()">Hitung</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </form>
    </div>
</div>

<script>
const TARIF_PENGINAPAN   = <?= $harga_penginapan; ?>;
const TARIF_TRANSPORTASI = <?= $harga_transportasi; ?>;
const TARIF_MAKANAN      = <?= $harga_makanan; ?>;

function hitungTotal() {
    let hari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    let peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

    let harga = 0;
    if (document.getElementById('penginapan').checked) harga += TARIF_PENGINAPAN;
    if (document.getElementById('transportasi').checked) harga += TARIF_TRANSPORTASI;
    if (document.getElementById('makanan').checked) harga += TARIF_MAKANAN;

    document.getElementById('harga_paket').value = harga;
    document.getElementById('total_tagihan').value = hari * peserta * harga;
}

function validasiForm() {
    let nama = document.getElementById('nama_pemesan').value.trim();
    let hp = document.getElementById('no_hp').value.trim();
    let tgl = document.getElementById('tanggal_pesan').value;
    let hari = document.getElementById('jumlah_hari').value;
    let peserta = document.getElementById('jumlah_peserta').value;

    hitungTotal();
    let harga = parseInt(document.getElementById('harga_paket').value) || 0;

    if (nama === "" || hp === "" || tgl === "" || hari === "" || peserta === "" || harga === 0) {
        alert("Data form pemesanan harus terisi lengkap dan minimal pilih satu pelayanan!");
        return false;
    }
    return true;
}
</script>
</body>
</html>