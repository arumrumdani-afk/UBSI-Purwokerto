<?php

namespace Tests\Feature;

use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyFinderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_finder_opens_the_selected_public_program_or_all_programs(): void
    {
        $this->get('/')->assertOk()->assertSee('Cari program studi')->assertSee('Sistem Informasi (D3)');
        $this->get('/jelajahi-studi?program=sistem-informasi&intent=explore')->assertRedirect('/program-studi/sistem-informasi');
        $this->get('/jelajahi-studi?intent=explore')->assertRedirect('/program-studi');
    }

    public function test_admission_opens_the_registration_form_and_keeps_the_program_selection(): void
    {
        $this->get('/jelajahi-studi?program=teknologi-komputer&intent=admission')->assertRedirect('/pendaftaran?program=teknologi-komputer');
        $this->get('/jelajahi-studi?intent=admission')->assertRedirect('/pendaftaran');
    }

    public function test_non_public_programs_and_invalid_inputs_are_rejected(): void
    {
        foreach (['draft', 'hidden', 'scheduled'] as $state) {
            Program::create(['title' => 'Program '.$state, 'slug' => 'program-'.$state, 'status' => $state === 'draft' ? 'draft' : 'published', 'is_visible' => $state !== 'hidden', 'published_at' => $state === 'scheduled' ? now()->addDay() : now()]);
            $this->get('/jelajahi-studi?program=program-'.$state.'&intent=explore')->assertNotFound();
            $this->get('/')->assertDontSee('value="program-'.$state.'"', false);
        }
        $this->get('/jelajahi-studi?program=unknown&intent=explore')->assertNotFound();
        $this->getJson('/jelajahi-studi?intent=unsafe')->assertUnprocessable()->assertJsonValidationErrors('intent');
        $this->getJson('/jelajahi-studi?program[]=invalid&intent=explore')->assertUnprocessable()->assertJsonValidationErrors('program');
    }
}
