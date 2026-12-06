<?php

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_summary_counts(): void
    {
        $technology = Technology::factory()->create();
        $portfolio = Portfolio::factory()->create(['title' => 'Website Profil Sekolah']);
        $portfolio->technologies()->attach($technology);

        $blog = Blog::factory()->create(['title' => 'Belajar Dasar Laravel']);

        $response = $this->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Website Profil Sekolah');
        $response->assertSee('Belajar Dasar Laravel');
        $response->assertSee('Panel Kelola');

        $counts = $response->viewData('counts');

        $this->assertSame(1, $counts['portfolios']);
        $this->assertSame(1, $counts['blogs']);
        $this->assertSame(1, $counts['technologies']);
    }

    public function test_dashboard_works_with_empty_database(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Belum ada data portofolio.');
    }
}
