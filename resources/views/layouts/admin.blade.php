<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Ringkasan') · Admin UBSI</title>
    <link rel="icon" href="{{ $site->logo_url }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
<a class="skip-link" href="#admin-main">Langsung ke konten</a>
<aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-heading">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ $site->logo_url }}" alt="Logo BSI" width="38" height="38">
            <span><strong>Universitas BSI</strong><small>Kampus Purwokerto</small></span>
        </a>
        <button class="admin-sidebar-close" type="button" data-close-menu aria-label="Tutup menu admin"><x-icon name="close" :size="18"/></button>
    </div>

    <nav aria-label="Navigasi admin">
        <div class="sidebar-group">
            <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif><x-icon name="grid" :size="18"/> Ringkasan</a>
            <a href="{{ route('admin.registrations.index') }}" @if(request()->routeIs('admin.registrations.index')) aria-current="page" @endif><x-icon name="users" :size="18"/> Pendaftar</a>
        </div>
        <div class="sidebar-group">
            <h2>Konten situs</h2>
            @foreach(\App\Support\ContentResources::all() as $key => $definition)
                <a href="{{ route('admin.content.index', $key) }}" @if(request()->route('resource') === $key) aria-current="{{ request()->routeIs('admin.content.index') ? 'page' : 'location' }}" @endif>
                    <x-icon :name="match($key) {'banner', 'fasilitas' => 'image', 'agenda' => 'calendar', 'program-studi' => 'code', 'beranda' => 'grid', default => 'book'}" :size="18"/>
                    {{ $definition['label'] }}
                </a>
            @endforeach
        </div>
        <div class="sidebar-group">
            <a href="{{ route('admin.settings') }}" @if(request()->routeIs('admin.settings*')) aria-current="page" @endif><x-icon name="settings" :size="18"/> Pengaturan situs</a>
        </div>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website <x-icon name="diagonal" :size="16"/></a>
    </div>
</aside>
<div class="admin-scrim" aria-hidden="true"></div>

<div class="admin-workspace">
    <header class="admin-topbar">
        <button class="admin-menu-toggle" aria-label="Buka navigasi" aria-controls="admin-sidebar" aria-expanded="false" type="button"><x-icon name="menu"/></button>
        <div class="admin-breadcrumb"><span>Admin UBSI</span><span aria-hidden="true">/</span><strong>@yield('title', 'Ringkasan')</strong></div>
        <div class="admin-user">
            <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="admin-user-name">{{ auth()->user()->name }}</span>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button type="submit" class="logout-button"><x-icon name="logout" :size="17"/> Keluar</button>
            </form>
        </div>
    </header>

    <main class="admin-main" id="admin-main">
        @if(session('success'))
            <div class="notice success" role="status"><x-icon name="check" :size="18"/> {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="notice error" role="alert">
                <strong>Periksa kembali isian berikut</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
