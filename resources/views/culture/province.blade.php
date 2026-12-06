{{-- Halaman utama provinsi: sejarah sebagai pembuka, lalu pintu ke tiap kategori budaya. --}}
@extends('layouts.landing')

@php
    use App\Models\Culture;
@endphp

@section('title', $culture->name . ' — Budaya Nusantara')
@section('description', $culture->tagline)
@section('galleryHref', route('gallery.index', ['budaya' => $culture->slug]))

@section('content')
<header class="hero-slide">
  <img src="{{ Culture::imageUrl($culture->card_image) }}" alt="" fetchpriority="high">
  <div class="container hero-content">
    <span class="hero-badge mb-3">{{ $culture->province }}</span>
    <h1 class="mb-3">Budaya {{ $culture->name }}</h1>
    <p class="lead mb-4">{{ $culture->tagline }}</p>
    <a href="#sejarah" class="btn btn-secondary">Kenali sejarah {{ $culture->name }}</a>
  </div>
</header>

<main>
  @if ($culture->slug === 'jambi')
    @include('culture.partials.sejarah-parallax')
  @else
  <section id="sejarah" class="py-5 my-lg-4">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <span class="section-label mb-2">Mengenal daerah</span>
          <h2 class="mb-3">{{ $culture->history_title ?: 'Sejarah ' . $culture->name }}</h2>
          <p class="mb-0">{{ $culture->history_text ?: $culture->intro_text }}</p>
        </div>
        <div class="col-lg-5">
          <img class="about-img" src="{{ Culture::imageUrl($culture->hero_image_wide) }}" alt="Pemandangan {{ $culture->province }}" loading="lazy">
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- SECTION DOKUMENTASI BUDAYA (LATAR MERAH GELAP #3D0A0A) -->
  <section id="kategori" class="py-5" style="background-color: #3D0A0A !important; color: #ffffff;">
    <div class="container">
      <div class="text-center mx-auto mb-5" style="max-width: 640px">
        <span class="section-label mb-2" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Jelajahi {{ $culture->name }}</span>
        <h2 class="mb-3" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Pilih dokumentasi budaya</h2>
        <p class="mb-0" style="color: #f5e6d3;">Mulai dari naskah hingga kesenian, adat istiadat, dan tradisi.</p>
      </div>
      <div class="row g-4">
        @foreach ($categories as $category)
        <div class="col-md-6 col-lg-3">
          <article class="culture-card position-relative rounded" style="background-color: #5B2222 !important; border: 1px solid rgba(205, 133, 0, 0.3); box-shadow: 5px 9px 6px rgba(0, 0, 0, 0.25); overflow: hidden;">
            <img src="{{ Culture::imageUrl($category['image']) }}" alt="Contoh {{ $category['name'] }} {{ $culture->name }}" loading="lazy">
            <div class="p-4">
              <p class="province mb-1" style="color: #CD8500;">{{ $culture->province }}</p>
              <h3 class="h5 mb-2" style="color: #CD8500 !important; font-family: 'CormorantUnicase', serif;">{{ $category['name'] }}</h3>
              <p class="mb-3" style="color: #ffffff !important;">{{ $category['tagline'] }}</p>
              <a class="stretched-link" style="color: #CD8500 !important; font-weight: 700; text-decoration: none;" href="{{ route('culture.category', ['slug' => $culture->slug, 'category' => $category['slug']]) }}">Buka dokumentasi →</a>
            </div>
          </article>
        </div>
        @endforeach
      </div>
      <p class="text-center mt-5 mb-0">
        <a class="btn font-weight-bold px-4 py-2" style="background-color: #5B2222; border: 1px solid #CD8500; color: #CD8500 !important; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);" href="{{ route('gallery.index', ['budaya' => $culture->slug]) }}">
          Lihat galeri {{ $culture->name }}
        </a>
      </p>
    </div>
  </section>
</main>
@endsection