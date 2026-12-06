<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_brand_information(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('site.name'));
        $response->assertSee(config('site.role'));
        $response->assertSee('biodata-name', false);
        $response->assertSee(config('site.bio'));
        $response->assertSee('<p class="biodata-text">'.config('site.bio').'</p>', false);
        $response->assertDontSee('<p class="eyebrow">Biodata</p>', false);
        $response->assertSee(
            '<meta name="description" content="'.config('site.bio').'"',
            false
        );
    }

    public function test_home_page_shows_latest_three_records(): void
    {
        $technologies = Technology::factory()->count(2)->create();

        $portfolios = Portfolio::factory()->count(5)->create();

        $portfolios->each(
            fn (Portfolio $portfolio) => $portfolio->technologies()->sync($technologies->modelKeys())
        );

        Blog::factory()->count(5)->create();

        $response = $this->get('/');

        $response->assertOk();
        $this->assertCount(3, $response->viewData('portfolios'));
        $this->assertCount(3, $response->viewData('blogs'));
        $this->assertSame(5, $response->viewData('stats')['portfolios']);
        $this->assertSame(5, $response->viewData('stats')['blogs']);
        $this->assertSame(2, $response->viewData('stats')['technologies']);
    }

    public function test_home_page_works_with_empty_database(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertCount(0, $response->viewData('portfolios'));
        $this->assertCount(0, $response->viewData('blogs'));
    }

    public function test_unknown_page_returns_custom_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }
}
