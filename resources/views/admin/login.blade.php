<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Masuk admin · UBSI Purwokerto</title>
    <link rel="icon" href="{{ $site->logo_url }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
<main class="login-shell">
    <div class="login-form-wrap">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ $site->logo_url }}" alt="Logo BSI" width="44" height="44">
            <span><strong>Universitas BSI</strong><small>Kampus Purwokerto</small></span>
        </a>

        <div class="login-form">
            <h1>Masuk Admin</h1>
            <p>Gunakan akun admin untuk mengelola website kampus.</p>

            @if($errors->any())
                <div class="notice error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="post">
                @csrf
                <div class="login-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@bsi.ac.id" required @if($errors->has('email')) aria-invalid="true" @endif>
                </div>
                <div class="login-field">
                    <label for="password">Kata sandi</label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" autocomplete="current-password" required @if($errors->has('password')) aria-invalid="true" @endif>
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi">
                            <x-icon name="eye" :size="20" class="password-icon-show"/>
                            <x-icon name="eye-off" :size="20" class="password-icon-hide"/>
                        </button>
                    </div>
                </div>
                <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                <button class="button login-submit" type="submit">Masuk <x-icon name="arrow" :size="18"/></button>
            </form>
        </div>
        <a class="text-link login-back" href="{{ route('home') }}">← Kembali ke website</a>
    </div>

    <figure class="login-photo">
        <img src="{{ $photoUrl }}" alt="{{ $photoAlt }}" fetchpriority="high" width="1920" height="1080">
    </figure>
</main>
</body>
</html>
