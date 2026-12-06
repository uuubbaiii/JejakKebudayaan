{{-- Galeri budaya - Gradasi Merah Marun ke Hitam --}}
@php
    use App\Models\Culture;
    $entries = $culture->entries;
    $total = $entries->count();
    $pad = fn ($n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
    $isKesenian = $culture->slug === 'kesenian';
    $videoFiles = [];
    $videoDetails = [
        '01-pembukaan.mp4' => [
            'title' => 'Gerak Sembah',
            'description' => 'Inilah gerakan pembuka Tari Sekapur Sirih. Penari menyatukan kedua telapak tangan di depan dada sebagai tanda hormat kepada tamu. Sederhana, tetapi maknanya dalam: kesopanan, ketulusan, dan keramahan masyarakat Melayu Jambi ketika menyambut seseorang.',
        ],
        '02-pembukaan.mp4' => [
            'title' => 'Gerak Kepak Kanan Dan Kiri',
            'description' => 'Penari menggerakkan kedua tangan bergantian ke kanan dan ke kiri, mengikuti irama musik. Geraknya lembut dan teratur, sehingga keluwesan dan keanggunan penari sudah terasa sejak awal tarian.',
        ],
        '03-pembukaan.mp4' => [
            'title' => 'Gerak Rentang Kepak Penuh',
            'description' => 'Rentangan tangan kini dibuat lebih lebar dan berpindah arah ke kanan dan ke kiri. Pandangan penari ikut bergerak mengikuti arah tangan. Perpaduan ini menampilkan kelembutan dan keselarasan gerak yang menjadi ciri keindahan Tari Sekapur Sirih.',
        ],
        '04-pembukaan.mp4' => [
            'title' => 'Ngenak Cincin',
            'description' => 'Gerakan ini menggambarkan seorang perempuan yang sedang mengenakan cincin. Tangan penari bergerak seolah memasangkan cincin di jari. Lewat aktivitas berhias yang sederhana ini, sisi anggun perempuan Melayu mulai ditampilkan.',
        ],
        '05-pembukaan.mp4' => [
            'title' => 'Ngenak Gelang',
            'description' => 'Kali ini penari memperagakan gerakan mengenakan gelang di pergelangan tangan. Geraknya lembut dan anggun, menampilkan kebiasaan berhias yang menjadi bagian dari penampilan perempuan Melayu.',
        ],
        '06-pembukaan.mp4' => [
            'title' => 'Ngenak ngiwang (Krabu)',
            'description' => 'Krabu adalah salah satu sebutan untuk perhiasan telinga. Dalam gerakan ini, tangan penari diarahkan ke telinga seakan sedang memasang krabu. Lagi-lagi, proses berhias ini menonjolkan keanggunan perempuan Melayu.',
        ],
        '07-pembukaan.mp4' => [
            'title' => 'Bersolek',
            'description' => 'Penari menggambarkan seorang perempuan yang sedang merapikan dan mempercantik diri. Gerak tangannya menyerupai aktivitas merias wajah, menandakan persiapan untuk menyambut tamu dengan penampilan terbaik.',
        ],
        '08-pembukaan.mp4' => [
            'title' => 'Rentang Kepak Kedua',
            'description' => 'Rentangan tangan ke kanan dan ke kiri kembali muncul, diikuti arah pandangan penari. Pengulangan ini menjadi jembatan dari rangkaian gerak berhias menuju gerakan berikutnya, sekaligus menjaga keselarasan dengan iringan musik.',
        ],
        '09-pembukaan.mp4' => [
            'title' => 'Meramu Sirih',
            'description' => 'Gerakan ini menggambarkan kegiatan meracik dan menyiapkan sirih untuk disuguhkan kepada tamu. Dalam tradisi penyambutan masyarakat Melayu Jambi, sirih punya kedudukan penting sebagai simbol penghormatan dan keramahan. Karena itu, meramu sirih menjadi salah satu gerakan yang paling mencerminkan identitas Tari Sekapur Sirih.',
        ],
        '01-inti.mp4' => [
            'title' => 'Gerak Beinsut Naik',
            'description' => 'Penari berpindah perlahan dari posisi rendah hingga berdiri, mengikuti irama musik. Gerakan yang lembut ini membuka bagian inti dan menggambarkan kesiapan masyarakat Jambi menerima tamu dengan ramah.',
        ],
        '02-inti.mp4' => [
            'title' => 'Gerak Rentang Pedang Serong Kanan dan Kiri',
            'description' => 'Penari merentangkan tangan sambil menyerong ke kanan dan ke kiri. Perpaduan gerak tangan dan arah tubuh ini terlihat luwes dan anggun, mencerminkan sikap lemah lembut dan santun saat menyambut tamu.',
        ],
        '03-inti.mp4' => [
            'title' => 'Gerak Nyilau',
            'description' => 'Pada gerakan ini, ekspresi dan arah pandangan penari jadi sorotan utama. Nyilau menggambarkan sikap penuh perhatian dan waspada, seolah berpesan bahwa setiap tamu pantas disambut dengan hormat dan ramah.',
        ],
        '04-inti.mp4' => [
            'title' => 'Gerak Piuh Putar Penuh Balas Putar',
            'description' => 'Penari berputar satu putaran penuh, lalu berbalik ke arah sebaliknya. Gerakan ini memperlihatkan keluwesan, keseimbangan, dan keterampilan penari dalam mengikuti irama musik.',
        ],
        '05-inti.mp4' => [
            'title' => 'Gerak Piuh Putar Separuh Balik',
            'description' => 'Kali ini penari berputar setengah lingkaran, lalu posisinya berganti arah. Perpindahannya teratur dan selaras dengan musik, sehingga menutup bagian inti dengan anggun.',
        ],
        '01-penutupan.mp4' => [
            'title' => 'Gerak Beinsut Turun',
            'description' => 'Kalau di bagian inti penari bangkit lewat beinsut naik, di sini penari perlahan turun dari posisi berdiri ke posisi yang lebih rendah. Gerakannya teratur dan mengikuti irama musik, memperlihatkan keluwesan sekaligus penguasaan gerak penari.',
        ],
        '02-penutupan.mp4' => [
            'title' => 'Gerak Rentang Pedang Kanan dan Kiri',
            'description' => 'Penari merentangkan tangan ke kanan dan ke kiri dengan pola yang menyerupai bentuk pedang. Gerakannya teratur dan selaras dengan musik, sehingga terlihat indah namun tetap tegas.',
        ],
        '03-penutupan.mp4' => [
            'title' => 'Gerak Rentang Kepak Penuh dengan Pandangan Kiri',
            'description' => 'Tangan direntangkan penuh dengan lembut, sementara pandangan penari mengarah ke kiri. Keselarasan gerak tangan dan arah pandangan ini menjadi penutup yang menegaskan keanggunan penari.',
        ],
    ];
    $videoStages = [
        'pembukaan' => [
            'label' => 'Pembukaan',
            'title' => 'Gerakan Awal: Ungkapan Hormat dan Keramahan',
            'videos' => [],
        ],
        'inti' => [
            'label' => 'Inti',
            'title' => 'Gerakan Inti: Luwes, Anggun, dan Penuh Hormat',
            'videos' => [],
        ],
        'penutupan' => [
            'label' => 'Penutupan',
            'title' => 'Gerakan Akhir: Menutup dengan Anggun',
            'videos' => [],
        ],
    ];
    $unassignedVideoFiles = [];
    if ($isKesenian) {
        $videoDirectory = public_path(
            'assets' . DIRECTORY_SEPARATOR . 'videos' . DIRECTORY_SEPARATOR . 'cultures' . DIRECTORY_SEPARATOR . 'kesenian'
        );
        $videoFiles = glob($videoDirectory . DIRECTORY_SEPARATOR . '*.mp4') ?: [];
        natsort($videoFiles);
        $videoFiles = array_values($videoFiles);
        foreach ($videoFiles as $videoFile) {
            $fileName = mb_strtolower(pathinfo($videoFile, PATHINFO_FILENAME));
            $stageKey = null;
            foreach (array_keys($videoStages) as $candidate) {
                if (str_contains($fileName, $candidate)) {
                    $stageKey = $candidate;
                    break;
                }
            }
            if ($stageKey === null) {
                $unassignedVideoFiles[] = $videoFile;
            } else {
                $videoStages[$stageKey]['videos'][] = $videoFile;
            }
        }
    }
    $titleLines = $isKesenian
        ? ['Panduan Menari', 'Sekapur Sirih']
        : Culture::lines($culture->gallery_title);
    $galleryIntro = $isKesenian
        ? 'Video tutorial Tari Sekapur Sirih ditampilkan per bagian agar mudah dipelajari.'
        : $culture->gallery_intro;

    $layouts = [
        [
            'rot' => '-1.5deg',
            'margin' => '0 auto 0 0',
            'max_w' => '920px',
            'flex_img' => '1 1 420px',
            'flex_txt' => '1 1 360px',
            'order' => 'row',
        ],
        [
            'rot' => '1.8deg',
            'margin' => '0 0 0 auto',
            'max_w' => '920px',
            'flex_img' => '1 1 380px',
            'flex_txt' => '1 1 420px',
            'order' => 'row-reverse',
        ],
        [
            'rot' => '-1.2deg',
            'margin' => '0 auto 0 2rem',
            'max_w' => '950px',
            'flex_img' => '1 1 440px',
            'flex_txt' => '1 1 380px',
            'order' => 'row-reverse',
        ],
        [
            'rot' => '1.5deg',
            'margin' => '0 2rem 0 auto',
            'max_w' => '940px',
            'flex_img' => '1 1 400px',
            'flex_txt' => '1 1 400px',
            'order' => 'row',
        ],
    ];
@endphp

<section id="naskah" class="naskah-red-black-section">

  <!-- HEADER GALERI -->
  <div style="max-width: 800px; margin: 0 auto 4rem auto; text-align: center; position: relative; z-index: 5;">
    <span style="display: inline-block; background-color: #5B2222; color: #CD8500; border: 1px solid #CD8500; text-transform: uppercase; letter-spacing: 0.12em; font-weight: 600; font-size: 0.8rem; padding: 0.4rem 1rem; border-radius: 50px; margin-bottom: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.5);">
      {{ $culture->gallery_label }}
    </span>
    <h2 id="naskah-title" style="color: #CD8500 !important; font-family: 'CormorantUnicase', serif; font-size: clamp(2.2rem, 4.5vw, 3.2rem); line-height: 1.2; margin-bottom: 1rem; text-shadow: 0 2px 10px rgba(0,0,0,0.9);">
      @foreach ($titleLines as $line)<span style="display: block;">{{ $line }}</span>@endforeach
    </h2>
    <p style="color: #f5e6d3 !important; font-size: 1.1rem; line-height: 1.6; margin-bottom: 0;">
      {{ $galleryIntro }}
    </p>
    @if ($culture->gallery_note)
      <p style="color: #CD8500 !important; font-size: 0.88rem; margin-top: 0.5rem;">{{ $culture->gallery_note }}</p>
    @endif
  </div>

  @if ($isKesenian)
  @if (count($videoFiles))
  @foreach ($videoStages as $stageKey => $stage)
  <section class="kesenian-stage">
    <header class="kesenian-stage-heading">
      <span>Tahap {{ $pad($loop->iteration) }}</span>
      <h3>{{ $stage['title'] }}</h3>
    </header>

    @if (count($stage['videos']))
    <div class="kesenian-video-list">
    @foreach ($stage['videos'] as $i => $videoFile)
    @php
      $videoPart = $pad($i + 1);
      $videoDetail = $videoDetails[basename($videoFile)] ?? [];
      $videoTitle = preg_replace('/^\d+[-_]?/', '', pathinfo($videoFile, PATHINFO_FILENAME));
      $videoTitle = preg_replace('/(^|[-_])' . preg_quote($stageKey, '/') . '($|[-_])/i', ' ', $videoTitle);
      $videoTitle = trim(mb_convert_case(str_replace(['-', '_'], ' ', $videoTitle), MB_CASE_TITLE, 'UTF-8'));
      $videoTitle = $videoDetail['title'] ?? ($videoTitle ?: 'Gerakan Tari');
      $videoUrl = asset('assets/videos/cultures/kesenian/' . basename($videoFile));
      $videoDescription = $videoDetail['description']
        ?? "Bagian {$videoPart} dari tahap {$stage['label']} dalam rangkaian tutorial Tari Sekapur Sirih.";
    @endphp
    <article class="kesenian-video-card {{ $i % 2 === 1 ? 'is-video-right' : 'is-video-left' }}">
      <div class="kesenian-video-frame">
        <video
          controls
          playsinline
          preload="none"
          poster="{{ Culture::imageUrl($culture->card_image) }}"
          data-frame-thumbnail="pending"
          aria-label="Video Tari Sekapur Sirih bagian {{ $videoPart }}: {{ $videoTitle }}">
          <source src="{{ $videoUrl }}" type="video/mp4">
          Browser Anda tidak mendukung pemutaran video.
        </video>
      </div>

      <div class="parchment-paper-card">
        <span class="kesenian-video-source">{{ $stage['label'] }} · BAGIAN {{ $videoPart }} / {{ $pad(count($stage['videos'])) }}</span>
        <h3 class="kesenian-video-title">{{ $videoTitle }} — Bagian {{ $videoPart }}</h3>
        <p class="kesenian-video-description">
          {{ $videoDescription }}
        </p>
      </div>
    </article>
    @endforeach
    </div>
    @else
    <p class="kesenian-video-empty">Video tahap {{ strtolower($stage['label']) }} belum tersedia.</p>
    @endif
  </section>
  @endforeach
  @if (count($unassignedVideoFiles))
    <p class="kesenian-video-empty">Agar video masuk ke tahap yang tepat, cantumkan “pembukaan”, “inti”, atau “penutupan” pada nama file.</p>
  @endif
  @else
  <p class="kesenian-video-empty">Video tutorial belum tersedia. Unggah file MP4 ke folder video Kesenian untuk menampilkannya di sini.</p>
  @endif
  @else
  <!-- DAFTAR ITEM GALERI -->
  <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 7.5rem; position: relative; z-index: 5;">
    @foreach ($entries as $i => $p)
    @php
      $src = Culture::imageUrl($p->image);
      $styleVar = $layouts[$i % count($layouts)];
    @endphp

    <article style="display: flex; flex-wrap: wrap; align-items: center; gap: 2.5rem; flex-direction: {{ $styleVar['order'] }}; margin: {{ $styleVar['margin'] }}; width: 100%; max-width: {{ $styleVar['max_w'] }};">

      <!-- SISI FOTO BESAR (TANPA OUTLINE) -->
      <div style="flex: {{ $styleVar['flex_img'] }}; min-width: 300px; transform: rotate({{ $styleVar['rot'] }}); transition: transform 0.3s ease;">
        <div class="clean-photo-wrapper">
          <span class="clean-photo-badge">
            LEMBAR {{ $pad($i + 1) }} / {{ $pad($total) }}
          </span>
          <a href="{{ $src }}" target="_blank" rel="noopener" aria-label="Buka foto {{ $i + 1 }} ukuran penuh">
            <img src="{{ $src }}" alt="{{ $p->alt }}" loading="{{ $i < 2 ? 'eager' : 'lazy' }}" class="clean-photo-img">
          </a>
        </div>
      </div>

      <!-- SISI DESKRIPSI TEKS (VINTAGE PARCHMENT) -->
      <div style="flex: {{ $styleVar['flex_txt'] }}; min-width: 280px;">
        <div class="parchment-paper-card">

          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
            <span style="color: #7A4E1B; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;">
              DOKUMEN KUNO · {{ $pad($i + 1) }}
            </span>
            @if ($p->group_label)
              <span style="background: rgba(91, 34, 34, 0.12); color: #5B2222; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 4px; font-weight: 600; border: 1px solid rgba(91, 34, 34, 0.2);">
                {{ $p->group_label }}
              </span>
            @endif
          </div>

          <h3 style="color: #5B2222 !important; font-family: 'CormorantUnicase', serif; font-size: 1.5rem; margin-bottom: 0.75rem; margin-top: 0; font-weight: 700;">
            {{ $p->title }}
          </h3>

          @if ($p->lead)
            <p style="color: #3d2417 !important; font-weight: 700; font-size: 0.95rem; border-left: 3px solid #5B2222; padding-left: 0.75rem; margin-bottom: 0.75rem;">
              {{ $p->lead }}
            </p>
          @endif

          <p style="color: #2b1810 !important; font-size: 0.96rem; line-height: 1.7; margin-bottom: 0.75rem;">
            {{ $p->body }}
          </p>

          @if ($p->meta)
            <div style="border-top: 1px dashed rgba(122, 78, 27, 0.3); padding-top: 0.5rem; margin-top: 0.5rem;">
              <p style="color: #7A4E1B !important; font-size: 0.85rem; font-style: italic; margin: 0;">
                {{ $p->meta }}
              </p>
            </div>
          @endif

        </div>
      </div>

    </article>
    @endforeach
  </div>
  @endif

</section>

<style>
/* SEKSI UTAMA DENGAN GRADASI MERAH MARUN (#5B2222) KE HITAM (#000000) */
.naskah-red-black-section {
  position: relative;
  background: linear-gradient(
    180deg,
    #5B2222 0%,
    #3D0A0A 20%,
    #1A0404 60%,
    #000000 100%
  ) !important;
  padding: 4rem 1.5rem 8rem 1.5rem;
  overflow: hidden;
}

/* FOTO BERSIH TANPA OUTLINE */
.clean-photo-wrapper {
  position: relative;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}

.clean-photo-badge {
  position: absolute;
  top: 10px;
  left: 10px;
  background-color: #5B2222;
  color: #CD8500;
  font-size: 0.75rem;
  font-weight: 700;
  padding: 0.35rem 0.8rem;
  border-radius: 6px;
  z-index: 3;
  border: 1px solid rgba(205, 133, 0, 0.5);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.6);
}

.clean-photo-img {
  width: 100%;
  height: 450px;
  object-fit: contain;
  display: block;
  border: none !important;
  outline: none !important;
  background: transparent !important;
  filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.8));
  transition: transform 0.3s ease;
}

.clean-photo-wrapper:hover .clean-photo-img {
  transform: scale(1.03);
}

/* KARTU TEKS KERTAS KUNO */
.parchment-paper-card {
  position: relative;
  background: linear-gradient(135deg, #f4e8c1 0%, #e8d7a7 50%, #dfc890 100%) !important;
  background-image:
    repeating-linear-gradient(
      0deg,
      rgba(122, 78, 27, 0.03) 0px,
      rgba(122, 78, 27, 0.03) 1px,
      transparent 1px,
      transparent 4px
    ),
    linear-gradient(135deg, #f4e8c1 0%, #e8d7a7 50%, #dfc890 100%) !important;
  border: 2px solid #a37c4c;
  border-radius: 8px;
  padding: 2rem;
  box-shadow:
    0 18px 35px rgba(0, 0, 0, 0.65),
    inset 0 0 30px rgba(122, 78, 27, 0.35),
    inset 0 0 5px rgba(91, 34, 34, 0.3);
}

.kesenian-video-list {
  position: relative;
  z-index: 5;
  display: grid;
  gap: clamp(6rem, 10vw, 9rem);
  width: min(1240px, 100%);
  margin: 0 auto;
}

.kesenian-stage + .kesenian-stage {
  margin-top: clamp(4rem, 8vw, 7rem);
  padding-top: clamp(2.5rem, 5vw, 4.5rem);
  border-top: 1px solid rgba(205, 133, 0, 0.55);
}

.kesenian-stage-heading {
  position: relative;
  z-index: 5;
  display: flex;
  align-items: center;
  gap: 1rem;
  max-width: 1240px;
  margin: 0 auto clamp(2rem, 4vw, 3.5rem);
}

.kesenian-stage-heading span {
  flex: none;
  padding: 0.4rem 0.8rem;
  border: 1px solid rgba(205, 133, 0, 0.7);
  border-radius: 999px;
  color: #CD8500;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}

.kesenian-stage-heading h3 {
  margin: 0;
  color: #CD8500 !important;
  font-family: 'CormorantUnicase', serif;
  font-size: clamp(1.8rem, 3vw, 2.5rem);
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.8);
}

.kesenian-stage-heading::after {
  height: 1px;
  flex: 1;
  content: '';
  background: linear-gradient(90deg, rgba(205, 133, 0, 0.55), transparent);
}

.kesenian-video-card {
  display: grid;
  grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
  align-items: center;
  gap: clamp(1.5rem, 4vw, 3rem);
  min-width: 0;
  width: 96%;
}

.kesenian-video-card:nth-child(even) {
  margin-left: auto;
}

.kesenian-video-card .parchment-paper-card {
  padding: clamp(1.5rem, 3vw, 2.5rem);
}

.kesenian-video-frame {
  overflow: hidden;
  aspect-ratio: 16 / 9;
  border: 2px solid #CD8500;
  border-radius: 10px;
  background: #160b08;
  box-shadow: 0 18px 35px rgba(0, 0, 0, 0.65);
  transition: transform 0.3s ease;
}

.kesenian-video-card.is-video-right .kesenian-video-frame {
  grid-column: 2;
  grid-row: 1;
}

.kesenian-video-card.is-video-right .parchment-paper-card {
  grid-column: 1;
  grid-row: 1;
}

.kesenian-video-card:nth-child(4n + 1) .kesenian-video-frame {
  transform: rotate(-1.2deg);
}

.kesenian-video-card:nth-child(4n + 2) .kesenian-video-frame {
  transform: rotate(1.2deg);
}

.kesenian-video-card:nth-child(4n + 3) .parchment-paper-card {
  transform: rotate(-0.8deg);
}

.kesenian-video-card:nth-child(4n) .parchment-paper-card {
  transform: rotate(0.8deg);
}

.kesenian-video-frame video {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: contain;
  border: 0;
  background: #160b08;
}

.kesenian-video-source {
  display: block;
  color: #7A4E1B;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  margin-bottom: 0.75rem;
}

.kesenian-video-title {
  color: #5B2222 !important;
  font-family: 'CormorantUnicase', serif;
  font-size: 1.7rem;
  font-weight: 700;
  margin: 0 0 0.75rem;
}

.kesenian-video-description {
  color: #2b1810 !important;
  font-size: 1.05rem;
  line-height: 1.75;
  margin-bottom: 0;
}

.kesenian-video-empty {
  position: relative;
  z-index: 5;
  max-width: 700px;
  margin: 0 auto;
  color: #f5e6d3 !important;
  text-align: center;
}

@media (max-width: 767.98px) {
  .clean-photo-img {
    height: 320px;
  }

  .kesenian-video-card {
    grid-template-columns: minmax(0, 1fr);
    gap: 1rem;
    width: 100%;
  }

  .kesenian-video-card.is-video-right .kesenian-video-frame,
  .kesenian-video-card.is-video-right .parchment-paper-card {
    grid-column: 1;
  }

  .kesenian-video-card.is-video-right .kesenian-video-frame,
  .kesenian-video-card.is-video-right .parchment-paper-card {
    grid-row: auto;
  }

  .kesenian-video-frame,
  .kesenian-video-card .parchment-paper-card {
    transform: none !important;
  }
}
</style>