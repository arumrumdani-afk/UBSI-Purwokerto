<section class="hero" aria-label="Selamat datang" data-banner-slider>
    @foreach($banners as $banner)
    <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" @if(!$loop->first) hidden @endif>
        <img class="hero-full-image" src="{{ $banner->image_url }}" alt="{{ $banner->image_alt ?: $banner->title }}" width="1920" height="1080" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
        <div class="container hero-grid">
            <div class="hero-copy">
                <h1>{{ $banner->title }}</h1>
                <p>{{ $banner->excerpt }}</p>
                <div class="hero-actions">
                    <a class="button" href="{{ $banner->link_url ?: route('listing', 'program-studi') }}">{{ $banner->link_label ?: 'Jelajahi program studi' }} <x-icon name="diagonal" :size="18"/></a>
                    <a class="text-link" href="{{ route('profile') }}">Kenali kampus <x-icon name="arrow" :size="18"/></a>
                </div>
            </div>
            <form class="hero-finder" action="{{ route('study.find') }}" method="get" aria-label="Cari program studi">
                <h2>Cari Program Studi</h2>

                <label for="hero-program-{{ $banner->id }}">Program studi</label>
                <select name="program" id="hero-program-{{ $banner->id }}">
                    <option value="">Semua program studi</option>
                    @foreach($finderPrograms as $program)
                        <option value="{{ $program->slug }}">{{ $program->title }} ({{ $program->degree }})</option>
                    @endforeach
                </select>

                <label for="hero-intent-{{ $banner->id }}">Tujuan</label>
                <select name="intent" id="hero-intent-{{ $banner->id }}">
                    <option value="explore">Informasi program studi</option>
                    <option value="admission">Pendaftaran mahasiswa baru</option>
                </select>

                <div class="finder-location"><x-icon name="pin" :size="18"/><span><small>LOKASI KAMPUS</small>Purwokerto, Jawa Tengah</span></div>
                <button class="button finder-submit" type="submit">Lanjutkan <x-icon name="arrow" :size="17"/></button>
                <span class="finder-note">Butuh bantuan? <a href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener">Konsultasi bersama kami <span aria-hidden="true">↗</span></a></span>
            </form>
        </div>
    </div>
    @endforeach
    @if($banners->count() > 1)
    <div class="container banner-controls" aria-label="Pilih banner">@foreach($banners as $banner)<button type="button" data-banner-index="{{ $loop->index }}" aria-label="Banner {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</button>@endforeach</div>
    @endif
</section>
<div id="jelajahi-kampus" class="hero-next-anchor" tabindex="-1"></div>
