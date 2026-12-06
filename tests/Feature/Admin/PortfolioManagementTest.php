<?php

namespace Tests\Feature\Admin;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_index_page_lists_portfolios(): void
    {
        Portfolio::factory()->create(['title' => 'Aplikasi Absensi Karyawan']);

        $response = $this->get(route('admin.portfolios.index'));

        $response->assertOk();
        $response->assertSee('Aplikasi Absensi Karyawan');
        $response->assertSee('Tambah Portofolio');
    }

    public function test_create_and_edit_forms_render(): void
    {
        $technology = Technology::factory()->create(['name' => 'Laravel']);
        $portfolio = Portfolio::factory()->create(['title' => 'Landing Page Produk']);
        $portfolio->technologies()->attach($technology);

        $this->get(route('admin.portfolios.create'))
            ->assertOk()
            ->assertSee('Laravel');

        $this->get(route('admin.portfolios.edit', $portfolio))
            ->assertOk()
            ->assertSee('Landing Page Produk')
            ->assertSee('Hapus Portofolio');
    }

    public function test_portfolio_can_be_stored_with_image(): void
    {
        $technology = Technology::factory()->create();

        $response = $this->post(route('admin.portfolios.store'), [
            'title' => 'Aplikasi Reservasi Hotel',
            'description' => str_repeat('Aplikasi pemesanan kamar hotel dengan kalender dan pembayaran. ', 2),
            'published_at' => now()->format('Y-m-d H:i'),
            'technologies' => [$technology->id],
            'image' => UploadedFile::fake()->image('portofolio.jpg', 1200, 800),
        ]);

        $response->assertRedirect(route('admin.portfolios.index'));
        $response->assertSessionHas('success');

        $portfolio = Portfolio::query()->firstOrFail();

        $this->assertSame('Aplikasi Reservasi Hotel', $portfolio->title);
        $this->assertSame('aplikasi-reservasi-hotel', $portfolio->slug);
        $this->assertNotNull($portfolio->image);
        Storage::disk('public')->assertExists($portfolio->image);
        $this->assertTrue($portfolio->technologies->contains($technology));
    }

    public function test_store_validation_rejects_incomplete_data(): void
    {
        $response = $this->from(route('admin.portfolios.create'))
            ->post(route('admin.portfolios.store'), [
                'title' => '',
                'description' => 'terlalu pendek',
                'technologies' => [],
                'image' => UploadedFile::fake()->create('dokumen.pdf', 120, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.portfolios.create'));
        $response->assertSessionHasErrors(['title', 'description', 'technologies', 'image']);

        $this->assertSame(0, Portfolio::query()->count());
    }

    public function test_portfolio_can_be_updated_and_image_replaced(): void
    {
        $technology = Technology::factory()->create();
        $portfolio = Portfolio::factory()->create([
            'title' => 'Judul Lama',
            'image' => 'portfolios/gambar-lama.jpg',
        ]);
        $portfolio->technologies()->attach($technology);

        Storage::disk('public')->put('portfolios/gambar-lama.jpg', 'konten-lama');

        $response = $this->put(route('admin.portfolios.update', $portfolio), [
            'title' => 'Judul Baru Portofolio',
            'description' => str_repeat('Deskripsi baru untuk portofolio yang diperbarui. ', 2),
            'technologies' => [$technology->id],
            'image' => UploadedFile::fake()->image('gambar-baru.png', 1000, 700),
        ]);

        $response->assertRedirect(route('admin.portfolios.index'));
        $response->assertSessionHas('success');

        $portfolio->refresh();

        $this->assertSame('Judul Baru Portofolio', $portfolio->title);
        $this->assertNotSame('portfolios/gambar-lama.jpg', $portfolio->image);
        Storage::disk('public')->assertMissing('portfolios/gambar-lama.jpg');
        Storage::disk('public')->assertExists($portfolio->image);
    }

    public function test_update_without_image_keeps_previous_file(): void
    {
        $technology = Technology::factory()->create();
        $portfolio = Portfolio::factory()->create([
            'title' => 'Portofolio Tetap',
            'image' => 'portfolios/tetap.jpg',
        ]);
        $portfolio->technologies()->attach($technology);

        Storage::disk('public')->put('portfolios/tetap.jpg', 'konten');

        $this->put(route('admin.portfolios.update', $portfolio), [
            'title' => 'Portofolio Tetap Diperbarui',
            'description' => str_repeat('Deskripsi portofolio diperbarui tanpa mengganti gambar. ', 2),
            'technologies' => [$technology->id],
        ])->assertRedirect(route('admin.portfolios.index'));

        $portfolio->refresh();

        $this->assertSame('portfolios/tetap.jpg', $portfolio->image);
        Storage::disk('public')->assertExists('portfolios/tetap.jpg');
    }

    public function test_portfolio_can_be_deleted_with_its_image(): void
    {
        $technology = Technology::factory()->create();
        $portfolio = Portfolio::factory()->create(['image' => 'portfolios/hapus.jpg']);
        $portfolio->technologies()->attach($technology);

        Storage::disk('public')->put('portfolios/hapus.jpg', 'konten');

        $response = $this->delete(route('admin.portfolios.destroy', $portfolio));

        $response->assertRedirect(route('admin.portfolios.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
        $this->assertDatabaseMissing('portfolio_technologies', ['portfolio_id' => $portfolio->id]);
        Storage::disk('public')->assertMissing('portfolios/hapus.jpg');
    }
}
