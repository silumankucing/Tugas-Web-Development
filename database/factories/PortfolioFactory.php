<?php

namespace Database\Factories;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioFactory extends Factory
{
    protected array $titles = [
        'Sistem Informasi Akademik Kampus',
        'Aplikasi Kasir Toko Roti',
        'Dashboard Monitoring Penjualan',
        'Website Profil Perusahaan Konstruksi',
        'Aplikasi Reservasi Kamar Hotel',
        'Platform Kursus Online',
        'Sistem Absensi Karyawan Berbasis QR',
        'Landing Page Peluncuran Produk',
        'Aplikasi Manajemen Inventori Gudang',
        'Website Portofolio Fotografer',
        'Sistem Pengaduan Masyarakat Desa',
        'Aplikasi Pencatatan Keuangan UMKM',
        'Redesign Aplikasi Mobile Perbankan',
        'Website Katalog Produk Furnitur',
        'Sistem Informasi Perpustakaan Sekolah',
        'Aplikasi Antrean Layanan Klinik',
        'Dashboard Analitik Trafik Website',
        'Website Undangan Pernikahan Digital',
        'Sistem Rekrutmen Karyawan',
        'Aplikasi Pengingat Jadwal Minum Obat',
        'Platform Donasi Sosial',
        'Website Sekolah Dasar Terpadu',
        'Aplikasi Pemesanan Makanan Kafe',
        'Sistem Evaluasi Kinerja Karyawan',
    ];

    protected array $sentences = [
        'Proyek ini dibangun untuk menyederhanakan alur kerja manual menjadi digital.',
        'Antarmuka dirancang ulang agar lebih mudah dipahami pengguna baru.',
        'Pengembangan dimulai dari riset kebutuhan, lalu dilanjutkan dengan pembuatan purwarupa.',
        'Setiap halaman diuji pada perangkat mobile dan desktop sebelum dirilis.',
        'Data ditampilkan dalam bentuk tabel dan grafik ringkas agar mudah dibaca.',
        'Sistem menyediakan pencarian dan filter agar pengguna cepat menemukan data.',
        'Hak akses dibedakan antara administrator, staf, dan pengguna umum.',
        'Validasi formulir dibuat ketat untuk menjaga kualitas data yang masuk.',
        'Performa halaman ditingkatkan dengan mengurangi permintaan data yang tidak perlu.',
        'Dokumentasi penggunaan disiapkan agar tim internal mudah melakukan perawatan.',
        'Laporan dapat diekspor ke berkas spreadsheet untuk kebutuhan administrasi.',
        'Tampilan memakai palet warna lembut dan tipografi yang konsisten.',
    ];

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->randomElement($this->titles),
            'description' => implode(' ', fake()->randomElements($this->sentences, 3)),
            'image' => null,
            'published_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
