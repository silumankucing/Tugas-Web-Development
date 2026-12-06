<?php

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_index_page_lists_blogs(): void
    {
        Blog::factory()->create(['title' => 'Strategi Belajar Laravel']);

        $response = $this->get(route('admin.blogs.index'));

        $response->assertOk();
        $response->assertSee('Strategi Belajar Laravel');
        $response->assertSee('Tambah Artikel');
    }

    public function test_create_and_edit_forms_render(): void
    {
        $category = Category::factory()->create(['name' => 'Tips & Tutorial']);
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'title' => 'Menyusun Struktur Folder Laravel',
        ]);

        $this->get(route('admin.blogs.create'))
            ->assertOk()
            ->assertSee('Tips &amp; Tutorial', false);

        $this->get(route('admin.blogs.edit', $blog))
            ->assertOk()
            ->assertSee('Menyusun Struktur Folder Laravel')
            ->assertSee('Hapus Artikel');
    }

    public function test_blog_can_be_stored_with_cover_image(): void
    {
        $category = Category::factory()->create();

        $response = $this->post(route('admin.blogs.store'), [
            'category_id' => $category->id,
            'title' => 'Mengenal Konsep MVC di Laravel',
            'content' => str_repeat('MVC memisahkan logika aplikasi menjadi model, view, dan controller. ', 3),
            'published_at' => now()->format('Y-m-d H:i'),
            'cover_image' => UploadedFile::fake()->image('sampul.jpg', 1200, 800),
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $response->assertSessionHas('success');

        $blog = Blog::query()->firstOrFail();

        $this->assertSame('Mengenal Konsep MVC di Laravel', $blog->title);
        $this->assertSame('mengenal-konsep-mvc-di-laravel', $blog->slug);
        $this->assertSame($category->id, $blog->category_id);
        $this->assertNotNull($blog->cover_image);
        Storage::disk('public')->assertExists($blog->cover_image);
    }

    public function test_store_validation_rejects_incomplete_data(): void
    {
        $response = $this->from(route('admin.blogs.create'))
            ->post(route('admin.blogs.store'), [
                'category_id' => '',
                'title' => '',
                'content' => 'terlalu pendek',
            ]);

        $response->assertRedirect(route('admin.blogs.create'));
        $response->assertSessionHasErrors(['category_id', 'title', 'content']);

        $this->assertSame(0, Blog::query()->count());
    }

    public function test_blog_can_be_updated_and_cover_replaced(): void
    {
        $category = Category::factory()->create();
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'title' => 'Judul Artikel Lama',
            'cover_image' => 'blogs/sampul-lama.jpg',
        ]);

        Storage::disk('public')->put('blogs/sampul-lama.jpg', 'konten-lama');

        $response = $this->put(route('admin.blogs.update', $blog), [
            'category_id' => $category->id,
            'title' => 'Judul Artikel Baru',
            'content' => str_repeat('Isi artikel yang sudah diperbarui melalui form pengelolaan. ', 3),
            'cover_image' => UploadedFile::fake()->image('sampul-baru.jpg', 1000, 700),
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $response->assertSessionHas('success');

        $blog->refresh();

        $this->assertSame('Judul Artikel Baru', $blog->title);
        $this->assertNotSame('blogs/sampul-lama.jpg', $blog->cover_image);
        Storage::disk('public')->assertMissing('blogs/sampul-lama.jpg');
        Storage::disk('public')->assertExists($blog->cover_image);
    }

    public function test_blog_can_be_deleted_with_cover_image(): void
    {
        $blog = Blog::factory()->create(['cover_image' => 'blogs/hapus.jpg']);

        Storage::disk('public')->put('blogs/hapus.jpg', 'konten');

        $response = $this->delete(route('admin.blogs.destroy', $blog));

        $response->assertRedirect(route('admin.blogs.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        Storage::disk('public')->assertMissing('blogs/hapus.jpg');
    }
}
