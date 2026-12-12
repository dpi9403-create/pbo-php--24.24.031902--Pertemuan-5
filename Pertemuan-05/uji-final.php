<?php
// Jalankan terpisah. Percobaan ini sengaja memicu fatal error.
require_once __DIR__ . '/Kelas.php';

class GuruUji extends Pegawai
{
    public function info(): string
    {
        return 'Info guru';
    }
}
