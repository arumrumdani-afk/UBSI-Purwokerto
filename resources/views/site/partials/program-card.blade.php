<a class="program-card {{ ($withImage ?? false) ? 'program-card-photo' : '' }}" href="{{ route('detail', ['program-studi', $item->slug]) }}">
    @if($withImage ?? false)
        @php($programPhoto = $item->image_path ? $item->image_url : asset('images/'.($item->slug === 'teknologi-komputer' ? 'laboratorium' : 'ruang-kelas').'.jpg'))
        <div class="program-cover">
            <img loading="lazy" src="{{ $programPhoto }}" alt="{{ $item->image_path ? ($item->image_alt ?: $item->title) : 'Fasilitas belajar di UBSI Kampus Purwokerto' }}" width="800" height="520">
            <span class="program-cover-degree">{{ $item->degree }} <span>·</span> {{ $item->degree === 'D3' ? 'Diploma Tiga' : 'Program Studi' }}</span>
        </div>
    @else
        <div class="program-top"><span class="program-icon"><x-icon :name="$item->slug === 'teknologi-komputer' ? 'chip' : 'code'" :size="30"/></span><span class="degree">{{ $item->degree }} <span>·</span> {{ $item->degree === 'D3' ? 'Diploma Tiga' : 'Program Studi' }}</span></div>
    @endif
    <h3>{{ $item->title }}</h3>
    <p>{{ $item->excerpt }}</p>
    <div class="program-bottom"><span>Kenali program studi</span><span class="circle-arrow"><x-icon name="diagonal" :size="18"/></span></div>
</a>
