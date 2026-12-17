@extends('layouts.admin')

@section('title', 'Pendaftar')

@section('content')
<div class="admin-heading">
    <div><h1>Pendaftar</h1><p>{{ $registrations->total() }} pendaftar</p></div>
    <a class="button button-outline" href="{{ route('registration.create') }}" target="_blank" rel="noopener">Lihat formulir <x-icon name="diagonal" :size="16"/></a>
</div>

<section class="admin-panel" aria-label="Daftar pendaftar">
    <div class="table-scroll">
        <table class="admin-table registration-table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Nomor WhatsApp</th>
                    <th scope="col">Asal sekolah</th>
                    <th scope="col">Program studi</th>
                    <th scope="col">Waktu daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $registration)
                    <tr>
                        <td><strong>{{ $registration->name }}</strong></td>
                        <td><a class="text-link" href="https://wa.me/{{ $registration->whatsapp }}" target="_blank" rel="noopener noreferrer">{{ $registration->whatsapp }} <x-icon name="diagonal" :size="13"/></a></td>
                        <td>{{ $registration->school ?? '—' }}</td>
                        <td>{{ $registration->program_name ?? '—' }}</td>
                        <td><time datetime="{{ $registration->created_at->toAtomString() }}">{{ $registration->created_at->translatedFormat('d M Y, H:i') }} WIB</time></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="admin-empty"><x-icon name="users" :size="24"/><p>Belum ada pendaftar.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())<div class="admin-pagination">{{ $registrations->links() }}</div>@endif
</section>
@endsection
