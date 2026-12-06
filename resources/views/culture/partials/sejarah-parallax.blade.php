{{--
  Bagian "Sejarah Jambi" dengan efek parallax (dipakai di halaman provinsi Jambi).
  Dipanggil dari resources/views/culture/province.blade.php.
  Foto: public/assets/images/cultures/SILSILAH SULTAN JAMBI/
  Gaya : public/assets/landing/sejarah.css
  Teks : $culture->history_title / history_text (database) + array $tokoh di bawah ini.
--}}
@php
    use App\Models\Culture;

    $dir = 'cultures/SILSILAH SULTAN JAMBI/';
    $css = public_path('assets/landing/sejarah.css');

    // LAYER PARALLAX: [kelas, file, depth gerak (px)]. Urutan = tumpukan dari belakang ke depan.
    $layers = [
        ['paper',   'latar belakang.png',                    8],
        ['rumah',   'rumah panggung.png',                   24],
        ['jam',     'jam jadul.png',                        40],
        ['perahu',  'perahu.png',                           34],
        ['buku',    'buku.png',                             44],
        ['judul',   'judul.png',                            12],
        ['tree',    'silsilah keluarga paduko berhalo.png', 18],
    ];

    // KARTU TOKOH: [file foto, nama, peran, paragraf]
    $tokoh = [
        ['Datuk paduko berhalo.png', 'Datuk Paduko Berhalo', 'Tokoh awal Melayu Jambi',
            'Dalam tradisi Jambi, ia dikenal dengan nama Ahmad Salim atau Ahmad Barus, seorang yang disebut datang dari Turki dan dikenang di sekitar Pulau Berhala, asal gelar "Berhalo". Ia menikah dengan Putri Selaras Pinang Masak dan dipandang sebagai salah satu tokoh yang meletakkan dasar pemerintahan Melayu Islam di Jambi. Sebagian sumber menyebutnya raja pertama Jambi; tahun dan asal-usulnya berbeda antarsumber.'],
        ['Putri pinang masak.png', 'Putri Selaras Pinang Masak', 'Pemimpin dan permaisuri',
            'Riwayat menyebutnya putri dari Pagaruyung yang memimpin wilayah Jambi, di sekitar Tanjung Jabung, sebelum menikah dengan Datuk Paduko Berhalo. Menurut cerita, ia memeluk Islam setelah pernikahan itu. Bersama suaminya ia dikenang sebagai asal keluarga yang kelak melahirkan para Orang Kayo.'],
        ['Orang kayo pingai.png', 'Orang Kayo Pingai', 'Putra pertama',
            'Anak sulung pasangan ini. Beberapa sumber menyebutnya memerintah sekitar tahun 1480 hingga 1490, dan sebagian menyebut namanya Sayyid Ibrahim. Ia meneruskan kepemimpinan setelah ayahnya wafat.'],
        ['Orang kayo kedataran.png', 'Orang Kayo Kedataran', 'Putra kedua',
            'Dalam sumber lain ditulis Pedataran. Ia disebut memerintah setelah kakaknya, sekitar tahun 1490 hingga 1500. Dalam kisah rakyat, ia turut bersama kedua saudaranya dalam perjalanan ke Mataram.'],
        ['Orang kayo hitam.png', 'Orang Kayo Hitam', 'Putra ketiga, paling terkenal',
            'Di antara keempat bersaudara, ia yang paling dikenang rakyat Jambi. Cerita rakyat menggambarkannya sebagai sosok pemberani dan cerdik, dengan kisah keris Siginjai dan perjalanan bersama Putri Mayang Mangurai yang dituntun sepasang angsa. Sebagian sumber menyebut masa pemerintahannya sekitar tahun 1500 hingga 1515, dan sebagian lain menyebutnya pendiri kesultanan.'],
        ['Orang kayo gemuk.png', 'Orang Kayo Gemuk', 'Putri bungsu',
            'Satu-satunya perempuan di antara empat bersaudara ini. Sumber yang membahas urutan pemerintahan menyatakan ia tidak memerintah, tetapi namanya tetap tercatat dalam silsilah keluarga Datuk Paduko Berhalo.'],
    ];
@endphp
<link rel="stylesheet" href="{{ asset('assets/landing/sejarah.css') }}?v={{ is_file($css) ? filemtime($css) : 1 }}">

<section id="sejarah" class="sj" aria-labelledby="sejarah-title">
  <div class="sj-stage" data-sj-stage role="img" aria-label="Silsilah keluarga Datuk Paduko Berhalo: Datuk Paduko Berhalo dan Putri Pinang Masak, dengan empat anak mereka">
    @foreach ($layers as [$name, $file, $depth])
    <img class="sj-layer sj-layer--{{ $name }}" src="{{ Culture::imageUrl($dir . $file) }}" alt="" data-depth="{{ $depth }}"{!! $name === 'tree' ? ' loading="eager"' : ' loading="lazy"' !!}>
    @endforeach
  </div>

  <div class="container sj-text">
    <span class="section-label mb-2">Mengenal daerah</span>
    <h2 id="sejarah-title" class="mb-3">{{ $culture->history_title ?: 'Sejarah ' . $culture->name }}</h2>
    <p>{{ $culture->history_text ?: $culture->intro_text }}</p>
    <p class="mb-0">Salah satu kisah awal yang diwariskan lewat tutur adalah silsilah keluarga Datuk Paduko Berhalo dan Putri Selaras Pinang Masak. Dari pasangan ini lahir empat anak yang dikenal sebagai para Orang Kayo. Berikut mereka, satu per satu.</p>
  </div>

  <div class="container sj-people">
    <div class="row g-4">
      @foreach ($tokoh as [$file, $nama, $peran, $isi])
      <div class="col-md-6 col-lg-4">
        <article class="sj-card h-100">
          <img src="{{ Culture::imageUrl($dir . $file) }}" alt="Potret {{ $nama }}" width="184" height="226" loading="lazy">
          <div>
            <p class="sj-role mb-1">{{ $peran }}</p>
            <h3 class="h5 mb-2">{{ $nama }}</h3>
            <p class="mb-0">{{ $isi }}</p>
          </div>
        </article>
      </div>
      @endforeach
    </div>
  </div>
</section>

<script>
(function () {
  var stage = document.querySelector('[data-sj-stage]');
  if (!stage || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var layers = Array.prototype.slice.call(stage.querySelectorAll('[data-depth]'));
  var ticking = false;
  function update() {
    var r = stage.getBoundingClientRect(), vh = window.innerHeight;
    var p = Math.min(1, Math.max(0, (vh - r.top) / (vh + r.height)));
    layers.forEach(function (el) {
      el.style.setProperty('--sj-y', ((p - 0.5) * 2 * Number(el.getAttribute('data-depth'))) + 'px');
    });
    ticking = false;
  }
  function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();
})();
</script> 