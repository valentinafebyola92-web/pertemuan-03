<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

// --- Skenario Rekening ---
$r1 = new Rekening('001', 'Valentina');
$r2 = new Rekening('002', 'Budi');

var_dump($r1->setor(100000)); // bool(true)
var_dump($r1->setor(-5));     // bool(false) -> ditolak
var_dump($r1->tarik(150000)); // bool(false) -> melebihi saldo, ditolak
var_dump($r1->transfer($r2, 40000)); // bool(true) -> memindahkan saldo

echo "Saldo R1 ({$r1->getPemilik()}): " . $r1->getSaldo() . "\n";
echo "Saldo R2 ({$r2->getPemilik()}): " . $r2->getSaldo() . "\n";

echo "\nRiwayat R1:\n";
foreach ($r1->getRiwayat() as $item) {
    echo "- {$item}\n";
}

echo "\nRiwayat R2:\n";
foreach ($r2->getRiwayat() as $item) {
    echo "- {$item}\n";
}

// --- Skenario Siswa ---
$siswa = new Siswa('Valentina Febyola Kurniawaty', 92);
echo "\nSiswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

/*
 * 2 CONTOH AKSES ILEGAL YANG DITOLAK PHP:
 *
 * 1. Mengakses atau mengubah properti private secara langsung dari luar class:
 *    $r1->saldo = 9999999;
 *    -> Ditolak PHP dengan Fatal Error: Uncaught Error: Cannot access private property Rekening::$saldo
 *
 * 2. Mengakses properti private $nilai pada class Siswa secara langsung dari luar class:
 *    echo $siswa->nilai;
 *    -> Ditolak PHP dengan Fatal Error: Uncaught Error: Cannot access private property Siswa::$nilai
 */
