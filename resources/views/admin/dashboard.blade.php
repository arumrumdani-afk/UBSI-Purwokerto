@extends('layouts.admin')

@section('title', 'Ringkasan')

@section('content')
<div class="admin-heading">
    <h1>Ringkasan</h1>
    <a href="{{ route('admin.content.create', 'berita') }}" class="button">+ Tambah berita</a>
</div>

<div class="admin-stats">
    <a class="stat-card" href="{{ route('admin.registrations.index') }}">
        <span class="stat-icon"><x-icon name="users" :size="18"/></span>
        <span>Pendaftar<strong>{{ $registrationCount }}</strong></span>
        <x-icon name="diagonal" :size="14" class="stat-arrow"/>
    </a>
    @foreach(['program-studi' => 'code', 'berita' => 'book', 'agenda' => 'calendar'] as $resource => $icon)
        <a class="stat-card" href="{{ route('admin.content.index', $resource) }}">
            <span class="stat-icon"><x-icon :name="$icon" :size="18"/></span>
            <span>{{ $stats[$resource]['label'] }}<strong>{{ $stats[$resource]['total'] }}</strong></span>
            <x-icon name="diagonal" :size="14" class="stat-arrow"/>
        </a>
    @endforeach
</div>

<div class="dashboard-columns">
    <section class="admin-panel" aria-label="Konten situs">
        <div class="panel-heading"><h2>Konten situs</h2></div>
        <div class="table-scroll">
            <table class="admin-table overview-table">
                <thead><tr><th scope="col">Konten</th><th scope="col">Total</th><th scope="col">Draf</th></tr></thead>
                <tbody>
                    @foreach($stats as $resource => $stat)
                        <tr>
                            <td><a class="table-title" href="{{ route('admin.content.index', $resource) }}">{{ $stat['label'] }}</a></td>
                            <td>{{ $stat['total'] }}</td>
                            <td>{{ $stat['drafts'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel">
        <div class="panel-heading">
            <h2>Berita terakhir diperbarui</h2>
            <a class="text-link" href="{{ route('admin.content.index', 'berita') }}">Semua berita <x-icon name="arrow" :size="15"/></a>
        </div>
        @forelse($latestPosts as $post)
            <a class="recent-item" href="{{ route('admin.content.edit', ['berita', $post->id]) }}">
                <span><strong>{{ $post->title }}</strong><small>{{ $post->updated_at->translatedFormat('d M Y, H:i') }}</small></span>
                <span class="badge {{ $post->status === 'published' ? 'badge-green' : 'badge-gray' }}">{{ $post->status === 'published' ? 'Terbit' : 'Draf' }}</span>
            </a>
        @empty
            <div class="admin-empty"><x-icon name="book" :size="24"/><p>Belum ada berita.</p></div>
        @endforelse
    </section>
</div>
@endsection
