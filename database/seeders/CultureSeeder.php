<?php

namespace Database\Seeders;

use App\Models\Culture;
use Illuminate\Database\Seeder;

/*
 * ISI AWAL WEBSITE. Aman dijalankan berulang (data dengan slug yang sama akan diperbarui).
 *
 * MENAMBAH PROVINSI: tambahkan profil tanpa parent_slug. Tambahkan kategori provinsi dengan
 * mengisi parent_slug memakai slug provinsinya. Taruh foto di public/assets/images/cultures/<slug>/,
 * lalu jalankan:
 *     php artisan db:seed --class=CultureSeeder
 * Foto di database ditulis relatif ke public/assets/images/, contoh: 'cultures/bali/pura-01.jpg'.
 */
class CultureSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->cultures() as $i => $data) {
            $entries = $data['entries'];
            unset($data['entries']);

            $culture = Culture::updateOrCreate(
                ['slug' => $data['slug']],
                $data + ['sort_order' => $i + 1]
            );

            $culture->entries()->delete();
            foreach ($entries as $n => $entry) {
                $culture->entries()->create($entry + ['sort_order' => $n + 1]);
            }
        }
    }

    private function cultures(): array
    {
        return [
            // ───────────────────────── JAMBI ─────────────────────────
            [
                'slug'      => 'jambi',
                'name'      => 'Jambi',
                'province'  => 'Provinsi Jambi',
                'tagline'   => 'Jelajahi sejarah, naskah, kesenian, adat istiadat, dan tradisi Jambi.',
                'card_image' => 'cultures/jambi/danau-sipin.webp',

                'hero_title'      => 'Jejak Jambi dalam lembar naskah.',
                'hero_intro'      => 'Dokumenter budaya Jambi lewat foto dan penjelasannya. Bagian pertama: tujuh lembar naskah akta Kesultanan Jambi dari tahun 1886–1887.',
                'hero_cta_label'  => 'Baca naskahnya',
                'hero_image_wide' => 'cultures/jambi/danau-sipin.webp',
                'hero_image_room' => 'cultures/jambi/parallax/langit.png',
                'history_title'   => 'Sejarah Jambi',
                'history_text'    => 'Jambi tumbuh di sepanjang Batanghari, jalur penting yang menghubungkan masyarakat pedalaman dan pesisir. Sejarah kawasan ini terhubung dengan Kerajaan Melayu dan Kesultanan Jambi. Pada abad ke-19, hubungan politik Kesultanan Jambi dengan pemerintah Hindia Belanda terekam dalam dokumen kesultanan. Dari sejarah itu, kita dapat mengenal Jambi melalui naskah dan dokumentasi budayanya.',
                'readings'        => [
                    ['Naskah', '7 halaman'],
                    ['Bahasa', 'Belanda · Melayu'],
                    ['Tahun', '1886–1887'],
                ],

                'intro_heading'    => 'Sejarah tertulis|dalam dua bahasa,|dua aksara',
                'intro_text'       => 'Tujuh lembar salinan akta dari akhir abad ke-19 ini menyimpan satu peristiwa penting Kesultanan Jambi: pengakuan dan pengesahan seorang sultan oleh pemerintah Hindia Belanda. Di setiap halaman, tulisan Belanda berjalan berdampingan dengan tulisan Arab-Melayu (Jawi). Dokumentasi ini mengajak membacanya lembar demi lembar.',
                'intro_link_label' => 'Mulai dari halaman pertama',

                'gallery_label' => 'Naskah',
                'gallery_title' => 'Tujuh lembar,|dua akta',
                'gallery_intro' => 'Gulir untuk membaca. Foto di samping berganti mengikuti penjelasan; klik foto untuk membukanya dalam ukuran penuh.',
                'gallery_note'  => 'Catatan: nama, gelar, dan tanggal dibaca dari tulisan tangan dan masih perlu diverifikasi oleh ahli.',
                'photo_side'    => 'right', // 'right' = foto di kanan, 'left' = foto di kiri

                'about'   => 'Dokumentasi foto dan penjelasan budaya Jambi. Seri pertama membahas naskah akta Kesultanan Jambi, 1886–1887.',
                'sources' => null, // isi nama pemilik arsip / tim dokumentasi / instansi

                'entries' => array (
              0 => 
              array (
                'image' => 'cultures/jambi/naskah-01.jpg',
                'width' => 1204,
                'height' => 1600,
                'group_label' => 'Akta I · Pengakuan dan pengesahan',
                'title' => 'Pembuka akta',
                'lead' => 'Dua bahasa, dua aksara, satu halaman.',
                'body' => 'Halaman pertama memuat judul akta berbahasa Belanda: pengakuan dan pengesahan seorang Pangeran Ratu sebagai Sultan Jambi beserta daerah takluknya. Kolom kanan berisi teks Belanda bertulisan sambung, kolom kiri padanannya dalam aksara Arab-Melayu (Jawi). Teks juga merujuk pada kontrak antara Pemerintah Hindia Belanda dan Kesultanan Jambi yang dibuat pada 1882.',
                'meta' => 'Belanda + Jawi · rujukan 1882',
                'alt' => 'Halaman pertama akta: teks Belanda di kolom kanan, teks Arab-Melayu di kolom kiri',
                'float_slot' => 1,
              ),
              1 => 
              array (
                'image' => 'cultures/jambi/naskah-02.jpg',
                'width' => 1204,
                'height' => 1600,
                'group_label' => 'Akta I · Pengakuan dan pengesahan',
                'title' => 'Sumpah di hadapan Residen',
                'lead' => 'Pengakuan diikrarkan di depan pejabat kolonial.',
                'body' => 'Halaman kedua mencatat bahwa Pangeran Ratu Tjakra Negara bersumpah di hadapan Residen Palembang (tertulis: Gerauld Johannes du Cloux) dan menandatangani ikatan tertulis yang dilampirkan pada akta. Pengakuannya diberikan dengan persetujuan Gubernur Jenderal Hindia Belanda. Tarikh dalam aksara Jawi menyebut bulan Muharram 1304 H.',
                'meta' => 'Oktober 1886 · Muharram 1304 H',
                'alt' => 'Halaman kedua akta berisi sumpah di hadapan Residen Palembang',
                'float_slot' => 2,
              ),
              2 => 
              array (
                'image' => 'cultures/jambi/naskah-03.jpg',
                'width' => 1600,
                'height' => 1204,
                'group_label' => 'Akta I · Pengakuan dan pengesahan',
                'title' => 'Ikrar kesetiaan',
                'lead' => 'Janji menaati perjanjian yang sudah ada.',
                'body' => 'Lembar ini memuat bagian ikrar: janji untuk menaati ketentuan dan perjanjian yang telah dibuat antara Pemerintah Hindia Belanda dan Kesultanan Jambi, serta kesepakatan-kesepakatan yang menyusul. Seperti halaman lain, teks Belanda diikuti padanannya dalam Jawi.',
                'meta' => 'Belanda + Jawi · lanjutan Akta I',
                'alt' => 'Halaman ketiga akta berisi ikrar kesetiaan',
                'float_slot' => NULL,
              ),
              3 => 
              array (
                'image' => 'cultures/jambi/naskah-04.jpg',
                'width' => 1600,
                'height' => 1204,
                'group_label' => 'Akta II · Akta ikatan (verband)',
                'title' => 'Akta ikatan',
                'lead' => 'Akta kedua dimulai di sini.',
                'body' => 'Halaman ini membuka akta kedua, "Acte van verband". Pangeran Ratu Tjakra Negara, dengan nama Sultan Ratu Achmad Dzainoedin bin Sultan Mohamad Fachroedin, bertindak sebagai Sultan Jambi dan daerah takluknya, lalu berjanji setia kepada Raja Belanda dan Gubernur Jenderal Hindia Belanda.',
                'meta' => 'Belanda + Jawi · janji setia',
                'alt' => 'Halaman pembuka akta ikatan (Acte van verband)',
                'float_slot' => NULL,
              ),
              4 => 
              array (
                'image' => 'cultures/jambi/naskah-05.jpg',
                'width' => 1600,
                'height' => 1204,
                'group_label' => 'Akta II · Akta ikatan (verband)',
                'title' => 'Pernyataan dan para saksi',
                'lead' => 'Daftar pembesar yang ikut menyaksikan.',
                'body' => 'Pernyataan ditutup dengan penegasan bahwa akta dibuat di hadapan Residen Palembang dan para pembesar Jambi. Di bagian bawah tertulis deretan nama pangeran kesultanan, sebagian besar bergelar Kesuma, lengkap dengan padanan Jawi di sisi kirinya.',
                'meta' => 'Belanda + Jawi · daftar saksi',
                'alt' => 'Halaman berisi penutup pernyataan dan daftar nama pangeran',
                'float_slot' => NULL,
              ),
              5 => 
              array (
                'image' => 'cultures/jambi/naskah-06.jpg',
                'width' => 1600,
                'height' => 1204,
                'group_label' => 'Akta II · Akta ikatan (verband)',
                'title' => 'Tanda tangan dan cap',
                'lead' => 'Cap Residen berdampingan dengan cap berkaligrafi Arab.',
                'body' => 'Halaman ini bertanggal Djambi, Oktober 1886, dan memuat tanda tangan Residen Palembang beserta cap "Resident van Palembang". Di sisi lain terlihat tanda tangan para pembesar dalam aksara Jawi dan sebuah cap bundar berkaligrafi Arab dengan angka tahun 1304 H, yang diduga cap kesultanan.',
                'meta' => 'Oktober 1886 · 1304 H',
                'alt' => 'Halaman tanda tangan dengan cap Residen Palembang dan cap bundar berkaligrafi Arab',
                'float_slot' => NULL,
              ),
              6 => 
              array (
                'image' => 'cultures/jambi/naskah-07.jpg',
                'width' => 1204,
                'height' => 1600,
                'group_label' => 'Akta II · Akta ikatan (verband)',
                'title' => 'Pengesahan Gubernur Jenderal',
                'lead' => 'Tiga bulan kemudian, akta resmi disahkan.',
                'body' => 'Halaman terakhir menyebut nama dan gelar Sultan Ratu Achmad Dzainoedin bin Sultan Mohamad Fachroedin, dengan keterangan dibuat di Djambi pada 7 Oktober 1886 oleh Residen Palembang. Di bagian bawah, Gubernur Jenderal Hindia Belanda menyatakan kedua akta disetujui dan disahkan pada 13 Januari 1887, ditandatangani Sekretaris Umum atas perintahnya.',
                'meta' => '13 Januari 1887',
                'alt' => 'Halaman penutup: tanda tangan Residen Palembang dan pengesahan Gubernur Jenderal',
                'float_slot' => 3,
              ),
            ),
            ],

            [
                'slug'       => 'kesenian',
                'name'       => 'Kesenian',
                'parent_slug' => 'jambi',
                'province'   => 'Provinsi Jambi',
                'tagline'    => 'Mengenal Tari Sekapur Sirih, tarian penyambutan dari Jambi.',
                'card_image' => 'cultures/kesenian/tari-sekapur-sirih.webp',

                'hero_title'      => 'Tari Sekapur Sirih',
                'hero_intro'      => 'Tari penyambutan dari Jambi yang menyampaikan keramahan dan penghormatan kepada tamu.',
                'hero_cta_label'  => 'Lihat dokumentasi',
                'hero_image_wide' => 'cultures/BG AWAL KESENIAN/penaridanpanggung.png',
                'hero_image_room' => 'cultures/jambi/hero-ruang.jpg',
                'readings'        => [
                    ['Kategori', 'Kesenian'],
                    ['Daerah', 'Jambi'],
                    ['Tari', 'Sekapur Sirih'],
                ],

                'intro_heading'    => 'Sambutan|dalam gerak dan sirih',
                'intro_text'       => 'Tari Sekapur Sirih dikenal sebagai tarian penyambutan dari Jambi. Gerak para penari menyampaikan keramahan dan penghormatan kepada tamu.',
                'intro_link_label' => 'Lihat dokumentasi tari',

                'gallery_label' => 'Galeri Kesenian',
                'gallery_title' => 'Kesenian|Jambi',
                'gallery_intro' => 'Dokumentasi Tari Sekapur Sirih, tarian penyambutan dari Jambi.',
                'gallery_note'  => null,
                'photo_side'    => 'right',

                'about'   => 'Halaman ini mengenalkan Tari Sekapur Sirih melalui dokumentasi visual.',
                'sources' => null,

                'entries' => [
                    [
                        'image'       => 'cultures/kesenian/tari-sekapur-sirih.webp',
                        'width'       => 800,
                        'height'      => 450,
                        'group_label' => 'Kesenian Jambi',
                        'title'       => 'Tarian penyambutan',
                        'lead'        => 'Gerak tari sebagai ungkapan keramahan.',
                        'body'        => 'Tari Sekapur Sirih merupakan tarian penyambutan yang dikenal dari Jambi. Foto ini mendokumentasikan para penari saat membawakan tarian tersebut.',
                        'meta'        => 'Tari tradisional · Jambi',
                        'alt'         => 'Para penari Tari Sekapur Sirih membawakan tarian bersama',
                        'float_slot'  => 1,
                    ],
                ],
            ],
            $this->adatIstiadat(),
            $this->jambiCategory(
                'tradisi',
                'Tradisi',
                'Contoh Tari Sekapur Sirih; dokumentasi tradisi Jambi lainnya akan ditambahkan.',
                'cultures/kesenian/tari-sekapur-sirih.webp',
                [
                    [
                        'image' => 'cultures/kesenian/tari-sekapur-sirih.webp',
                        'title' => 'Tari Sekapur Sirih',
                        'lead' => 'Contoh tarian penyambutan dari Jambi.',
                        'body' => 'Foto contoh Tari Sekapur Sirih, tarian penyambutan yang dikenal dari Jambi. Dokumentasi tradisi lainnya akan ditambahkan.',
                        'alt' => 'Para penari Tari Sekapur Sirih membawakan tarian bersama',
                    ],
                ]
            ),
        ];
    }

    /**
     * ADAT ISTIADAT JAMBI. Foto ada di public/assets/images/cultures/BG ADAT DAN TRADISI/.
     * - hero_image_wide  = foto layar pertama (full_pict.png)
     * - parallax layar kedua (latar belakang, para wanita, latar awal) diatur di
     *   resources/views/culture/partials/hero.blade.php  ($parallaxSets['adat-istiadat'])
     * - 'entries' = foto dokumentasi + paragrafnya; otomatis ikut tampil di Galeri.
     */
    private function adatIstiadat(): array
    {
        $dir = 'cultures/BG ADAT DAN TRADISI/';
        $tagline = 'Busana pengantin Jambi, dari baju kurung beludru, songket, hiasan kepala, hingga selop bersulam emas.';

        $entry = fn (string $file, string $group, string $title, string $lead, string $body, string $meta, string $alt, ?int $slot = null) => [
            'image'       => $dir . $file,
            'width'       => 1080,
            'height'      => 1350,
            'group_label' => $group,
            'title'       => $title,
            'lead'        => $lead,
            'body'        => $body,
            'meta'        => $meta,
            'alt'         => $alt,
            'float_slot'  => $slot,
        ];

        return [
            'slug'        => 'adat-istiadat',
            'parent_slug' => 'jambi',
            'name'        => 'Adat Istiadat',
            'province'    => 'Provinsi Jambi',
            'tagline'     => $tagline,
            'card_image'  => $dir . 'full_pict.png',

            'hero_title'      => 'Busana pengantin adat Jambi',
            'hero_intro'      => 'Dokumentasi busana, hiasan kepala, dan alas kaki pengantin Jambi: beludru merah, songket, dan sulaman benang emas.',
            'hero_cta_label'  => 'Lihat dokumentasi',
            'hero_image_wide' => $dir . 'full_pict.png',
            'hero_image_room' => 'cultures/jambi/parallax/langit.png',
            'readings'        => [
                ['Kategori', 'Adat istiadat'],
                ['Daerah', 'Jambi'],
                ['Dokumentasi', '7 foto'],
            ],

            'intro_heading'    => 'Bersolek untuk hari|pernikahan,|dalam adat Jambi',
            'intro_text'       => 'Pada adat Jambi, busana pengantin bukan sekadar pakaian. Beludru, songket, dan hiasan emas dipakai bersama sebagai tanda kehormatan bagi kedua mempelai. Halaman ini memotret busana pengantin pria dan wanita, hiasan kepala, hingga selop, satu per satu.',
            'intro_link_label' => 'Lihat dokumentasi busana',

            'gallery_label' => 'Galeri Adat Istiadat',
            'gallery_title' => 'Busana pengantin|Jambi',
            'gallery_intro' => 'Gulir untuk membaca. Foto di samping berganti mengikuti penjelasan; klik foto untuk membukanya dalam ukuran penuh.',
            'gallery_note'  => 'Catatan: keterangan disusun dari ciri yang tampak pada foto dan sumber umum tentang busana pengantin Melayu Jambi. Nama istilah dan maknanya perlu dicocokkan dengan narasumber adat.',
            'photo_side'    => 'right',

            'about'   => $tagline,
            'sources' => null,

            'entries' => [
                $entry(
                    'baju adat pengantin pria.png',
                    'Busana pengantin · Pria',
                    'Busana pengantin pria',
                    'Beludru merah bersulam emas, dipadukan celana dan kain songket.',
                    'Busana pengantin pria Jambi pada foto ini terdiri dari baju kurung tanggung berbahan beludru merah dengan sulaman benang emas di dada, bahu, dan tepi lengan. Di bawahnya dikenakan celana berhias emas pada ujungnya, lalu kain songket dililitkan di pinggang sebagai sarung pendek. Pada pengantin pria Jambi, perlengkapan ini biasanya dilengkapi sabuk, keris, dan penutup kepala.',
                    'Baju kurung tanggung · songket',
                    'Busana pengantin pria Jambi: baju beludru merah bersulam emas, celana, dan kain songket',
                ),
                $entry(
                    'baju adat pengantin wanita.png',
                    'Busana pengantin · Wanita',
                    'Busana pengantin wanita',
                    'Baju kurung dengan selempang warna-warni dan kain songket panjang.',
                    'Pengantin wanita mengenakan baju kurung tanggung dengan lengan panjang, berpadu kain songket yang jatuh sampai mata kaki. Selempang berwarna merah, kuning, dan hijau diikat di pinggang sehingga menjadi titik warna pada busana yang berdasar merah. Kain songket, menurut berbagai uraian busana Melayu Jambi, melambangkan keagungan perempuan yang mengenakannya.',
                    'Baju kurung · songket · selempang',
                    'Busana pengantin wanita Jambi: baju kurung merah dengan selempang warna-warni dan kain songket panjang',
                ),
                $entry(
                    'baju adat pengantin.png',
                    'Busana pengantin · Pasangan',
                    'Pengantin pria dan wanita',
                    'Dua busana yang saling melengkapi dalam satu pasangan.',
                    'Foto ini menyandingkan busana pengantin pria dan wanita lengkap dengan hiasan kepala dan selopnya. Warna dasar merah beludru dan sulaman emas dipakai pada keduanya, sehingga pasangan tampil serasi. Perbedaannya terletak pada potongan: pria memakai celana dengan kain songket di pinggang, wanita memakai kain songket panjang dengan selempang di pinggang.',
                    'Pasangan pengantin · Jambi',
                    'Busana pengantin pria dan wanita Jambi berdampingan lengkap dengan hiasan kepala dan selop',
                    1,
                ),
                $entry(
                    'hiasan kepaka pengantin wanita.png',
                    'Hiasan kepala · Wanita',
                    'Mahkota pengantin wanita',
                    'Rangkaian bunga emas dengan untaian yang menjuntai.',
                    'Hiasan kepala pengantin wanita berbentuk mahkota dari rangkaian bunga berwarna emas yang tersusun melebar ke kiri dan kanan. Di kedua sisinya menjuntai untaian bunga kecil berwarna kuning, hijau, dan merah yang bergoyang saat kepala bergerak. Berbagai sumber menyebut mahkota sebagai bagian dari perhiasan pengantin wanita Jambi, bersama kalung bersusun, pending, dan gelang.',
                    'Mahkota · perhiasan emas',
                    'Mahkota emas pengantin wanita Jambi dengan untaian bunga yang menjuntai',
                    2,
                ),
                $entry(
                    'hiasan kepala pengantin pria.png',
                    'Hiasan kepala · Pria',
                    'Penutup kepala pengantin pria',
                    'Beludru merah dengan sulaman bunga emas.',
                    'Penutup kepala pengantin pria dibuat dari beludru merah yang dilipat meruncing ke atas, lalu disulam benang emas bermotif bunga dan sulur. Bagian pinggirnya diberi pita sulaman yang membentuk garis tegas. Pada busana pengantin pria Jambi, penutup kepala biasa disebut lacak; warnanya selaras dengan baju dan celana sehingga seluruh busana tampak sepadan.',
                    'Penutup kepala · beludru bersulam',
                    'Penutup kepala pengantin pria Jambi dari beludru merah dengan sulaman bunga emas',
                    3,
                ),
                $entry(
                    'sepatu adat pengantin pria.png',
                    'Alas kaki · Pria',
                    'Selop pengantin pria',
                    'Alas kaki datar dari beludru merah bersulam emas.',
                    'Alas kaki pengantin pria berupa selop datar dari beludru merah yang disulam benang emas bermotif bunga di bagian atasnya. Motif dan warnanya mengulang busana, sehingga selop menjadi penutup yang sepadan dari kepala sampai kaki. Selop disebut dalam banyak uraian sebagai pelengkap busana pengantin Melayu Jambi.',
                    'Selop · beludru bersulam',
                    'Sepasang selop pengantin pria Jambi dari beludru merah dengan sulaman emas',
                ),
                $entry(
                    'sepatu adat pengantin wanita.png',
                    'Alas kaki · Wanita',
                    'Selop pengantin wanita',
                    'Bentuk serupa, dengan tumit kecil.',
                    'Selop pengantin wanita memakai bahan dan sulaman yang sama dengan selop pria, yaitu beludru merah dengan motif bunga dari benang emas. Bedanya, bentuknya lebih ramping dan diberi tumit kecil sehingga serasi dengan kain songket panjang yang menjuntai sampai ke mata kaki.',
                    'Selop · beludru bersulam',
                    'Sepasang selop pengantin wanita Jambi dari beludru merah dengan sulaman emas dan tumit kecil',
                ),
            ],
        ];
    }

    private function jambiCategory(string $slug, string $name, string $tagline, string $image, array $entries): array
    {
        return [
            'slug' => $slug,
            'parent_slug' => 'jambi',
            'name' => $name,
            'province' => 'Provinsi Jambi',
            'tagline' => $tagline,
            'card_image' => $image,
            'hero_title' => $name . ' Jambi',
            'hero_intro' => $tagline,
            'hero_cta_label' => 'Lihat dokumentasi',
            'hero_image_wide' => $image,
            'hero_image_room' => 'cultures/jambi/parallax/langit.png',
            'readings' => [
                ['Kategori', $name],
                ['Daerah', 'Jambi'],
            ],
            'intro_heading' => $name . '|Jambi',
            'intro_text' => $tagline,
            'intro_link_label' => 'Lihat dokumentasi',
            'gallery_label' => 'Galeri ' . $name,
            'gallery_title' => $name . '|Jambi',
            'gallery_intro' => $tagline,
            'gallery_note' => 'Foto contoh untuk rancangan awal; keterangan tambahan akan dilengkapi dari sumber yang sesuai.',
            'photo_side' => 'right',
            'about' => $tagline,
            'sources' => null,
            'entries' => array_map(function (array $entry) use ($name) {
                return $entry + [
                    'width' => 1280,
                    'height' => 720,
                    'group_label' => $name . ' Jambi',
                    'meta' => 'Foto contoh · Jambi',
                    'float_slot' => null,
                ];
            }, $entries),
        ];
    }
}
