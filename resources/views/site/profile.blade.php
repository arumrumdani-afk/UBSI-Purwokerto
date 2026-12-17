@extends('layouts.site')
@section('content')
@include('site.partials.page-heading')
@forelse($pages as $page)
<section class="section profile-section"><div class="container {{ $page->image_path ? 'profile-grid' : 'reading-width' }}">@if($page->image_path)<img class="profile-image" src="{{ $page->image_url }}" alt="{{ $page->image_alt ?: $page->title }}" width="600" height="650" loading="lazy">@endif<div><div class="eyebrow">{{ $page->excerpt ?: $site->short_name }}</div><h2>{{ $page->title }}</h2><div class="prose">{!! $page->html_body !!}</div></div></div></section>
@empty
<section class="section"><div class="container empty-state"><h2>Mari mengenal kampus lebih dekat.</h2><p>Informasi profil kampus sedang disiapkan.</p><a class="text-link" href="{{ route('contact') }}">Hubungi kampus <x-icon name="arrow"/></a></div></section>
@endforelse
@endsection
