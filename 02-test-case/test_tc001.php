<?php
// test_tc001.php - Unit Test Verifikasi Hash Password (TC-001)
$pdo = new PDO('mysql:host=127.0.0.1;dbname=db_notech;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Ambil data asli ADM-01 dari tb_admin
$stmt = $pdo->prepare("SELECT id_admin, username, password_hash, role FROM tb_admin WHERE username = ?");
$stmt->execute(['admin']);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

$passwordValid = 'password'; // Sesuaikan jika sandi seed di database.sql berbeda
$passwordSalah = 'salah123';
$dataTanpaHash = 'password'; // Simulasi data admin tanpa hash (plain text)

echo "=== EKSEKUSI UNIT TEST TC-001 (REQ-01 & REQ-13) ===\n";
echo "Akun Diuji : {$admin['id_admin']} ({$admin['username']} - Role: {$admin['role']})\n";
echo "Hash DB    : " . substr($admin['password_hash'], 0, 28) . "...\n\n";

// 1. Login valid dengan hash cocok
$uji1 = password_verify($passwordValid, $admin['password_hash']);
echo "[1] Login valid dengan hash cocok : " . ($uji1 === true ? "PASS (True)" : "FAIL") . "\n";

// 2. Password salah ditolak
$uji2 = password_verify($passwordSalah, $admin['password_hash']);
echo "[2] Login password salah ditolak  : " . ($uji2 === false ? "PASS (False)" : "FAIL") . "\n";

// 3. Data admin tanpa hash ditolak
$uji3 = password_verify($passwordValid, $dataTanpaHash);
echo "[3] Data admin tanpa hash ditolak : " . ($uji3 === false ? "PASS (False)" : "FAIL") . "\n";