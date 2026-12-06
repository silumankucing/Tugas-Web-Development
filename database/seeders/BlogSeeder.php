<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id');

        if ($categoryIds->isEmpty()) {
            $this->command?->warn('CategorySeeder harus dijalankan lebih dulu.');

            return;
        }

        Blog::factory()
            ->count(25)
            ->create([
                'category_id' => fn () => $categoryIds->random(),
            ]);
    }
}
