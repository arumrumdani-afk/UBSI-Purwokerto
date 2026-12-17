@extends('layouts.site')
@section('content')
@include('site.partials.page-heading', [
    'headingWidth' => 'reading-width',
    'parentUrl' => route('listing', $resource),
    'parentTitle' => ['berita' => 'Berita', 'agenda' => 'Agenda', 'program-studi' => 'Program Studi'][$resource],
    'headingLabel' => match ($resource) {
        'program-studi' => $item->degree,
        'berita' => $item->category?->name,
        default => null,
    },
    'headingDescription' => $item->excerpt,
    'headingDate' => $resource === 'berita' ? $item->published_at : null,
])
<section class="section"><div class="container reading-width">
@if($item->image_path)<img class="detail-image" src="{{ $item->image_url }}" alt="{{ $item->image_alt ?: $item->title }}" width="1000" height="650">@endif
@if($resource === 'agenda')<div class="event-info"><div><x-icon name="calendar"/><span><strong>{{ $item->starts_at?->translatedFormat('l, d F Y') }}</strong><br>{{ $item->starts_at?->format('H:i') }}{{ $item->ends_at ? ' — '.$item->ends_at->translatedFormat('d M Y H:i') : '' }} WIB</span></div><div><x-icon name="pin"/><span>{{ $item->location }}</span></div></div>@endif
<div class="prose article-body">{!! $item->html_body !!}</div>
@if($resource === 'program-studi' && $item->career_prospects)<div class="career-box"><h2>Prospek Karier</h2><ul>@foreach(preg_split('/\r\n|\r|\n/', $item->career_prospects) as $career) @if(trim($career))<li><x-icon name="check" :size="17"/> {{ $career }}</li>@endif @endforeach</ul></div>@endif
@if($resource === 'program-studi')<div class="detail-cta"><h2>Pendaftaran</h2><div class="hero-actions"><a class="button" href="{{ route('registration.create', ['program' => $item->slug]) }}">Daftar sekarang <x-icon name="arrow" :size="16"/></a><a class="text-link" href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp kampus <x-icon name="diagonal" :size="16"/></a></div></div>@endif
<a class="text-link back-link" href="{{ route('listing', $resource) }}">← Kembali ke {{ str_replace('-', ' ', $resource) }}</a>
</div></section>
@endsection
