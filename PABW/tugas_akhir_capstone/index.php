<?php
include 'koneksi.php';

$judul_halaman = "Wisata Candi Prambanan & Sekitarnya";
$paket_wisata = [
    [
        "judul" => "Paket Wisata Candi Prambanan",
        "gambar" => "images/Candi prambanan.jpg",
        "deskripsi" => "Jelajahi kemegahan kompleks candi Hindu terbesar di Indonesia yang dibangun pada abad ke-9 dan menjadi Situs Warisan Dunia UNESCO."
    ],
    [
        "judul" => "Paket Wisata Candi Sewu",
        "gambar" => "images/candi sewu.jpg",
        "deskripsi" => "Kunjungi kompleks candi Buddha terbesar kedua setelah Borobudur dengan arca Dwarapala ikonik dan suasana matahari terbenam yang memukau."
    ],
    [
        "judul" => "Paket Wisata Candi Lumbung",
        "gambar" => "images/candi lumbung.jpg",
        "deskripsi" => "Nikmati suasana tenang di komplek candi bercorak Buddha yang terdiri dari satu candi induk dan deretan candi perwara bersejarah."
    ],
    [
        "judul" => "Paket Pertunjukan Tari Kolosal",
        "gambar" => "images/Tari kolosal malam.jpg",
        "deskripsi" => "Saksikan kemegahan sendratari Ramayana Ballet di malam hari dengan latar belakang langsung candi Prambanan yang bercahaya indah."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-banner {
            background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('images/Candi prambanan.jpg') center/cover no-repeat;
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .card-img-top { height: 200px; object-fit: cover; }
        .nav-custom { background-color: #90caf9; }
    </style>
</head>
<body>
<div class="container my-3 shadow-sm p-0 bg-white border">
    <div class="header-banner">
        <h1 class="fw-bold">Selamat Datang di Wisata Candi Prambanan</h1>
        <p class="lead mb-0">Pesona Warisan Budaya, Sejarah, dan Seni Pertunjukan Yogyakarta</p>
    </div>

    <nav class="navbar navbar-expand-lg nav-custom px-3">
        <div class="navbar-nav">
            <a class="nav-link fw-semibold text-dark active" href="index.php">Beranda</a>
            <a class="nav-link fw-semibold text-dark" href="pemesanan.php">Daftar Paket Wisata</a>
            <a class="nav-link fw-semibold text-dark" href="data_pesanan.php">Modifikasi Pesanan</a>
        </div>
    </nav>

    <div class="row p-4 g-4">
        <div class="col-lg-8">
            <div class="row g-4">
                <?php foreach ($paket_wisata as $paket): ?>
                <div class="col-md-6">
                    <div class="card h-100">
                        <img src="<?= htmlspecialchars($paket['gambar']); ?>" class="card-img-top" alt="<?= htmlspecialchars($paket['judul']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($paket['judul']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars($paket['deskripsi']); ?></p>
                            <a href="pemesanan.php?paket=<?= urlencode($paket['judul']); ?>" class="btn btn-primary mt-auto w-50">Daftar Paket</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white fw-semibold">Paket Wisata 1 - Pesona Prambanan</div>
                <div class="card-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_1" title="Promosi Candi Prambanan" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-white fw-semibold">Paket Wisata 2 - Sendratari Ramayana</div>
                <div class="card-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/VIDEO_ID_2" title="Promosi Tari Kolosal" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>