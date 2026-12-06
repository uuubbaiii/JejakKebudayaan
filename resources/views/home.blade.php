{{-- Beranda: kartu dan hitungan budaya dari HomeController; pengantar umum diatur di template ini. --}}
@extends('layouts.landing')

@php use App\Models\Culture; @endphp

@section('content')

{{-- ============ HERO: foto budaya dari berbagai daerah ============ --}}
@if ($cultures->isNotEmpty())
<header id="beranda" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500" aria-label="Budaya dari berbagai daerah">
  @if ($cultures->count() > 1)
  <div class="carousel-indicators">
    @foreach ($cultures as $i => $c)
    <button type="button" data-bs-target="#beranda" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="{{ $c->name }}" {!! $i === 0 ? 'aria-current="true"' : '' !!}></button>
    @endforeach
  </div>
  @endif
  <div class="carousel-inner">
    @foreach ($cultures as $i => $c)
    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
      <div class="hero-slide">
        <img src="{{ Culture::imageUrl($c->card_image) }}" alt="" @if ($i > 0) loading="lazy" @endif>
        <div class="container hero-content">
          <!-- BADGE PROVINSI -->
          <span class="hero-badge mb-3" style="background-color: #CD8500; color: #ffffff;">
            {{ $c->province }}
          </span>
          <h1 class="mb-3">{{ $c->name }}</h1>
          
          <!-- TEKS DESKRIPSI DENGAN FONT CORMORANT UNICASE -->
          <p class="lead mb-4" style="font-family: 'CormorantUnicase', serif;">{{ $c->tagline }}</p>
          
          <!-- TOMBOL MERAH #5B2222 DENGAN TULISAN GOLD #CD8500 -->
          <a href="{{ route('culture.show', $c->slug) }}" class="btn font-weight-bold" style="background-color: #5B2222; border-color: #5B2222; color: #CD8500 !important;">Jelajahi {{ $c->name }}</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  @if ($cultures->count() > 1)
  <button class="carousel-control-prev" type="button" data-bs-target="#beranda" data-bs-slide-prev><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Sebelumnya</span></button>
  <button class="carousel-control-next" type="button" data-bs-target="#beranda" data-bs-slide-next><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Berikutnya</span></button>
  @endif
</header>
@else
{{-- TAMPILAN DEFAULT JIKA DATABASE MASIH KOSONG --}}
<header id="beranda">
  <div class="hero-slide">
    <img src="{{ asset('assets/images/cultures/jambi/hero-danau.jpg') }}" alt="Melayu Jambi">
    <div class="container hero-content">
      <!-- BADGE PROVINSI JAMBI -->
      <span class="hero-badge mb-3" style="background-color: #CD8500; color: #ffffff;">
        PROVINSI JAMBI
      </span>
      <h1 class="mb-3">Melayu Jambi</h1>
      
      <!-- TEKS DESKRIPSI DENGAN FONT CORMORANT UNICASE -->
      <p class="lead mb-4" style="font-family: 'CormorantUnicase', serif;">Jelajahi sejarah, naskah, kesenian, adat istiadat, dan tradisi Jambi.</p>
      
      <!-- TOMBOL MERAH #5B2222 DENGAN TULISAN GOLD #CD8500 -->
      <a href="#budaya" class="btn font-weight-bold" style="background-color: #5B2222; border-color: #5B2222; color: #CD8500 !important;">Jelajahi Melayu Jambi</a>
    </div>
  </div>
</header>
@endif

{{-- ============ TENTANG ============ --}}
<section id="tentang" class="py-5 my-lg-0" style="background-color: #3D0A0A;">
  <div class="container">
    <div class="row g-5 align-items-center">
      <!-- KOLOM GAMBAR TENTANG -->
      <div class="col-lg-6">
        <img class="about-img" src="{{ $cultures->isNotEmpty() ? Culture::imageUrl($cultures->first()->card_image) : asset('assets/images/cultures/jambi/danau_sipin.jpg') }}" alt="Melayu Jambi" loading="lazy">
      </div>
      
      <div class="col-lg-6">
        <span class="section-label mb-2" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Tentang situs ini</span>
        <h2 class="mb-3" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Satu pintu untuk mengenal budaya Indonesia</h2>
        <p class="mb-4" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Indonesia punya ribuan budaya yang tumbuh di pulau-pulau berbeda. Situs ini mengumpulkannya di satu tempat, daerah demi daerah, lewat foto dan penjelasan yang ditulis supaya mudah dibaca siapa saja, termasuk pembaca dari luar negeri.</p>
        
        <ul class="list-unstyled about-list mb-0">
          <li class="mb-3"><i style="background-color: #5B2222; color: #ffffff;">✓</i><span style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Foto dan naskah asli dari tiap daerah</span></li>
          <li class="mb-3"><i style="background-color: #5B2222; color: #ffffff;">✓</i><span style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Penjelasan yang mudah diikuti sambil menggulir halaman</span></li>
          <li class="mb-0"><i style="background-color: #5B2222; color: #ffffff;">✓</i><span style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Satu halaman provinsi dengan halaman dokumentasi untuk tiap kategori budaya</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

{{-- ============ ANGKA ============ --}}
<section class="facts py-5" style="background-color: #5B2222;">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <h2 class="mb-1" style="color: #ffffff;">{{ $cultures->count() }}</h2>
        <p style="color: rgba(255, 255, 255, 0.9); font-family: 'CormorantUnicase', serif;">Budaya daerah</p>
      </div>
      <div class="col-md-4">
        <h2 class="mb-1" style="color: #ffffff;">{{ $provinceCount }}</h2>
        <p style="color: rgba(255, 255, 255, 0.9); font-family: 'CormorantUnicase', serif;">Provinsi</p>
      </div>
      <div class="col-md-4">
        <h2 class="mb-1" style="color: #ffffff;">{{ $entryCount }}</h2>
        <p style="color: rgba(255, 255, 255, 0.9); font-family: 'CormorantUnicase', serif;">Foto dan penjelasan</p>
      </div>
    </div>
  </div>
</section>

{{-- ============ DAFTAR BUDAYA ============ --}}
<section id="budaya" class="py-5 my-lg-0" style="background-color: #3D0A0A;">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width: 640px">
      <span class="section-label mb-2" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Budaya Daerah</span>
      <h2 class="mb-3" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Pilih daerah, lalu mulai membaca</h2>
      <p class="mb-0" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Setiap kartu membuka halaman budaya daerahnya sendiri.</p>
    </div>
    <div class="row g-4">
      @forelse ($cultures as $c)
      <div class="col-md-6 col-lg-4">
        <article class="culture-card position-relative" style="background-color: #5B2222; box-shadow: 5px 9px 6px rgba(0, 0, 0, 0.25);">
          <img src="{{ Culture::imageUrl($c->card_image) }}" alt="Budaya {{ $c->name }}" loading="lazy">
          <div class="p-4">
            <p class="province mb-1" style="color: #CD8500;">{{ $c->province }}</p>
            <h3 class="h5 mb-2" style="color: #ffffff; font-family: 'CormorantUnicase', serif;">{{ $c->name }}</h3>
            <p class="mb-3" style="color: rgba(255, 255, 255, 0.85);">{{ $c->tagline }}</p>
            <a class="stretched-link" style="color: #CD8500; font-weight: 700;" href="{{ route('culture.show', $c->slug) }}">Buka halaman →</a>
          </div>
        </article>
      </div>
      @empty
      <div class="col-12">
        <p class="text-center" style="color: #CD8500; font-family: 'CormorantUnicase', serif;">Belum ada budaya yang ditampilkan.</p>
      </div>
      @endforelse
    </div>
  </div>
</section>

@endsection