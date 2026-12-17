@extends('layouts.site')
@section('content')
@if($banners->isNotEmpty())
@include('site.partials.hero')
@endif
@foreach($sections as $section)
    @switch($section->slug)
    @case('introduction')
    <section class="section introduction">
        <div class="container introduction-grid">
            <div class="intro-copy">
                <div class="eyebrow">{{ $section->excerpt }}</div><h2>{{ $section->title }}</h2>
                <div class="prose muted">{!! $section->html_body !!}</div>
                <div class="campus-journey" aria-label="Tautan kampus">
                    <a href="{{ route('listing', 'program-studi') }}"><div><strong>Program Studi</strong></div><x-icon name="arrow" :size="18"/></a>
                    <a href="{{ route('contact') }}"><div><strong>Kontak Kampus</strong></div><x-icon name="arrow" :size="18"/></a>
                    <a href="{{ route('registration.create') }}"><div><strong>Formulir Pendaftaran</strong></div><x-icon name="arrow" :size="18"/></a>
                </div>
                <a class="text-link" href="{{ $section->link_url ?: route('profile') }}">{{ $section->link_label ?: 'Lebih dekat dengan UBSI' }} <span class="circle-arrow"><x-icon name="arrow" :size="18"/></span></a>
            </div>
            <div class="intro-photo"><img loading="lazy" src="{{ $section->image_url }}" alt="{{ $section->image_alt }}" width="650" height="700"></div>
        </div>
    </section>
    @break
    @case('benefits')
    <section class="benefits-section">
        <div class="container">
            <div class="benefits-heading"><div class="eyebrow">{{ $section->excerpt }}</div><h2>{{ $section->title }}</h2></div>
            @php($benefitBlocks = array_values(array_filter(preg_split('/(?=<h[23]\b)/', $section->html_body), fn ($block) => trim($block) !== '')))
            <div class="campus-benefit-grid">
                @foreach($benefitBlocks as $block)
                    <article class="campus-benefit-card"><span class="benefit-symbol"><x-icon :name="['book', 'grid', 'diagonal'][$loop->index % 3]" :size="24"/></span><div class="prose">{!! $block !!}</div></article>
                @endforeach
            </div>
        </div>
    </section>
    @break
    @case('programs')
    @if($programs->isNotEmpty())<section class="section programs-section"><div class="container"><div class="section-heading"><div>@if($section->excerpt)<div class="eyebrow">{{ $section->excerpt }}</div>@endif<h2>{{ $section->title }}</h2>@if($section->body)<div class="section-description prose">{!! $section->html_body !!}</div>@endif</div><a class="text-link" href="{{ $section->link_url ?: route('listing', 'program-studi') }}">{{ $section->link_label ?: 'Semua program studi' }} <x-icon name="arrow" :size="18"/></a></div><div class="program-grid">@foreach($programs as $program) @include('site.partials.program-card', ['item' => $program, 'withImage' => true]) @endforeach</div></div></section>@endif
    @break
    @case('facilities')
    @if($facilities->isNotEmpty())<section class="section facilities-section"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ $section->excerpt }}</div><h2>{{ $section->title }}</h2><div class="section-description prose">{!! $section->html_body !!}</div></div><a class="text-link" href="{{ $section->link_url ?: route('listing', 'fasilitas') }}">{{ $section->link_label ?: 'Jelajahi fasilitas' }} <x-icon name="arrow" :size="18"/></a></div><div class="facility-grid">@foreach($facilities as $facility)<figure class="facility-tile"><img loading="lazy" src="{{ $facility->image_url }}" alt="{{ $facility->image_alt ?: $facility->title }}" width="560" height="440"><figcaption><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $facility->title }}</h3></figcaption></figure>@endforeach</div></div></section>@endif
    @break
    @case('news')
    @if($posts->isNotEmpty())<section class="section"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ $section->excerpt }}</div><h2>{{ $section->title }}</h2><div class="section-description prose">{!! $section->html_body !!}</div></div><a class="text-link" href="{{ $section->link_url ?: route('listing', 'berita') }}">{{ $section->link_label ?: 'Semua berita' }} <x-icon name="arrow" :size="18"/></a></div><div class="content-grid">@foreach($posts as $post) @include('site.partials.story-card', ['item' => $post, 'resource' => 'berita']) @endforeach</div></div></section>@endif
    @break
    @case('events')
    @if($events->isNotEmpty())<section class="section events-section"><div class="container"><div class="section-heading"><div><div class="eyebrow">{{ $section->excerpt }}</div><h2>{{ $section->title }}</h2><div class="section-description prose">{!! $section->html_body !!}</div></div><a class="text-link" href="{{ $section->link_url ?: route('listing', 'agenda') }}">{{ $section->link_label ?: 'Semua agenda' }} <x-icon name="arrow" :size="18"/></a></div><div class="content-grid">@foreach($events as $event) @include('site.partials.story-card', ['item' => $event, 'resource' => 'agenda']) @endforeach</div></div></section>@endif
    @break
    @case('cta')
    <section class="cta-section"><div class="container cta-inner"><div>@if($section->excerpt)<div class="eyebrow">{{ $section->excerpt }}</div>@endif<h2>{{ $section->title }}</h2>@if($section->body)<div class="prose">{!! $section->html_body !!}</div>@endif</div><div class="cta-actions"><a class="button button-white" href="{{ $section->link_url ?: route('registration.create') }}">{{ $section->link_label ?: 'Daftar sekarang' }} <x-icon name="arrow" :size="18"/></a><a class="cta-contact" href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener">WhatsApp kampus <x-icon name="diagonal" :size="16"/></a></div></div></section>
    @break
    @endswitch
@endforeach
@endsection
