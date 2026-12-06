<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BlogFactory extends Factory
{
    protected array $titles = [
        'Memahami Konsep MVC di Laravel',
        'Tips Menulis Kode yang Mudah Dibaca',
        'Mengenal Relasi Database Satu ke Banyak',
        'Panduan Dasar CSS Grid untuk Pemula',
        'Cara Menjaga Konsistensi Desain Antarmuka',
        'Strategi Belajar Laravel untuk Mahasiswa',
        'Mengapa Aksesibilitas Web Penting',
        'Optimasi Query MySQL yang Sering Terlupakan',
        'Membangun Komponen Blade yang Reusable',
        'Riset Pengguna Sederhana Sebelum Mendesain',
        'Menyusun Struktur Folder Proyek Laravel',
        'Validasi Formulir tanpa Menyulitkan Pengguna',
        'Perbedaan Session dan Cache di Laravel',
        'Prinsip Desain Mobile First',
        'Menulis Pesan Kesalahan yang Membantu',
        'Menggunakan Git untuk Kerja Tim',
        'Tips Memilih Tipografi untuk Website',
        'Menangani Unggahan Gambar dengan Aman',
        'Refaktor Kode: Kapan Harus Berhenti',
        'Membuat Pagination yang Ramah Pengguna',
        'Catatan tentang Testing di Laravel',
        'Merancang Navigasi Website Portofolio',
        'Mengatur Prioritas Fitur dengan Efektif',
        'Pelajaran dari Proyek Pertama Saya',
        'Mengenal Pola Desain Repository',
        'Cara Membaca Dokumentasi Teknis',
        'Menjaga Performa Halaman tetap Ringan',
        'Membuat Dark Mode yang Nyaman Dibaca',
        'Persiapan Magang Bidang Web Development',
        'Evaluasi Diri Setelah Menyelesaikan Proyek',
    ];

    protected array $sentences = [
        'Topik ini sering muncul saat membangun aplikasi skala kecil maupun besar.',
        'Langkah pertama adalah memahami masalah yang ingin diselesaikan.',
        'Setelah itu, kebutuhan pengguna dituangkan menjadi daftar fitur yang jelas.',
        'Struktur kode yang rapi memudahkan anggota tim lain membaca pekerjaan kita.',
        'Setiap keputusan teknis sebaiknya disertai alasan yang bisa dijelaskan.',
        'Pengujian sederhana dapat mencegah kesalahan yang terulang di kemudian hari.',
        'Dokumentasi yang baik menghemat waktu saat aplikasi perlu dirawat.',
        'Performa bukan hanya soal kecepatan, tetapi juga kenyamanan pengguna.',
        'Aksesibilitas memastikan semua orang dapat menggunakan produk kita.',
        'Desain yang baik terasa sederhana meskipun proses di belakangnya rumit.',
        'Konsistensi warna, tipografi, dan jarak membuat antarmuka terasa tenang.',
        'Kesalahan yang ditangani dengan baik akan memberi informasi yang berguna.',
        'Refaktor dilakukan sedikit demi sedikit agar risiko tetap kecil.',
        'Penggunaan pustaka tambahan sebaiknya disesuaikan dengan kebutuhan nyata.',
        'Kolaborasi berjalan lancar ketika komunikasi dan pembagian tugas jelas.',
        'Belajar dari proyek nyata memberi pemahaman yang lebih mendalam.',
        'Evaluasi setelah rilis membantu menentukan prioritas perbaikan berikutnya.',
        'Menjaga kesederhanaan adalah salah satu bentuk kualitas perangkat lunak.',
    ];

    public function definition(): array
    {
        $paragraphs = array_chunk(fake()->randomElements($this->sentences, 8), 2);

        $content = implode("\n\n", array_map(
            fn (array $chunk): string => implode(' ', $chunk),
            $paragraphs
        ));

        return [
            'category_id' => Category::factory(),
            'title' => fake()->unique()->randomElement($this->titles),
            'content' => $content,
            'cover_image' => null,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
