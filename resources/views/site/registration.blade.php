@extends('layouts.site')

@section('content')
@include('site.partials.page-heading', [
    'headingWidth' => 'registration-shell',
    'headingDescription' => 'Isi formulir untuk memulai pendaftaran di UBSI Kampus Purwokerto. Setelah data tersimpan, WhatsApp kampus akan terbuka.',
])
<section class="registration-page">
    <div class="container registration-shell">
        <form class="registration-form" action="{{ route('registration.store') }}" method="post" aria-label="Formulir pendaftaran">
            @csrf
            <input type="hidden" name="submission_key" value="{{ $errors->has('submission_key') ? $submissionKey : old('submission_key', $submissionKey) }}">

            @if($errors->any())
                <div class="notice error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="registration-field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required @if($errors->has('name')) aria-invalid="true" @endif>
            </div>
            <div class="registration-field">
                <label for="whatsapp">Nomor WhatsApp</label>
                <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp') }}" placeholder="081234567890" autocomplete="tel" maxlength="40" required @if($errors->has('whatsapp')) aria-invalid="true" @endif>
            </div>
            <div class="registration-field">
                <label for="school">Asal SMA/SMK/MA <span>(opsional)</span></label>
                <input id="school" name="school" value="{{ old('school') }}" maxlength="150" @if($errors->has('school')) aria-invalid="true" @endif>
            </div>
            @if($programs->isNotEmpty())
                <div class="registration-field">
                    <label for="program">Pilihan program studi <span>(opsional)</span></label>
                    <select id="program" name="program" @if($errors->has('program')) aria-invalid="true" @endif>
                        <option value="">Belum menentukan pilihan</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->slug }}" @selected(old('program', $selectedProgram) === $program->slug)>{{ $program->title }}{{ $program->degree ? ' ('.$program->degree.')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <label class="registration-consent">
                <input type="checkbox" name="consent" value="1" required @checked(old('consent') === '1') @if($errors->has('consent')) aria-invalid="true" @endif>
                <span>Saya setuju data ini disimpan dan digunakan tim UBSI Purwokerto untuk menghubungi saya terkait penerimaan mahasiswa baru.</span>
            </label>
            <button class="button registration-submit" type="submit">Simpan dan buka WhatsApp <x-icon name="arrow" :size="18"/></button>
        </form>

        <p class="registration-pmb">Untuk proses penerimaan resmi, buka <a class="text-link" href="{{ $site->pmb_url }}" target="_blank" rel="noopener">Portal PMB Universitas BSI <x-icon name="diagonal" :size="15"/></a>.</p>
    </div>
</section>
@endsection
