<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'description' => 'Pembahasan seputar pengembangan website, mulai dari HTML, CSS, JavaScript, hingga framework Laravel.',
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'Catatan tentang perancangan antarmuka, riset pengguna, dan praktik terbaik desain pengalaman pengguna.',
            ],
            [
                'name' => 'Database & Backend',
                'description' => 'Artikel tentang perancangan database, query, relasi antartabel, dan logika backend aplikasi.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
