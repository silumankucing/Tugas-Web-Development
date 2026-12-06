<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_lists_portfolios(): void
    {
        $technology = Technology::factory()->create(['name' => 'Laravel']);
        $portfolio = Portfolio::factory()->create(['title' => 'Aplikasi Kasir Laravel']);
        $portfolio->technologies()->attach($technology);

        $response = $this->get(route('portfolios.index'));

        $response->assertOk();
        $response->assertSee('Aplikasi Kasir Laravel');
        $response->assertSee('Laravel');
    }

    public function test_search_filters_portfolios(): void
    {
        $laravel = Technology::factory()->create(['name' => 'Laravel']);

        $match = Portfolio::factory()->create([
            'title' => 'Sistem Informasi Akademik',
            'description' => 'Dibangun menggunakan Laravel dan MySQL untuk kebutuhan kampus.',
        ]);
        $match->technologies()->attach($laravel);

        Portfolio::factory()->create([
            'title' => 'Desain Ulang Aplikasi Mobile',
            'description' => 'Eksplorasi antarmuka aplikasi mobile dengan pendekatan human centered design.',
        ]);

        $response = $this->get(route('portfolios.index', ['search' => 'Laravel']));

        $response->assertOk();
        $response->assertSee('Sistem Informasi Akademik');
        $response->assertDontSee('Desain Ulang Aplikasi Mobile');
        $this->assertSame('Laravel', $response->viewData('search'));
        $this->assertSame(1, $response->viewData('portfolios')->total());
    }

    public function test_sorting_by_title_ascending(): void
    {
        Portfolio::factory()->create(['title' => 'Zebra Dashboard']);
        Portfolio::factory()->create(['title' => 'Alpha Landing Page']);

        $response = $this->get(route('portfolios.index', ['sort' => 'title_asc']));

        $response->assertOk();
        $response->assertSeeInOrder(['Alpha Landing Page', 'Zebra Dashboard']);
        $this->assertSame('title_asc', $response->viewData('sort'));
    }

    public function test_invalid_sort_falls_back_to_newest(): void
    {
        Portfolio::factory()->count(2)->create();

        $response = $this->get(route('portfolios.index', ['sort' => 'tidak-ada']));

        $response->assertOk();
        $this->assertSame('newest', $response->viewData('sort'));
    }

    public function test_pagination_limits_six_items_per_page(): void
    {
        Portfolio::factory()->count(9)->create();

        $firstPage = $this->get(route('portfolios.index'));

        $firstPage->assertOk();
        $this->assertCount(6, $firstPage->viewData('portfolios'));
        $this->assertSame(9, $firstPage->viewData('portfolios')->total());

        $secondPage = $this->get(route('portfolios.index', ['page' => 2]));

        $secondPage->assertOk();
        $this->assertCount(3, $secondPage->viewData('portfolios'));
    }

    public function test_detail_page_uses_slug(): void
    {
        $portfolio = Portfolio::factory()->create([
            'title' => 'Aplikasi Manajemen Inventori',
            'description' => 'Aplikasi pencatatan stok barang dengan laporan dan pencarian cepat.',
        ]);

        $response = $this->get(route('portfolios.show', $portfolio));

        $response->assertOk();
        $response->assertSee('Aplikasi Manajemen Inventori');
        $this->assertSame('aplikasi-manajemen-inventori', $portfolio->slug);
        $this->assertStringContainsString($portfolio->slug, route('portfolios.show', $portfolio));
    }

    public function test_detail_page_returns_404_for_unknown_slug(): void
    {
        $this->get('/portofolio/slug-tidak-ada')->assertNotFound();
    }

    public function test_detail_page_does_not_show_technology_section(): void
    {
        $technology = Technology::factory()->create(['name' => 'Blender']);
        $portfolio = Portfolio::factory()->create(['title' => 'Model 3D Aset Produk']);
        $portfolio->technologies()->attach($technology);

        $response = $this->get(route('portfolios.show', $portfolio));

        $response->assertOk();
        $response->assertSee('Model 3D Aset Produk');
        $response->assertDontSee('Teknologi yang digunakan');
        $response->assertDontSee('Blender');
    }

    public function test_detail_page_encodes_spaces_in_image_path(): void
    {
        $portfolio = Portfolio::factory()->create([
            'title' => 'Model 3D Aset Produk',
            'image' => 'portfolios/3D MODELING/model3d_1.jpg',
        ]);

        $response = $this->get(route('portfolios.show', $portfolio));

        $response->assertOk();
        $response->assertSee('portfolios/3D%20MODELING/model3d_1.jpg', false);
    }
}
