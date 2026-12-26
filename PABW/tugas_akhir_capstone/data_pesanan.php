<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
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
        <h2 class="mb-3">Daftar Pesanan</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Paket Wisata</th>
                        <th>Nama</th>
                        <th>Phone</th>
                        <th>Jumlah Peserta</th>
                        <th>Jumlah Hari</th>
                        <th>Akomodasi</th>
                        <th>Transportasi</th>
                        <th>Service/Makanan</th>
                        <th>Harga Paket</th>
                        <th>Total Tagihan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_paket']); ?></td>
                        <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
                        <td><?= htmlspecialchars($row['no_hp']); ?></td>
                        <td><?= $row['jumlah_peserta']; ?></td>
                        <td><?= $row['jumlah_hari']; ?></td>
                        <td><?= $row['penginapan']; ?></td>
                        <td><?= $row['transportasi']; ?></td>
                        <td><?= $row['makanan']; ?></td>
                        <td><?= number_format($row['harga_paket'], 0, ',', ','); ?></td>
                        <td><?= number_format($row['total_tagihan'], 0, ',', ','); ?></td>
                        <td class="text-nowrap">
                            <a href="edit_pesanan.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="hapus_pesanan.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin akan hapus?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>