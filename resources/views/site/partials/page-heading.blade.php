<header class="page-heading">
    <div class="page-heading-photo" aria-hidden="true">
        <img src="{{ asset('images/kampus-purwokerto-header.webp') }}" alt="" width="960" height="1280">
    </div>
    <div class="container {{ $headingWidth ?? '' }}">
        <nav class="breadcrumbs" aria-label="Jejak navigasi">
            <a href="{{ route('home') }}">Beranda</a>
            <span aria-hidden="true">/</span>
            @isset($parentUrl)
                <a href="{{ $parentUrl }}">{{ $parentTitle }}</a>
            @else
                <span aria-current="page">{{ $title }}</span>
            @endisset
        </nav>
        @if(!empty($headingLabel))
            <p class="page-heading-label">{{ $headingLabel }}</p>
        @endif
        <h1>{{ $title }}</h1>
        @if(!empty($headingDescription))
            <p class="page-heading-description">{{ $headingDescription }}</p>
        @endif
        @isset($headingDate)
            <time class="page-heading-date" datetime="{{ $headingDate->toDateString() }}">{{ $headingDate->translatedFormat('d F Y') }}</time>
        @endisset
    </div>
</header>
