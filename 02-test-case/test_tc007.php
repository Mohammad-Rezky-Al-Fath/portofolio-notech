<?php
// test_tc007.php - Unit Test Generator Token 64 Karakter Heksadesimal (TC-007)
require_once __DIR__ . '/config/service_model.php';

echo "=== EKSEKUSI UNIT TEST TC-007 (REQ-03) ===\n";

$jumlahIterasi = 100;
$daftarToken   = [];
$semuaValid    = true;

for ($i = 1; $i <= $jumlahIterasi; $i++) {
    // Memanggil langsung fungsi asli dari config/service_model.php
    $token = generateUniqueToken();

    $panjangValid = (strlen($token) === 64);
    $hexValid     = (preg_match('/^[0-9a-f]{64}$/', $token) === 1);

    if (!$panjangValid || !$hexValid) {
        $semuaValid = false;
        echo "Gagal pada iterasi ke-$i: $token\n";
    }
    $daftarToken[] = $token;
}

$jumlahUnik = count(array_unique($daftarToken));

echo "Fungsi Diuji   : generateUniqueToken() [config/service_model.php]\n";
echo "Sampel Token 1 : {$daftarToken[0]} (Panjang: " . strlen($daftarToken[0]) . ")\n";
echo "Sampel Token 2 : {$daftarToken[1]} (Panjang: " . strlen($daftarToken[1]) . ")\n\n";
echo "[1] Panjang tepat 64 & format heksadesimal : " . ($semuaValid ? "PASS (100/100 Valid)" : "FAIL") . "\n";
echo "[2] Keacakan & keunikan antar token        : " . ($jumlahUnik === $jumlahIterasi ? "PASS ($jumlahUnik/$jumlahIterasi Unik)" : "FAIL") . "\n";