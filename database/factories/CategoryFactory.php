<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    /**
     * Nama kategori yang dipakai bergantian sebagai dasar pembuatan data uji.
     *
     * @var array<int, string>
     */
    protected array $names = [
        'Web Development',
        'UI/UX Design',
        'Database & Backend',
        'Tips & Tutorial',
        'Karier Teknologi',
        'Open Source',
        'Frontend Engineering',
        'Mobile Development',
        'DevOps & Cloud',
        'Keamanan Aplikasi',
        'Produktivitas Developer',
        'Catatan Belajar',
        'Review Tools',
        'Desain Grafis',
        'Testing & Quality',
        'Manajemen Proyek',
        'Pengalaman Kerja',
        'Tren Teknologi',
        'Aksesibilitas Web',
        'Performa Website',
        'Dokumentasi Teknis',
        'Kolaborasi Tim',
        'Cerita Proyek',
        'Opini & Refleksi',
    ];

    public function definition(): array
    {
        return [
            'name' => $this->uniqueName(fake()->randomElement($this->names)),
            'description' => Str::ucfirst(fake()->sentence(12)),
        ];
    }

    /**
     * Pastikan nama kategori belum dipakai, termasuk oleh data yang dibuat
     * manual di dalam test dengan nama yang sama.
     */
    protected function uniqueName(string $base): string
    {
        $name = $base;
        $suffix = 2;

        while (Category::query()->where('name', $name)->exists()) {
            $name = $base.' '.$suffix;
            $suffix++;
        }

        return $name;
    }
}
