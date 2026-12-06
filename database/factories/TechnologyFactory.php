<?php

namespace Database\Factories;

use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;

class TechnologyFactory extends Factory
{
    protected array $technologies = [
        'Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'JavaScript', 'Alpine.js',
        'Vue.js', 'React', 'Node.js', 'Figma', 'Docker', 'REST API',
        'Git', 'Bootstrap', 'Livewire', 'Inertia.js', 'PostgreSQL', 'Redis',
        'TypeScript', 'Vite', 'Framer Motion', 'Sass', 'Jest', 'GitHub Actions',
        'Cloudflare', 'Nginx', 'Linux', 'Figma Tokens', 'Sketch', 'Adobe XD',
    ];

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement($this->technologies),
            'color' => fake()->randomElement([
                '#6366F1', '#0EA5E9', '#10B981', '#F59E0B',
                '#EF4444', '#8B5CF6', '#14B8A6', '#EC4899',
            ]),
        ];
    }
}
