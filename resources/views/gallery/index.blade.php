{{-- Galeri dokumentasi menghimpun foto dari semua halaman budaya yang terbit. --}}
@extends('layouts.landing')

@php $cultures = $navigationCultures; @endphp

@section('title', $galleryHeading . ' — Budaya Nusantara')
@section('description', $galleryDescription)
@section('galleryHref', $galleryUrl)

@section('content')
<!-- HEADER KUSTOM DENGAN BACKGROUND FOTO -->
<header class="hero-slide" style="background-image: url('{{ asset('assets/images/cultures/jambi/gentala.jpg') }}'); background-size: cover; background-position: center; position: relative;">
  <!-- Overlay gelap transparan agar teks tetap terbaca dengan jelas -->
  <div style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 1;"></div>
  
  <div class="container hero-content position-relative" style="z-index: 2;">
    <span class="hero-badge mb-3" style="background-color: #CD8500; color: #ffffff;">Dokumentasi budaya</span>
    <h1 class="mb-3" style="color: #ffffff; font-family: 'CormorantUnicase', serif;">{{ $galleryHeading }}</h1>
    <p class="lead mb-0" style="color: #f5e6d3;">{{ $galleryDescription }}</p>
  </div>
</header>

<main class="py-5" style="background-color: #3D0A0A !important;">
  <div class="container">
    <div class="row g-4">
      @forelse ($items as $item)
      <div class="col-sm-6 col-lg-4">
        <article class="culture-card h-100" style="background-color: #5B2222 !important; border: 1px solid rgba(205, 133, 0, 0.3); box-shadow: 5px 9px 6px rgba(0, 0, 0, 0.25); overflow: hidden;">
          <a href="{{ $item['url'] }}" aria-label="Buka {{ $item['entry']->title }} — {{ $item['culture']->name }}">
            <img src="{{ \App\Models\Culture::imageUrl($item['entry']->image) }}" alt="{{ $item['entry']->alt }}" loading="lazy">
          </a>
          <div class="p-4">
            <p class="province mb-1" style="color: #CD8500 !important;">{{ $item['culture']->province }} · {{ $item['culture']->gallery_label }}</p>
            <h2 class="h5 mb-2" style="color: #CD8500 !important; font-family: 'CormorantUnicase', serif;">{{ $item['entry']->title }}</h2>
            <p class="mb-3" style="color: #ffffff !important;">{{ $item['entry']->lead ?: $item['entry']->body }}</p>
            <a href="{{ $item['url'] }}" style="color: #CD8500 !important; font-weight: 700; text-decoration: none;">Lihat dokumentasi →</a>
          </div>
        </article>
      </div>
      @empty
      <p class="text-center" style="color: #CD8500 !important; font-family: 'CormorantUnicase', serif;">Belum ada dokumentasi yang ditampilkan.</p>
      @endforelse
    </div>
  </div>
</main>
@endsection