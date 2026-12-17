@extends('layouts.site')
@section('content')
@include('site.partials.page-heading')
<section class="section listing-section"><div class="container">
@if($resource === 'berita')
<form class="filter-bar" action="{{ route('listing', 'berita') }}" method="get" role="search"><div class="search-input"><x-icon name="search"/><label for="q" class="sr-only">Cari berita</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari cerita atau informasi…" maxlength="100"></div><label for="kategori" class="sr-only">Kategori berita</label><select name="kategori" id="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>{{ $category->name }}</option>@endforeach</select><button class="button" type="submit">Cari berita <x-icon name="arrow" :size="16"/></button></form>
@endif
@if($items->isEmpty())<div class="empty-state"><span class="empty-icon"><x-icon :name="$resource === 'agenda' ? 'calendar' : 'book'" :size="32"/></span><h2>{{ request('q') || request('kategori') ? 'Belum ada hasil yang cocok.' : 'Belum ada '.strtolower($title).'.' }}</h2><p>{{ request('q') || request('kategori') ? 'Coba kata kunci atau kategori lainnya.' : 'Hubungi kampus untuk informasi lebih lanjut.' }}</p><a class="text-link" href="{{ request('q') || request('kategori') ? route('listing', $resource) : route('contact') }}">{{ request('q') || request('kategori') ? 'Lihat semua berita' : 'Hubungi kampus' }} <x-icon name="arrow" :size="18"/></a></div>
@else
<div class="{{ $resource === 'program-studi' ? 'program-grid' : ($resource === 'fasilitas' ? 'facility-list-grid' : 'content-grid') }}">
@foreach($items as $item)
    @if($resource === 'program-studi') @include('site.partials.program-card')
    @elseif($resource === 'fasilitas')<article class="facility-list-card"><img loading="lazy" src="{{ $item->image_url }}" alt="{{ $item->image_alt ?: $item->title }}" width="600" height="400"><h2>{{ $item->title }}</h2><p>{{ $item->excerpt }}</p>@if($item->body)<div class="prose">{!! $item->html_body !!}</div>@endif</article>
    @else @include('site.partials.story-card') @endif
@endforeach
</div><div class="pagination">{{ $items->links() }}</div>
@endif
</div></section>
@endsection
