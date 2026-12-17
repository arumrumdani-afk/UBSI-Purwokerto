@extends('layouts.admin')

@section('title', $definition['label'])

@section('content')
<div class="admin-heading">
    <div><h1>{{ $definition['label'] }}</h1><p>{{ $items->total() }} {{ $resource === 'kategori' ? 'kategori' : 'konten' }}</p></div>
    @if($resource !== 'beranda')
        <a href="{{ route('admin.content.create', $resource) }}" class="button">+ Tambah {{ $resource === 'kategori' ? 'kategori' : 'konten' }}</a>
    @endif
</div>

<section class="admin-panel" aria-label="{{ $definition['label'] }}">
    <form class="admin-filters" action="{{ route('admin.content.index', $resource) }}" method="get" role="search">
        <div class="admin-search">
            <label class="sr-only" for="q">Cari konten</label>
            <x-icon name="search" :size="16"/>
            <input type="search" name="q" id="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($definition['label']) }}…" maxlength="100">
        </div>
        <div class="admin-filter-actions">
            @if($resource !== 'kategori')
                <div class="admin-status-filter">
                    <label for="status" class="sr-only">Status konten</label>
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draf</option>
                        <option value="published" @selected(request('status') === 'published')>Terbit</option>
                    </select>
                </div>
            @endif
            <button class="button button-outline" type="submit">Cari</button>
            @if(request('q') || request('status'))
                <a class="text-link filter-reset" href="{{ route('admin.content.index', $resource) }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-scroll">
        <table class="admin-table">
            <thead><tr>
                <th scope="col">{{ $resource === 'kategori' ? 'Nama kategori' : 'Judul konten' }}</th>
                @if($resource !== 'kategori')
                    <th scope="col">Status</th><th scope="col">Urutan</th><th scope="col">Diperbarui</th>
                @endif
                <th scope="col" class="action-column">Tindakan</th>
            </tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            <a class="table-title" href="{{ route('admin.content.edit', [$resource, $item->id]) }}">{{ $item->title ?? $item->name }}</a>
                            @if($resource !== 'kategori')<small>/{{ $item->slug }}</small>@endif
                        </td>
                        @if($resource !== 'kategori')
                            @php($status = match(true) { !$item->is_visible => 'Disembunyikan', $item->status === 'draft' => 'Draf', $item->published_at?->isFuture() => 'Terjadwal', default => 'Terbit' })
                            <td><span class="badge {{ $status === 'Terbit' ? 'badge-green' : 'badge-gray' }}">{{ $status }}</span></td>
                            <td>{{ $item->sort_order }}</td>
                            <td><time datetime="{{ $item->updated_at->toAtomString() }}">{{ $item->updated_at->translatedFormat('d M Y') }}</time></td>
                        @endif
                        <td><div class="table-actions">
                            <a href="{{ route('admin.content.edit', [$resource, $item->id]) }}">Edit</a>
                            @if($resource !== 'beranda')
                                <form action="{{ route('admin.content.destroy', [$resource, $item->id]) }}" method="post" data-confirm="Hapus konten ini? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="delete-button">Hapus</button>
                                </form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $resource === 'kategori' ? 2 : 5 }}">
                        <div class="admin-empty"><x-icon name="search" :size="24"/><p>{{ request('q') || request('status') ? 'Konten tidak ditemukan.' : 'Belum ada konten.' }}</p></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())<div class="admin-pagination">{{ $items->links() }}</div>@endif
</section>
@endsection
