<?php

namespace Tests\Feature;

use App\Models\{Banner, Category, Event, Facility, HomeSection, Page, Post, Program, SiteSetting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampusSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function payload(array $changes = []): array
    {
        return array_replace([
            'title' => 'Informasi kegiatan kampus', 'slug' => 'informasi-kegiatan-kampus',
            'excerpt' => 'Informasi untuk pengujian.', 'body' => '## Informasi\nIsi berita.',
            'status' => 'draft', 'sort_order' => 0, 'is_visible' => 1,
        ], $changes);
    }

    public function test_all_public_pages_and_detail_pages_render(): void
    {
        foreach (['/', '/profil', '/program-studi', '/program-studi/sistem-informasi', '/fasilitas', '/berita', '/agenda', '/kontak', '/admin/login', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/')->assertSee('Universitas BSI Kampus Purwokerto')->assertSee('https://pmbubsi.id/')->assertDontSee('<h2>Berita Kampus</h2>', false);
        $this->get('/profil')->assertDontSee('Visi dan misi')->assertDontSee('Pimpinan kampus');
        $this->get('/berita')->assertSee('Belum ada berita.');
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Sepertinya kamu salah jalan.');
        $this->get('/register')->assertNotFound();
    }

    public function test_seeding_is_repeatable_and_never_creates_an_account(): void
    {
        $this->seed();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('programs', 2);
        $this->assertDatabaseCount('home_sections', 7);
        $page = Page::where('slug', 'sejarah')->firstOrFail();
        $page->update(['body' => 'Perubahan admin']);
        $this->seed();
        $this->assertSame('Perubahan admin', $page->fresh()->body);
    }

    public function test_admin_is_protected_and_login_logout_works(): void
    {
        foreach (['/admin', '/admin/konten/berita', '/admin/pengaturan'] as $url) $this->get($url)->assertRedirect('/admin/login');
        $user = User::factory()->create(['email' => 'admin@bsi.ac.id', 'password' => 'CampusPassword123']);
        $this->post('/admin/login', ['email' => 'ADMIN@bsi.ac.id', 'password' => 'CampusPassword123'])->assertRedirect('/admin/pengaturan');
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk();
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_failed_login_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) $this->post('/admin/login', ['email' => 'rate@bsi.ac.id', 'password' => 'invalid'])->assertSessionHasErrors('email');
        $response = $this->post('/admin/login', ['email' => 'rate@bsi.ac.id', 'password' => 'invalid']);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_all_admin_content_screens_render(): void
    {
        $this->actingAs($this->admin());
        foreach (\App\Support\ContentResources::all() as $key => $definition) {
            $this->get('/admin/konten/'.$key)->assertOk();
            if ($key !== 'beranda') $this->get('/admin/konten/'.$key.'/tambah')->assertOk();
            $item = $definition['model']::first();
            if ($item) $this->get('/admin/konten/'.$key.'/'.$item->id.'/edit')->assertOk();
        }
        $this->get('/admin/pengaturan')->assertOk();
        $this->get('/admin/konten/unknown')->assertNotFound();
    }

    public function test_news_create_publish_hide_and_delete_round_trip(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/konten/berita', $this->payload())->assertRedirect();
        $post = Post::where('slug', 'informasi-kegiatan-kampus')->firstOrFail();
        $this->get('/berita/'.$post->slug)->assertNotFound();
        $this->put('/admin/konten/berita/'.$post->id, $this->payload(['status' => 'published']))->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/berita/'.$post->slug)->assertOk()->assertSee('Informasi kegiatan kampus');
        $this->get('/')->assertSee('<h2>Berita Kampus</h2>', false);
        $this->get('/sitemap.xml')->assertSee('/berita/'.$post->slug);
        $this->put('/admin/konten/berita/'.$post->id, $this->payload(['status' => 'published', 'is_visible' => 0]))->assertSessionHasNoErrors();
        $this->get('/berita/'.$post->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/berita/'.$post->slug);
        $this->delete('/admin/konten/berita/'.$post->id)->assertRedirect();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_drafts_hidden_and_future_content_are_excluded_across_resources(): void
    {
        foreach ([Program::class => 'program-studi', Post::class => 'berita', Event::class => 'agenda'] as $model => $path) {
            foreach (['draft', 'hidden', 'future'] as $state) {
                $item = $model::create(['title' => 'Private content '.$state, 'slug' => 'private-'.$state, 'status' => $state === 'draft' ? 'draft' : 'published', 'is_visible' => $state !== 'hidden', 'published_at' => $state === 'future' ? now()->addDay() : now()]);
                $this->get('/'.$path.'/'.$item->slug)->assertNotFound();
                $this->get('/sitemap.xml')->assertDontSee('/'.$path.'/'.$item->slug);
            }
            $this->get('/'.$path)->assertDontSee('Private content');
        }
    }

    public function test_search_category_filters_and_pagination_work(): void
    {
        $category = Category::first();
        for ($i = 1; $i <= 11; $i++) Post::create($this->payload(['title' => 'Kegiatan nomor '.$i, 'slug' => 'kegiatan-'.$i, 'status' => 'published', 'category_id' => $i === 1 ? null : $category->id, 'published_at' => now(), 'sort_order' => $i]));
        $this->get('/berita')->assertOk()->assertSee('Kegiatan nomor 1')->assertDontSee('Kegiatan nomor 10');
        $this->get('/berita?page=2')->assertOk()->assertSee('Kegiatan nomor 10');
        $this->get('/berita?q=nomor+11')->assertOk()->assertSee('Kegiatan nomor 11')->assertDontSee('Kegiatan nomor 2');
        $this->get('/berita?kategori='.$category->id)->assertOk()->assertDontSee('Kegiatan nomor 1<', false)->assertSee('Kegiatan nomor 2');
        $this->get('/berita?q=tidak-ditemukan')->assertSee('Belum ada hasil yang cocok.');
        $this->get('/berita?q%5B%5D=invalid')->assertSessionHasErrors('q');
    }

    public function test_unique_slugs_and_unsafe_urls_are_rejected(): void
    {
        $this->actingAs($this->admin());
        Post::create($this->payload());
        $this->post('/admin/konten/berita', $this->payload())->assertSessionHasErrors('slug');
        $this->post('/admin/konten/berita', $this->payload(['slug' => '../unsafe']))->assertSessionHasErrors('slug');
        $this->post('/admin/konten/banner', $this->payload(['slug' => 'banner-test', 'link_url' => 'javascript:alert(1)']))->assertSessionHasErrors('link_url');
    }

    public function test_image_upload_replacement_removal_and_validation(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/admin/konten/berita', $this->payload(['image' => UploadedFile::fake()->image('campus.jpg')]))->assertSessionHasNoErrors();
        $post = Post::firstOrFail();
        $oldImage = $post->image_path;
        Storage::disk('public')->assertExists($oldImage);
        $this->put('/admin/konten/berita/'.$post->id, $this->payload(['image' => UploadedFile::fake()->image('replacement.png')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($oldImage);
        $newImage = $post->fresh()->image_path;
        Storage::disk('public')->assertExists($newImage);
        $this->put('/admin/konten/berita/'.$post->id, $this->payload(['remove_image' => 1]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($newImage);
        $this->assertNull($post->fresh()->image_path);
        $this->post('/admin/konten/berita', $this->payload(['slug' => 'invalid-image', 'image' => UploadedFile::fake()->create('script.svg', 10, 'image/svg+xml')]))->assertSessionHasErrors('image');
        $this->post('/admin/konten/berita', $this->payload(['slug' => 'large-image', 'image' => UploadedFile::fake()->image('large.jpg')->size(6000)]))->assertSessionHasErrors('image');
    }

    public function test_markdown_preview_and_public_body_strip_unsafe_html(): void
    {
        $this->actingAs($this->admin());
        $body = "## Judul aman\n\n<script>alert('xss')</script>\n\n[tautan](javascript:alert(1))";
        $response = $this->postJson('/admin/preview', ['body' => $body])->assertOk();
        $this->assertStringContainsString('<h2>Judul aman</h2>', $response->json('html'));
        $this->assertStringNotContainsString('<script>', $response->json('html'));
        $this->assertStringNotContainsString('href="javascript:', $response->json('html'));
        Post::create($this->payload(['status' => 'published', 'body' => $body]));
        $this->get('/berita/informasi-kegiatan-kampus')->assertOk()->assertDontSee('<script>', false)->assertSee('<h2>Judul aman</h2>', false);
    }

    public function test_home_order_and_visibility_are_editable_but_template_keys_are_fixed(): void
    {
        $this->actingAs($this->admin());
        $section = HomeSection::where('slug', 'programs')->firstOrFail();
        $this->put('/admin/konten/beranda/'.$section->id, $this->payload(['title' => 'Program pilihan kami', 'slug' => 'changed-key', 'status' => 'published', 'sort_order' => 0]))->assertSessionHasNoErrors();
        $this->assertSame('programs', $section->fresh()->slug);
        $this->get('/')->assertSeeInOrder(['Program pilihan kami', '<h2>Profil Kampus</h2>'], false);
        $section->update(['is_visible' => false]);
        $this->get('/')->assertDontSee('Program pilihan kami');
        $this->delete('/admin/konten/beranda/'.$section->id)->assertForbidden();
        $this->get('/admin/konten/beranda/tambah')->assertNotFound();
    }

    public function test_settings_round_trip_changes_public_links_and_validates_whatsapp(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $data = SiteSetting::first()->only(['site_name', 'short_name', 'description', 'address', 'email', 'phone', 'whatsapp', 'map_url', 'pmb_url']);
        $data['pmb_url'] = 'https://pmbubsi.id/informasi';
        $data['logo'] = UploadedFile::fake()->image('logo.png');
        $this->put('/admin/pengaturan', $data)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('https://pmbubsi.id/informasi');
        Storage::disk('public')->assertExists(SiteSetting::first()->logo_path);
        unset($data['logo']);
        $this->put('/admin/pengaturan', array_replace($data, ['whatsapp' => '0822 6000 0851']))->assertSessionHasErrors('whatsapp');
    }

    public function test_agenda_requires_valid_dates_and_renders_local_time(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/konten/agenda', $this->payload(['starts_at' => '2026-11-02T10:00', 'ends_at' => '2026-11-01T09:00', 'location' => 'Kampus']))->assertSessionHasErrors('ends_at');
        $this->post('/admin/konten/agenda', $this->payload(['status' => 'published', 'starts_at' => '2026-11-02T10:00', 'ends_at' => '2026-11-02T12:00', 'location' => 'Kampus']))->assertSessionHasNoErrors();
        $this->get('/agenda/informasi-kegiatan-kampus')->assertOk()->assertSee('10:00')->assertSee('WIB');
    }

    public function test_category_delete_preserves_news_and_admin_creation_is_interactive(): void
    {
        $this->actingAs($this->admin());
        $category = Category::first();
        $post = Post::create($this->payload(['category_id' => $category->id]));
        $this->delete('/admin/konten/kategori/'.$category->id)->assertRedirect();
        $this->assertNull($post->fresh()->category_id);
        $this->artisan('admin:create')->expectsQuestion('Nama admin', 'Admin Kampus')->expectsQuestion('Email admin', 'newadmin@bsi.ac.id')->expectsQuestion('Kata sandi (minimal 12 karakter, huruf dan angka)', 'NewCampus12345')->expectsQuestion('Ulangi kata sandi', 'NewCampus12345')->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'newadmin@bsi.ac.id']);
    }
}
