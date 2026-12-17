<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle ?? (isset($title) ? $title.' | '.$site->short_name : $site->short_name) }}</title>
    <meta name="description" content="{{ $description ?? $site->description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="{{ isset($item) && ($resource ?? '') === 'berita' ? 'article' : 'website' }}">
    <meta property="og:locale" content="id_ID"><meta property="og:site_name" content="{{ $site->site_name }}">
    <meta property="og:title" content="{{ $metaTitle ?? ($title ?? $site->short_name) }}">
    <meta property="og:description" content="{{ $description ?? $site->description }}">
    <meta property="og:url" content="{{ url()->current() }}"><meta property="og:image" content="{{ $ogImage ?? asset('images/kampus-purwokerto.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ $site->logo_url }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="campus-site {{ request()->routeIs('home') ? 'landing-page' : '' }}">
<a href="#main" class="skip-link">Langsung ke konten</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $site->short_name }} — Beranda"><img src="{{ $site->logo_url }}" alt="Logo Universitas Bina Sarana Informatika" width="46" height="46"><span><strong>UNIVERSITAS BSI</strong><small>KAMPUS PURWOKERTO</small></span></a>
        <nav id="main-nav" class="main-nav" aria-label="Navigasi utama">
            @foreach(['/' => 'Beranda', '/profil' => 'Profil', '/program-studi' => 'Program Studi', '/fasilitas' => 'Fasilitas', '/berita' => 'Berita', '/agenda' => 'Agenda', '/kontak' => 'Kontak'] as $path => $label)
            <a href="{{ url($path) }}" class="{{ request()->is($path === '/' ? '/' : trim($path, '/').'*') ? 'active' : '' }}" @if(request()->is($path === '/' ? '/' : trim($path, '/').'*')) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a class="button button-small nav-apply" href="{{ route('registration.create') }}" @if(request()->routeIs('registration.create')) aria-current="page" @endif>Daftar sekarang <x-icon name="arrow" :size="15"/></a>
        </nav>
        <button type="button" class="menu-toggle" aria-label="Buka menu" aria-controls="main-nav" aria-expanded="false"><x-icon name="menu"/></button>
    </div>
</header>
<main id="main">@yield('content')</main>
<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-about"><a class="brand brand-light" href="{{ route('home') }}"><img src="{{ $site->logo_url }}" alt="Logo BSI" width="46" height="46"><span><strong>UNIVERSITAS BSI</strong><small>KAMPUS PURWOKERTO</small></span></a><p>{{ $site->description }}</p></div>
        <div><h3>Jelajahi kampus</h3><a href="{{ route('profile') }}">Tentang kami</a><a href="{{ route('listing', 'program-studi') }}">Program studi</a><a href="{{ route('listing', 'fasilitas') }}">Fasilitas kampus</a><a href="{{ route('listing', 'berita') }}">Berita & informasi</a></div>
        <div><h3>Pendaftaran</h3><a href="{{ route('registration.create') }}">Formulir pendaftaran</a><a href="{{ $site->pmb_url }}" target="_blank" rel="noopener">Portal PMB resmi <x-icon name="diagonal" :size="13"/></a><a href="{{ route('listing', 'agenda') }}">Agenda kampus</a>@foreach(['instagram_url' => 'Instagram', 'youtube_url' => 'YouTube', 'facebook_url' => 'Facebook'] as $field => $label) @if($site->$field)<a href="{{ $site->$field }}" target="_blank" rel="noopener">{{ $label }} <x-icon name="diagonal" :size="13"/></a>@endif @endforeach</div>
        <div class="footer-contact"><h3>Temui kami</h3><p>{{ $site->address }}</p><a href="mailto:{{ $site->email }}">{{ $site->email }}</a><a href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener">{{ $site->phone }}</a><a class="footer-map" href="{{ $site->map_url }}" target="_blank" rel="noopener">Lihat di Google Maps <x-icon name="diagonal" :size="14"/></a></div>
    </div>
    <div class="container footer-bottom"><span>© {{ date('Y') }} {{ $site->short_name }}. Seluruh hak cipta dilindungi.</span><span>Universitas Bina Sarana Informatika</span></div>
</footer>
<a class="floating-contact" href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener" aria-label="Konsultasi melalui WhatsApp">
    <x-icon name="whatsapp" :size="26"/>
</a>
</body>
</html>
