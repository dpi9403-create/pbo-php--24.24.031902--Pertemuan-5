PERTEMUAN 05 | Inheritance dan Method Overriding

Gunakan PHP 7.4 atau lebih baru. Buka terminal di folder pertemuan-05.
1. Jalankan php index.php untuk melihat rincian gaji dan total.
2. Jalankan php uji-final.php secara terpisah untuk mencoba menimpa info().
3. Buka diagram.drawio di https://app.diagrams.net melalui File > Open From > Device.

Data contoh dan perhitungan
Siti (Guru)     Rp3.000.000 + (20 × Rp50.000) = Rp4.000.000
Budi (Staf)     Rp2.500.000 + Rp500.000       = Rp3.000.000
Rina (Honorer)  Rp30.000 × 80                 = Rp2.400.000
Total gaji sekolah                            = Rp9.400.000

Cara kerja
Guru, Staf, dan Honorer mewarisi Pegawai melalui extends. Guru dan Staf
memanggil parent::hitungGaji() untuk mengambil gaji pokok. Honorer
menghitung upah langsung dari tarif dan jam kerja.

Sekolah menyimpan daftar objek Pegawai. Saat totalGaji() memanggil
hitungGaji(), PHP menjalankan rumus sesuai jenis setiap objek. Ini
merupakan contoh polimorfisme. Metode info() juga memakai mekanisme ini.

Catatan hasil uji final
Fatal error: Cannot override final method Pegawai::info() in /tmp/uji-final.php on line 7

Lokasi file dapat berbeda di komputer lain. PHP menghentikan program
karena GuruUji mendefinisikan ulang info() yang ditandai final di Pegawai.
Kelas anak tetap bisa memakai info() yang diwarisi. Agar program berjalan,
hapus definisi ulang tersebut dari GuruUji. Program utama tidak memuat
berkas uji ini.
