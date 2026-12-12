<?php
require_once __DIR__ . '/Kelas.php';

$sekolah = new Sekolah();
$data = [
    new Guru('Siti', 3000000, 20),
    new Staf('Budi', 2500000, 500000),
    new Honorer('Rina', 30000, 80)
];

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}
echo "DAFTAR GAJI PEGAWAI SEKOLAH", PHP_EOL;
foreach ($data as $pegawai) {
    $sekolah->tambahPegawai($pegawai);
    echo $pegawai->info(), PHP_EOL;
}
echo 'Total gaji sekolah = Rp', number_format($sekolah->totalGaji(), 0, ',', '.'), PHP_EOL;
