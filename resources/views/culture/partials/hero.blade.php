{{-- Bagian pembuka dan pengantar; teks serta jalur foto berasal dari data budaya. --}}
@php
    use App\Models\Culture;
    $introLines = Culture::lines($culture->intro_heading);
    $floats = $culture->entries->whereNotNull('float_slot')->sortBy('float_slot')->take(3);

    // LAYER PARALLAX layar kedua, per slug budaya. Urutan = tumpukan dari belakang ke depan.
    // [kelas modifier CSS, file gambar (relatif ke public/assets/images/), depth gerak dalam px]
    // Mau ganti gambar parallax suatu halaman? Ubah path-nya di sini.
    $parallaxSets = [
        'jambi' => [
            ['river',    'cultures/jambi/parallax/air-sungai.png', 28],
            ['awalan',   'cultures/jambi/parallax/awalan.png',     64],
        ],
        'kesenian' => [
            ['panggung',  'cultures/BG AWAL KESENIAN/panggung.png',   18],
            ['selendang', 'cultures/BG AWAL KESENIAN/selendang.png',  54],
            ['penari',    'cultures/BG AWAL KESENIAN/penari.png',     90],
        ],
        'adat-istiadat' => [
            ['latar-belakang', 'cultures/BG ADAT DAN TRADISI/latar belakang.png', 16],
            ['para-wanita',    'cultures/BG ADAT DAN TRADISI/para wanita.png',    56],
            ['latar-awal',     'cultures/BG ADAT DAN TRADISI/latar awal.png',     88],
        ],
    ];
    $parallaxLayers = $parallaxSets[$culture->slug] ?? [];
@endphp
<section id="hero" data-8b-section="opening" aria-label="{{ $culture->name }}">
  <div class="op-stage-wrap"><div class="op-stage">
    <img class="op-room" src="{{ Culture::imageUrl($culture->hero_image_room) }}" alt="" width="1600" height="1200" fetchpriority="low">
    @foreach ($parallaxLayers as [$layerName, $layerImage, $layerDepth])
    <img class="op-parallax-layer op-parallax-layer--{{ $layerName }}" src="{{ Culture::imageUrl($layerImage) }}" alt="" width="1920" height="1080" data-parallax-depth="{{ $layerDepth }}">
    @endforeach
    <div class="op-room-shade"></div>
    <div class="op-room-dark"></div>
  </div></div>
  <div class="op-first">
    <div class="op-hold">
      <div class="op-lake-wrap">
        <img class="op-lake" src="{{ Culture::imageUrl($culture->hero_image_wide) }}" alt="" width="1600" height="857" fetchpriority="high">
      </div>
      <div class="op-veil" aria-hidden="true"><span class="op-fog op-fog--1"></span><span class="op-fog op-fog--2"></span><span class="op-fog op-fog--3"></span></div>
    </div>
    <div class="op-hero">
      <h1 class="m-text-2">{{ $culture->hero_title }}</h1>
      <p class="m-text-5">{{ $culture->hero_intro }}</p>
      <div class="op-actions">
        <a class="m-btn" href="#naskah"><span class="m-btn__label">{{ $culture->hero_cta_label }}</span></a>
        <a class="m-link" href="{{ route('home') }}"><span class="m-link__label">Semua budaya</span></a>
      </div>
    </div>
    @if (!empty($culture->readings))
    <dl class="op-readings">
      @foreach (array_slice($culture->readings, 0, 3) as $reading)
      <div><dt class="m-text-4">{{ $reading[0] }}</dt><dd>{{ $reading[1] }}</dd></div>
      @endforeach
    </dl>
    @endif
  </div>
  <div class="op-second">
    <p class="m-rail">Pengantar</p>
    <div class="op-copy">
      <h2 class="m-text-3 op-title">@foreach ($introLines as $line)<span class="op-line">{{ $line }}</span>@endforeach</h2>
      <p class="m-text">{{ $culture->intro_text }}</p>
      <a class="m-link" href="#naskah"><span class="m-link__label">{{ $culture->intro_link_label }}</span></a>
    </div>
    @if ($floats->isNotEmpty())
    <div class="op-floats">
      @foreach ($floats as $n => $entry)
      <figure class="m-photo op-float op-float--{{ $loop->iteration }} @if (in_array($culture->slug, ['jambi', 'adat-istiadat'], true)) op-float--editorial @endif @if ($culture->slug === 'jambi') op-float--framed @endif @if ($culture->slug === 'adat-istiadat') op-float--transparent @endif" data-depth="{{ [160, 300, 220][$loop->index] }}"><img src="{{ Culture::imageUrl($entry->image) }}" alt="{{ $entry->alt }}" width="{{ $entry->width ?: 1204 }}" height="{{ $entry->height ?: 1600 }}" loading="lazy"></figure>
      @endforeach
    </div>
    @endif
  </div>
</section>
