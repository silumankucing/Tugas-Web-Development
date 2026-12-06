<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_lists_blogs(): void
    {
        $category = Category::factory()->create(['name' => 'Web Development']);
        Blog::factory()->create([
            'category_id' => $category->id,
            'title' => 'Memahami Relasi Database di Laravel',
        ]);

        $response = $this->get(route('blog.index'));

        $response->assertOk();
        $response->assertSee('Memahami Relasi Database di Laravel');
        $response->assertSee('Web Development');
    }

    public function test_search_filters_blogs(): void
    {
        $category = Category::factory()->create(['name' => 'UI/UX Design']);

        Blog::factory()->create([
            'category_id' => $category->id,
            'title' => 'Prinsip Dasar Desain Antarmuka',
            'content' => str_repeat('Antarmuka yang baik memudahkan pengguna memahami alur aplikasi. ', 4),
        ]);

        Blog::factory()->create([
            'title' => 'Optimasi Query MySQL',
            'content' => str_repeat('Query yang lambat dapat dipercepat dengan indeks yang tepat. ', 4),
        ]);

        $response = $this->get(route('blog.index', ['search' => 'Antarmuka']));

        $response->assertOk();
        $response->assertSee('Prinsip Dasar Desain Antarmuka');
        $response->assertDontSee('Optimasi Query MySQL');
        $this->assertSame(1, $response->viewData('blogs')->total());
    }

    public function test_pagination_limits_six_items_per_page(): void
    {
        Blog::factory()->count(8)->create();

        $response = $this->get(route('blog.index'));

        $response->assertOk();
        $this->assertCount(6, $response->viewData('blogs'));
        $this->assertSame(8, $response->viewData('blogs')->total());
    }

    public function test_detail_page_shows_content(): void
    {
        $blog = Blog::factory()->create([
            'title' => 'Tips Menulis Kode yang Mudah Dibaca',
            'content' => str_repeat('Menulis kode yang mudah dibaca membantu anggota tim lain. ', 3),
        ]);

        $response = $this->get(route('blog.show', $blog));

        $response->assertOk();
        $response->assertSee('Tips Menulis Kode yang Mudah Dibaca');
        $response->assertSee('Menulis kode yang mudah dibaca membantu anggota tim lain.');
        $response->assertDontSee('komentar');
    }

    public function test_related_blogs_share_the_same_category(): void
    {
        $category = Category::factory()->create();
        $blog = Blog::factory()->create(['category_id' => $category->id]);

        $sameCategory = Blog::factory()->create(['category_id' => $category->id]);
        Blog::factory()->create();

        $response = $this->get(route('blog.show', $blog));

        $response->assertOk();
        $related = $response->viewData('related');

        $this->assertTrue($related->contains($sameCategory));
        $this->assertFalse($related->contains($blog));
    }

    public function test_detail_page_returns_404_for_unknown_slug(): void
    {
        $this->get('/blog/slug-tidak-ada')->assertNotFound();
    }
}
