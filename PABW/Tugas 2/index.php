<?php
function hitungDiskon(float $totalBelanja): float
{
    if ($totalBelanja >= 100000) {
        $persen = 0.10;
    } elseif ($totalBelanja >= 50000) {
        $persen = 0.05;
    } else {
        $persen = 0.0;
    }

    return $totalBelanja * $persen;
}

function tampilkanStrukBelanja(float $totalBelanja): void
{
    $diskon = hitungDiskon($totalBelanja);
    $totalBayar = $totalBelanja - $diskon;

    echo "Total Belanja : Rp " . number_format($totalBelanja, 0, ',', '.') . PHP_EOL;
    echo "Diskon        : Rp " . number_format($diskon, 0, ',', '.') . PHP_EOL;
    echo "Total Bayar   : Rp " . number_format($totalBayar, 0, ',', '.') . PHP_EOL;
}

$totalBelanja = 120000;
tampilkanStrukBelanja($totalBelanja);