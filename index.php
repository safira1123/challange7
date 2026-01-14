<?php
// logic.php
function hitungDiskon($totalBelanja) {
    $diskon = 0;
    if ($totalBelanja >= 500000) {
        $diskon = 0.20; // 20%
    } elseif ($totalBelanja >= 200000) {
        $diskon = 0.10; // 10%
    }
    
    $potongan = $totalBelanja * $diskon;
    $totalAkhir = $totalBelanja - $potongan;
    
    return [
        'potongan' => $potongan,
        'total' => $totalAkhir,
        'persen' => ($diskon * 100) . "%"
    ];
}

// Contoh Penggunaan
$belanja = 250000;
$hasil = hitungDiskon($belanja);

echo "Total Belanja: Rp " . number_format($belanja) . "\n";
echo "Diskon (" . $hasil['persen'] . "): Rp " . number_format($hasil['potongan']) . "\n";
echo "Total Bayar: Rp " . number_format($hasil['total']) . "\n";
?>