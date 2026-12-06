<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Portofolio mengikuti isi folder gambar di storage/app/public/portfolios.
     *
     * Semua gambar adalah tangkapan layar aplikasi pemodelan 3D di tablet:
     * proyek drone FPV "Fermion" 5 inch X-Frame, sebuah robot beroda enam
     * dengan lengan gripper, dan pesawat fixed-wing yang dilihat lewat AR/VR.
     *
     * @var array<int, array<string, mixed>>
     */
    protected array $portfolios = [
        [
            'title' => 'Pemodelan 3D Drone FPV Fermion',
            'slug' => 'pemodelan-3d-drone-fpv-fermion',
            'description' => "Pemodelan frame drone FPV 5 inch X-Frame bernama Fermion di aplikasi CAD tablet, mulai dari bidang kerja grid kosong sampai rangka lengkap dengan arm, motor, dan propeller.\n\nAlat bantu seperti exact transform, mirror, duplicate, extrude, combine, dan subdivide dipakai untuk membentuk geometri frame secara presisi, lalu tiap bagian dirapikan lewat object rename dan group agar mudah disunting.",
            'image' => 'portfolios/3D MODELING/model3d_3.jpg',
            'published_at' => '2026-05-18 09:00:00',
        ],
        [
            'title' => 'Augmented Reality Model Drone dan Robot',
            'slug' => 'augmented-reality-model-drone-dan-robot',
            'description' => "Model 3D ditempatkan ke dunia nyata lewat kamera tablet: drone FPV diposisikan di atas meja, sementara robot beroda enam dengan lengan gripper dan kamera diletakkan di lantai ruangan.\n\nPanel Lighting dipakai untuk mengatur arah dan intensitas cahaya (sumbu x, y, z, plus brightness) supaya model terlihat menyatu dengan permukaan dan bayangan ruangan sebelum hasilnya di-apply.",
            'image' => 'portfolios/AR/ar_1.jpg',
            'published_at' => '2026-03-10 09:00:00',
        ],
        [
            'title' => 'Render 3D FPV Fermion 5 Inch X-Frame',
            'slug' => 'render-3d-fpv-fermion-5-inch-x-frame',
            'description' => "Proses render drone FPV Fermion dimulai dari tampilan clay putih untuk memeriksa bentuk, proporsi, dan posisi motor, lalu dilanjutkan versi berwarna dengan propeller teal, baterai oranye, badan biru, dan frame abu-abu.\n\nPanel Material Preset menyediakan beberapa contoh material (metalik, hitam doff, tembaga, sampai merah) yang bisa dicoba lebih dulu, lalu diubah lewat Material Edit sebelum warna akhir di-apply.",
            'image' => 'portfolios/RENDER3D/render_2.jpg',
            'published_at' => '2026-01-22 09:00:00',
        ],
        [
            'title' => 'Virtual Reality Viewer Model 3D',
            'slug' => 'virtual-reality-viewer-model-3d',
            'description' => "Mode VR menampilkan model sebagai tampilan stereo kiri-kanan di atas lingkungan kotak-kotak, sehingga model bisa diamati seperti sedang memakai headset: bagian atas, sisi sayap, sampai posisi propeller.\n\nDipakai untuk mengecek drone FPV dan pesawat fixed-wing dari sudut pandang pengguna, memastikan tidak ada bagian yang tertinggal sebelum model dinyatakan final.",
            'image' => 'portfolios/VR/vr_3.jpg',
            'published_at' => '2025-11-08 09:00:00',
        ],
    ];

    public function run(): void
    {
        foreach ($this->portfolios as $portfolio) {
            Portfolio::query()->updateOrCreate(
                ['slug' => $portfolio['slug']],
                $portfolio
            );
        }

        $this->command?->info(count($this->portfolios).' portofolio disiapkan.');
    }
}
