<?php

namespace App\Http\Controllers;

use App\Models\{Program, Registration, SiteSetting};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function create(Request $request)
    {
        $selection = $request->validate(['program' => 'nullable|string|max:200']);

        return response()->view('site.registration', [
            'title' => 'Pendaftaran Mahasiswa Baru',
            'programs' => Program::published()->ordered()->get(['slug', 'title', 'degree']),
            'selectedProgram' => $selection['program'] ?? null,
            'submissionKey' => (string) Str::uuid(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(Request $request)
    {
        $number = $request->input('whatsapp');
        if (is_string($number) && strlen($number) <= 40 && preg_match('/^\+?[0-9() .-]+$/D', $number)) {
            $digits = preg_replace('/\D/', '', $number);
            $request->merge(['whatsapp' => str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits]);
        }

        $data = $request->validate([
            'submission_key' => 'required|uuid',
            'name' => 'required|string|max:120',
            'whatsapp' => ['required', 'string', 'regex:/^628[1-9][0-9]{7,11}$/D'],
            'school' => 'nullable|string|max:150',
            'program' => 'nullable|string|max:200',
            'consent' => 'accepted',
        ], [
            'submission_key.required' => 'Muat ulang formulir lalu coba lagi.',
            'submission_key.uuid' => 'Muat ulang formulir lalu coba lagi.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Masukkan nomor WhatsApp Indonesia yang valid, misalnya 081234567890.',
            'school.max' => 'Nama sekolah maksimal 150 karakter.',
            'consent.accepted' => 'Centang persetujuan agar tim kampus dapat menindaklanjuti pendaftaran.',
        ]);

        $campus = SiteSetting::firstOrFail();

        if (! Registration::where('submission_key', $data['submission_key'])->exists()) {
            $program = null;
            if (isset($data['program'])) {
                $program = Program::published()->where('slug', $data['program'])->first();
                if (! $program) {
                    throw ValidationException::withMessages(['program' => 'Pilih program studi yang tersedia.']);
                }
            }

            Registration::firstOrCreate(['submission_key' => $data['submission_key']], [
                'name' => $data['name'],
                'whatsapp' => $data['whatsapp'],
                'school' => $data['school'] ?? null,
                'program_name' => $program ? $program->title.($program->degree ? ' ('.$program->degree.')' : '') : null,
                'consented_at' => now(),
            ]);
        }

        $message = 'Halo, saya sudah mengisi formulir pendaftaran UBSI Kampus Purwokerto. Mohon informasi langkah selanjutnya. Terima kasih.';

        return redirect()->away($campus->whatsapp_url.'?text='.rawurlencode($message), 303, [
            'Cache-Control' => 'private, no-store',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    public function index()
    {
        return response()->view('admin.registrations', [
            'registrations' => Registration::latest('id')->paginate(20),
        ])->header('Cache-Control', 'private, no-store');
    }
}
