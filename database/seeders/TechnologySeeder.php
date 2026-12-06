<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = [
            ['name' => 'Laravel', 'color' => '#F05340'],
            ['name' => 'PHP', 'color' => '#777BB4'],
            ['name' => 'MySQL', 'color' => '#00758F'],
            ['name' => 'Tailwind CSS', 'color' => '#0EA5E9'],
            ['name' => 'JavaScript', 'color' => '#F7DF1E'],
            ['name' => 'Alpine.js', 'color' => '#8BC0D0'],
            ['name' => 'Vue.js', 'color' => '#41B883'],
            ['name' => 'Figma', 'color' => '#F24E1E'],
            ['name' => 'REST API', 'color' => '#6366F1'],
            ['name' => 'Docker', 'color' => '#2496ED'],
        ];

        foreach ($technologies as $technology) {
            Technology::firstOrCreate(
                ['name' => $technology['name']],
                ['color' => $technology['color']]
            );
        }
    }
}
