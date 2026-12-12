<?php
declare(strict_types=1);

class Pegawai
{
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(string $nama, float $gajiPokok)
    {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        // PHP memilih hitungGaji() sesuai kelas objek saat ini.
        return $this->nama . ' (' . get_class($this) . ') - Rp'
            . number_format($this->hitungGaji(), 0, ',', '.');
    }
}

class Guru extends Pegawai
{
    private int $jamMengajar;

    public function __construct(string $nama, float $gajiPokok, int $jamMengajar)
    {
        parent::__construct($nama, $gajiPokok);
        $this->jamMengajar = $jamMengajar;
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->jamMengajar * 50000;
    }
}

class Staf extends Pegawai
{
    private float $tunjangan;

    public function __construct(string $nama, float $gajiPokok, float $tunjangan)
    {
        parent::__construct($nama, $gajiPokok);
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    private float $gajiPerJam;
    private int $jamKerja;

    public function __construct(string $nama, float $gajiPerJam, int $jamKerja)
    {
        // Honorer hanya dibayar berdasarkan jam kerja.
        parent::__construct($nama, 0);
        $this->gajiPerJam = $gajiPerJam;
        $this->jamKerja = $jamKerja;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }
        return $total;
    }
}
