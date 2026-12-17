<?php

namespace Tests\Feature;

use App\Models\{Program, Registration, SiteSetting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_registration_entry_points_and_published_program_options(): void
    {
        Program::where('slug', 'teknologi-komputer')->update(['status' => 'draft']);

        $this->get('/')->assertSee('href="'.route('registration.create').'"', false);
        $this->get('/program-studi')->assertSee('<h1>Program Studi</h1>', false);
        $this->get('/program-studi/sistem-informasi')->assertSee(route('registration.create', ['program' => 'sistem-informasi']));
        $this->get('/pendaftaran?program=sistem-informasi')->assertOk()
            ->assertSee('value="sistem-informasi" selected', false)
            ->assertDontSee('value="teknologi-komputer"', false)
            ->assertSee('https://pmbubsi.id/');
    }

    public function test_submission_saves_before_redirecting_and_admin_can_read_it(): void
    {
        SiteSetting::firstOrFail()->update(['whatsapp' => '6281122334455']);

        $response = $this->post('/pendaftaran', $this->submission())->assertStatus(303);
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6281122334455?text=', $location);
        $this->assertStringContainsString('Mohon informasi langkah selanjutnya', rawurldecode($location));
        $this->assertStringNotContainsString('Siswa Uji', rawurldecode($location));

        $this->assertDatabaseHas('registrations', [
            'name' => 'Siswa Uji',
            'whatsapp' => '6281234567890',
            'school' => 'SMK Uji',
            'program_name' => 'Sistem Informasi (D3)',
        ]);
        $this->assertNotNull(Registration::firstOrFail()->consented_at);

        $this->get('/admin/pendaftar')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/admin/pendaftar')->assertOk()
            ->assertSee('Siswa Uji')
            ->assertSee('SMK Uji')
            ->assertSee('Sistem Informasi (D3)')
            ->assertSee('https://wa.me/6281234567890')
            ->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_invalid_submissions_do_not_create_records(): void
    {
        Program::where('slug', 'sistem-informasi')->update(['is_visible' => false]);

        $this->from('/pendaftaran')->post('/pendaftaran', $this->submission([
            'name' => '',
            'whatsapp' => '081234abcd',
            'consent' => '0',
        ]))->assertRedirect('/pendaftaran')->assertSessionHasErrors(['name', 'whatsapp', 'consent']);

        $this->from('/pendaftaran')->post('/pendaftaran', $this->submission())
            ->assertRedirect('/pendaftaran')->assertSessionHasErrors('program');

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_empty_optional_fields_and_submission_retries(): void
    {
        $data = $this->submission(['whatsapp' => '+62 812-3456-7890', 'school' => null, 'program' => null]);

        $this->post('/pendaftaran', $data)->assertStatus(303);
        $this->post('/pendaftaran', $data)->assertStatus(303);

        $this->assertDatabaseCount('registrations', 1);
        $this->assertDatabaseHas('registrations', ['whatsapp' => '6281234567890', 'school' => null, 'program_name' => null]);
    }

    private function submission(array $overrides = []): array
    {
        return array_replace([
            'submission_key' => (string) Str::uuid(),
            'name' => 'Siswa Uji',
            'whatsapp' => '0812 3456-7890',
            'school' => 'SMK Uji',
            'program' => 'sistem-informasi',
            'consent' => '1',
        ], $overrides);
    }
}
