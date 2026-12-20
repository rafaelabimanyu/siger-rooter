<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleSubcategory;
use Illuminate\Database\Seeder;

class PillarArticleSeeder extends Seeder
{
    /**
     * Seed the four canonical pillar educational articles idempotently.
     */
    public function run(): void
    {
        $categories = ArticleCategory::query()->pluck('id', 'slug');
        $subcategories = ArticleSubcategory::query()->pluck('id', 'slug');

        $articles = [
            [
                'slug' => 'cara-mengatasi-kitchen-sink-mampet-karena-lemak',
                'title' => 'Mengapa Kitchen Sink Sering Tersumbat Lemak dan Cara Mencegahnya',
                'excerpt' => 'Minyak goreng dan sisa sabun yang ikut terbuang di bak cuci piring mendingin menjadi kerak padat di sepanjang dinding pipa. Penanganan mekanis mengurai kerak ini tanpa merusak pipa.',
                'quick_answer' => 'Kitchen sink paling sering tersumbat karena minyak goreng dan sisa makanan membeku menjadi kerak lemak di pipa bawah lantai. Untuk sumbatan jauh, hindari soda api dan gunakan pembersihan mekanis kabel spiral RIDGID tanpa bongkar keramik.',
                'topic_goal' => 'edukasi',
                'category_slug' => 'edukasi-saluran',
                'subcategory_slug' => 'dapur-kitchen-sink',
                'related_service_slug' => 'jasa-kitchen-sink-mampet',
                'related_area_slug' => 'bandar-lampung',
                'is_ai_illustration' => true,
                'is_featured' => true,
                'meta_title' => 'Atasi Kitchen Sink Mampet Karena Lemak | Siger Rooter',
                'meta_description' => 'Kenali penyebab kerak lemak di pipa bak cuci piring rumah atau dapur usaha dan langkah aman mengurasnya tanpa merusak sambungan PVC.',
                'focus_keyword' => 'kitchen sink mampet karena lemak',
                'faqs' => [
                    [
                        'question' => 'Apakah menyiram air panas cukup untuk menghilangkan lemak di pipa dapur?',
                        'answer' => 'Air hangat hanya membantu di sekitar leher sifon. Minyak yang cair sementara akan kembali membeku lebih jauh di jalur pipa lantai dan memperparah sumbatan.',
                    ],
                    [
                        'question' => 'Mengapa soda api tidak disarankan untuk bak cuci piring mampet?',
                        'answer' => 'Soda api bereaksi eksotermik menghasilkan panas tinggi yang dapat melunakkan sambungan lem PVC, merusak karet seal, bahkan memadat menjadi kerak keras bersama lemak.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Mengapa Lemak Menumpuk di Saluran Dapur

Minyak goreng bekas tumisan dan kuah bersantan terlihat cair saat dibilas dengan air hangat, tetapi kembali membeku begitu melewati pipa dingin di bawah lantai. Seiring waktu, lapisan lemak mengikat ampas makanan dan endapan sabun hingga menyempitkan lubang aliran.

### Tanda Awal Saluran Dapur Mulai Menyempit

- Air bak cuci piring turun melambat lalu berputar pelan sebelum habis.
- Tercium bau asam atau tengik dari lubang pembuangan meskipun saringan atas bersih.
- Sambungan sifon atau pipa di bawah meja dapur rembes karena tekanan balik air.

## Kebiasaan Pencegahan Harian

1. Seka minyak sisa wajan dengan tisu dapur atau koran sebelum dicuci di bak.
2. Gunakan saringan halus di lubang bak cuci untuk menahan butiran nasi dan ampas teh.
3. Untuk dapur kafe atau warung makan, bersihkan bak perangkap lemak (grease trap) secara berkala.

## Kapan Penanganan Mekanis Dibutuhkan

Jika air sudah menggenang penuh atau penyumbatan berada jauh di jalur pipa lantai, soda api berisiko memanaskan dan melunakkan sambungan lem PVC. Kabel spiral mesin rooter RIDGID bekerja menggerus kerak lemak dari dinding dalam pipa tanpa membongkar keramik.
MD,
            ],
            [
                'slug' => 'tanda-saluran-wc-mampet-butuh-mesin-rooter',
                'title' => 'Tanda Saluran WC Mengalami Penyumbatan Sejak Dini',
                'excerpt' => 'Air bilasan kloset yang naik tinggi lalu surut perlahan serta bunyi gelembung dari floor drain kamar mandi menandakan jalur pipa WC mulai menyempit sebelum mampet total.',
                'quick_answer' => 'Ciri awal WC akan mampet total meliputi air kloset naik hampir meluap saat disiram, muncul suara gelembung udara di floor drain, dan pompa karet hanya melancarkan sementara. Kabel spiral RIDGID mengurai sumbatan tanpa menggores porselen.',
                'topic_goal' => 'edukasi',
                'category_slug' => 'edukasi-saluran',
                'subcategory_slug' => 'wc-kamar-mandi',
                'related_service_slug' => 'jasa-wc-mampet',
                'related_area_slug' => 'bandar-lampung',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Tanda WC Mampet Butuh Mesin Rooter | Siger Rooter',
                'meta_description' => 'Pahami ciri awal penyumbatan pada kloset duduk maupun jongkok serta alasan penanganan mekanis RIDGID aman bagi porselen dan pipa.',
                'focus_keyword' => 'tanda saluran wc mampet',
                'faqs' => [
                    [
                        'question' => 'Apakah WC mampet selalu berarti septic tank penuh?',
                        'answer' => 'Tidak selalu. Jika hanya satu kloset yang meluap atau benda padat tersangkut di leher angsa, masalahnya berada di jalur pipa WC dan cukup diurai secara mekanis dengan mesin rooter.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Mengenali Gejala Awal Penyumbatan WC

Saluran WC jarang tersumbat seketika tanpa tanda. Biasanya ada perubahan aliran air beberapa hari sebelum kloset tidak dapat disiram sama sekali.

### Ciri yang Perlu Diperhatikan

- Permukaan air di mangkuk kloset naik hampir ke bibir porselen saat disiram, lalu turun perlahan.
- Terdengar suara gelembung udara dari lubang pembuangan lantai kamar mandi saat flush ditekan.
- Penyedot karet manual hanya melancarkan aliran sementara dan kembali mampet dalam hitungan jam.

## Mengapa Hindari Bahan Kimia Keras untuk WC

Cairan kimia pelarut bersifat korosif terhadap karet seal leher angsa dan dapat menghasilkan panas berlebih di belokan pipa PVC. Jika benda padat atau tisu tebal menyangkut, bahan kimia justru mengeras di sekitar sumbatan.

## Penanganan dengan Kabel Spiral RIDGID

Tim teknisi menelusuri jalur pipa WC memakai mata bor spiral yang sesuai agar benda penyumbat terurai atau tertarik keluar tanpa menggores mangkuk porselen dan tanpa membongkar lantai kamar mandi.
MD,
            ],
            [
                'slug' => 'penyebab-floor-drain-kamar-mandi-lambat-surut',
                'title' => 'Penyebab Floor Drain Kamar Mandi Lambat Surut dan Cara Mengatasinya',
                'excerpt' => 'Genangan air setinggi mata kaki saat mandi umumnya berasal dari gumpalan rambut dan kerak sabun yang tersangkut di belokan pipa tepat di bawah saringan lantai.',
                'quick_answer' => 'Floor drain kamar mandi lambat surut biasanya disebabkan gumpalan rambut, endapan sabun, dan benda kecil di belokan pipa bawah lantai. Pembersihan mekanis menyapu seluruh jalur hingga pertemuan pipa utama.',
                'topic_goal' => 'lokal',
                'category_slug' => 'panduan-layanan-area',
                'subcategory_slug' => 'hunian-kos-lampung',
                'related_service_slug' => 'jasa-floor-drain-mampet',
                'related_area_slug' => 'metro',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Penyebab Floor Drain Lambat Surut | Siger Rooter',
                'meta_description' => 'Ketahui pemicu saluran pembuangan lantai kamar mandi tergenang dan cara pembersihan menyeluruh hingga pipa utama.',
                'focus_keyword' => 'floor drain kamar mandi lambat surut',
                'faqs' => [
                    [
                        'question' => 'Mengapa air mesin cuci ikut naik ke floor drain kamar mandi?',
                        'answer' => 'Karena jalur buangan mesin cuci dan kamar mandi bertemu pada pipa cabang yang sama. Saat bagian hilir menyempit, debit air mesin cuci berbalik naik lewat titik terendah yaitu floor drain.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Sumber Sumbatan di Bawah Saringan Lantai

Membersihkan rambut di bagian tutup saringan atas saja sering kali belum menyelesaikan masalah. Pada banyak rumah dan kamar kos, sumbatan sebenarnya terbentuk beberapa meter di hilir setelah belokan pipa.

### Tiga Pemicu Utama di Kamar Mandi

- Helai rambut panjang yang tersangkut di sambungan T atau belokan 90 derajat.
- Endapan sisa sabun mandi, sampo, dan kerak kapur air yang mengikat kotoran halus.
- Kemasan plastik kecil atau tutup botol yang tidak sengaja jatuh saat penutup floor drain terbuka.

## Langkah Pemeriksaan Awal di Rumah

1. Pastikan tutup saringan terpasang rapat dan bersih dari rambut serta lumut.
2. Periksa apakah air dari wastafel atau mesin cuci ikut naik melalui lubang floor drain.
3. Jika aliran tetap lambat di seluruh kamar mandi, sumbatan sudah mencapai jalur pipa utama menuju bak kontrol.

Untuk kondisi di Kota Metro, Bandar Lampung, maupun kabupaten lain di Lampung, tim kami siap melakukan survei gratis sebelum menyepakati penanganan mekanis.
MD,
            ],
            [
                'slug' => 'cara-kerja-mesin-rooter-ridgid-tanpa-bongkar',
                'title' => 'Apa Itu Mesin Rooter RIDGID dan Kapan Penanganan Mekanis Dibutuhkan',
                'excerpt' => 'Mesin rooter RIDGID menggunakan putaran kabel baja fleksibel untuk menembus belokan pipa dan mengurai sumbatan dari dalam tanpa membongkar keramik lantai.',
                'quick_answer' => 'Mesin rooter RIDGID bekerja memutar kabel spiral baja fleksibel melalui lubang akses pipa yang ada untuk mengikis lemak atau mengait benda penyumbat tanpa membongkar keramik dan tanpa cairan kimia korosif.',
                'topic_goal' => 'layanan',
                'category_slug' => 'teknologi-standar',
                'subcategory_slug' => 'mesin-rooter-ridgid',
                'related_service_slug' => 'jasa-saluran-mampet',
                'related_area_slug' => 'metro',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Cara Kerja Mesin Rooter RIDGID | Siger Rooter',
                'meta_description' => 'Pelajari mekanisme pembersihan pipa tanpa bongkar menggunakan kabel spiral RIDGID untuk rumah tinggal, ruko, dan dapur usaha.',
                'focus_keyword' => 'cara kerja mesin rooter ridgid',
                'faqs' => [
                    [
                        'question' => 'Apakah kabel spiral RIDGID aman untuk pipa PVC rumah tangga?',
                        'answer' => 'Ya. Kabel baja bersifat lentur mengikuti belokan pipa dan dioperasikan oleh 2 teknisi dengan kepala auger yang disesuaikan diameter pipa sehingga dinding PVC tetap aman.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Prinsip Kerja Kabel Spiral Mekanis

Mesin rooter RIDGID menggerakkan kabel baja spiral bertekanan terukur ke dalam pipa melalui lubang akses yang sudah ada, seperti floor drain, leher wastafel, atau bak kontrol. Ujung kabel dipasangi mata pembersih khusus yang berputar mengikis kerak atau mengait benda asing.

### Keunggulan Dibanding Bongkar Lantai

- Lantai keramik rumah, kamar mandi, atau dapur usaha tetap utuh tanpa pekerjaan semen ulang.
- Pengerjaan jauh lebih bersih, cepat, dan langsung diuji aliran airnya bersama pemilik bangunan.
- Aman untuk pipa PVC karena tidak memakai cairan kimia keras yang bersifat korosif.

## Alur Layanan Siger Rooter di Lapangan

1. Konsultasi kendala dan kecamatan lokasi via WhatsApp 24/7.
2. Survei lokasi gratis (estimasi tiba 30-60 menit di Kota Metro dan Bandar Lampung, serta layanan seluruh 15 kabupaten/kota Lampung) dan kesepakatan harga all-in 2 teknisi.
3. Penanganan mekanis memakai mesin rooter RIDGID sampai air mengalir normal.
4. Uji aliran air bersama pelanggan serta garansi pengecekan selama 30 hari.
MD,
            ],
            [
                'slug' => 'bahaya-soda-api-pada-pipa-pvc-saluran-rumah',
                'title' => 'Bahaya Soda Api pada Pipa PVC dan Alternatif Aman Tanpa Bongkar',
                'excerpt' => 'Soda api menghasilkan reaksi panas ekstrem di dalam pipa yang dapat melunakkan lem PVC, merusak karet seal, hingga membuat lemak justru membatu lebih keras.',
                'quick_answer' => 'Soda api (NaOH) berisiko memanaskan dan melunakkan sambungan lem pipa PVC serta bereaksi dengan lemak dapur membentuk gumpalan keras (saponifikasi). Gunakan pembersihan mekanis kabel spiral RIDGID agar pipa tetap awet.',
                'topic_goal' => 'edukasi',
                'category_slug' => 'edukasi-saluran',
                'subcategory_slug' => 'bahaya-kimia-perawatan-pvc',
                'related_service_slug' => 'jasa-saluran-mampet',
                'related_area_slug' => 'bandar-lampung',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Bahaya Soda Api untuk Pipa PVC | Siger Rooter',
                'meta_description' => 'Ketahui risiko fatal menuang soda api ke saluran mampet rumah dan mengapa metode mekanis mesin rooter RIDGID jauh lebih aman bagi pipa PVC.',
                'focus_keyword' => 'bahaya soda api pada pipa pvc',
                'faqs' => [
                    [
                        'question' => 'Apakah soda api bisa melunakkan pipa PVC rumah tangga?',
                        'answer' => 'Ya. Saat bercampur air pada ruang pipa tertutup yang tersumbat, soda api melepaskan panas tinggi yang dapat melemahkan lem sambungan PVC dan mengubah bentuk pipa tipis.',
                    ],
                    [
                        'question' => 'Mengapa saluran sering makin mampet setelah dituang soda api?',
                        'answer' => 'Jika titik sumbatan berisi kerak minyak tebal atau benda padat, soda api yang mengendap bisa mengeras seperti batu sabun di belokan pipa.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Mengapa Soda Api Berisiko bagi Pipa PVC

Banyak pemilik rumah memilih soda api karena dianggap cepat dan murah. Namun reaksi eksotermik soda api bersama air di ruang sempit yang mampet menghasilkan suhu tinggi dan uap korosif.

### Tiga Dampak Utama yang Sering Terjadi di Lapangan

- Sambungan lem PVC dan karet seal leher angsa melunak hingga memicu kebocoran tersembunyi di bawah lantai.
- Lemak dapur yang bereaksi dengan soda api tanpa aliran keluar berubah menjadi kerak padat mirip sabun keras (saponifikasi).
- Benda padat seperti tisu basah, plastik, atau kain tetap tidak larut sehingga bahan kimia tertahan di dalam pipa dan membahayakan kulit serta mata.

## Alternatif Mekanis Tanpa Bahan Kimia

Pembersihan menggunakan kabel spiral baja mesin rooter RIDGID mengurai sumbatan secara fisik tanpa panas berlebih dan tanpa korosi, menjaga umur instalasi pipa rumah dan ruko lebih panjang.
MD,
            ],
            [
                'slug' => 'bedanya-wc-mampet-pipa-vs-septic-tank-penuh',
                'title' => 'Cara Membedakan WC Mampet di Pipa vs Septic Tank Penuh',
                'excerpt' => 'Tidak semua kloset meluap berarti septic tank penuh. Mengenali letak masalah sejak awal menghindarkan Anda dari penanganan yang keliru dan berulang.',
                'quick_answer' => 'Jika hanya satu kloset yang mampet tiba-tiba sementara kamar mandi lain lancar, penyumbatan hampir pasti berada di leher angsa atau jalur pipa WC dan cukup diatasi dengan mesin rooter tanpa perlu sedot septic tank.',
                'topic_goal' => 'kepercayaan',
                'category_slug' => 'teknologi-standar',
                'subcategory_slug' => 'perbandingan-metode-pembersihan',
                'related_service_slug' => 'jasa-wc-mampet',
                'related_area_slug' => 'metro',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Bedanya WC Mampet Pipa vs Septic Tank | Siger Rooter',
                'meta_description' => 'Panduan membedakan gejala penyumbatan pipa WC yang butuh mesin rooter dibandingkan kondisi septic tank penuh agar penanganan tepat sasaran.',
                'focus_keyword' => 'bedanya wc mampet pipa vs septic tank penuh',
                'faqs' => [
                    [
                        'question' => 'Bagaimana tanda paling mudah jika sumbatan hanya di pipa WC?',
                        'answer' => 'Air meluap hanya pada satu kloset setelah ada benda, tisu tebal, atau pembalut masuk, sementara saluran kamar mandi lain tetap mengalir normal.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Ciri Penyumbatan pada Jalur Pipa WC

- Terjadi mendadak pada satu titik kloset tertentu.
- Kloset lain di lantai berbeda atau bak kontrol utama masih mengalir wajar.
- Sering diawali masuknya tisu tebal, pembalut, plastik, atau mainan kecil ke leher angsa.

## Ciri Septic Tank Mulai Penuh

- Seluruh WC di lantai bawah melambat bersamaan selama berminggu-minggu.
- Muncul bau menyengat di sekitar area resapan atau tutup septic tank di halaman.
- Usia pakai septic tank sudah bertahun-tahun tanpa pengurasan berkala.

## Pentingnya Survei Lokasi Gratis Sebelum Tindakan

Tim Siger Rooter melakukan survei lokasi gratis di seluruh Lampung untuk memastikan apakah kendala cukup diselesaikan dengan mesin rooter RIDGID tanpa bongkar keramik.
MD,
            ],
            [
                'slug' => 'panduan-perawatan-grease-trap-kafe-restoran-lampung',
                'title' => 'Jadwal Perawatan Grease Trap untuk Kafe, Warung Makan & Restoran Lampung',
                'excerpt' => 'Dapur usaha kuliner menghasilkan beban minyak berkali lipat dibanding rumah tangga. Tanpa perawatan grease trap rutin, lemak akan lolos menyumbat pipa utama saat jam sibuk.',
                'quick_answer' => 'Grease trap dapur kafe dan restoran sebaiknya dibersihkan rutin setiap 2 hingga 4 minggu tergantung volume masakan agar lemak tidak mengeras ke pipa hilir dan menimbulkan bau tengik di area makan.',
                'topic_goal' => 'segmen',
                'category_slug' => 'panduan-layanan-area',
                'subcategory_slug' => 'dapur-usaha-grease-trap',
                'related_service_slug' => 'jasa-grease-trap',
                'related_area_slug' => 'bandar-lampung',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Perawatan Grease Trap Kafe & Resto | Siger Rooter',
                'meta_description' => 'Panduan jadwal kuras grease trap untuk dapur kafe, warung makan, dan restoran di Bandar Lampung, Metro, serta seluruh Lampung.',
                'focus_keyword' => 'perawatan grease trap kafe restoran lampung',
                'faqs' => [
                    [
                        'question' => 'Apakah Siger Rooter melayani pembersihan grease trap di luar jam ramai usaha?',
                        'answer' => 'Ya. Siger Rooter beroperasi 24/7 setiap hari sehingga jadwal pembersihan grease trap dapat disesuaikan di pagi hari atau malam setelah dapur tutup.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Mengapa Grease Trap Wajib Dirawat Berkala

Bak perangkap lemak (grease trap) bekerja memisahkan minyak dan padatan makanan sebelum air cucian masuk ke pipa pembuangan utama. Saat lapisan lemak di atas melebihi sepertiga kedalaman bak, minyak panas akan langsung terbawa keluar menuju pipa utama.

### Tanda Grease Trap Harus Segera Dikuras

- Tutup bak grease trap mulai merembes air berminyak saat pencucian piring ramai.
- Bau asam dan tengik menyebar ke area dapur hingga ruang makan tamu.
- Air wastafel cuci piring turun sangat lambat meski saringan bak bersih.

## Pembersihan Menyeluruh + Jalur Pipa Keluar

Dua teknisi Siger Rooter mengangkat endapan padat, membilas sekat perangkap lemak, lalu memastikan jalur pipa keluar dari grease trap lancar menggunakan mesin rooter RIDGID.
MD,
            ],
            [
                'slug' => 'saluran-rumah-dataran-rendah-dan-pesisir-lampung',
                'title' => 'Kenapa Pipa Saluran di Wilayah Pesisir & Dataran Rendah Lampung Lebih Cepat Mampet',
                'excerpt' => 'Kontur tanah datar serta campuran pasir halus pesisir mempercepat pengendapan kotoran di pipa pembuangan. Ketahui langkah pencegahan dan perawatan mekanisnya.',
                'quick_answer' => 'Pada wilayah pesisir dan dataran rendah seperti Kalianda, Teluk Betung, Tulang Bawang, hingga Pesisir Barat, kemiringan saluran sering lebih landai sehingga pasir halus, rambut, dan lemak lebih cepat mengendap di pipa utama.',
                'topic_goal' => 'lokal',
                'category_slug' => 'panduan-layanan-area',
                'subcategory_slug' => 'tips-pipa-plumbing-lokal',
                'related_service_slug' => 'jasa-saluran-mampet',
                'related_area_slug' => 'lampung-selatan',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Saluran Pipa Pesisir & Dataran Rendah | Siger Rooter',
                'meta_description' => 'Pahami alasan saluran pembuangan di pesisir dan dataran rendah Lampung rentan mengendap pasir serta lemak, dan cara membersihkannya tanpa bongkar.',
                'focus_keyword' => 'saluran mampet pesisir lampung',
                'faqs' => [
                    [
                        'question' => 'Apakah Siger Rooter menjangkau wilayah pesisir seperti Kalianda, Pesawaran, dan Krui?',
                        'answer' => 'Ya. Siger Rooter melayani seluruh 15 kabupaten/kota Provinsi Lampung dengan zona estimasi kedatangan dan penjadwalan transparan via WhatsApp 24/7.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Tantangan Drainase Pesisir & Dataran Rendah Lampung

Wilayah pesisir Teluk Lampung, Kalianda, Pesawaran, hingga Pesisir Barat membawa butiran pasir halus dari aktivitas sehari-hari ke lubang floor drain. Sementara wilayah dataran rendah seperti Tulang Bawang dan Mesuji kerap memiliki kemiringan saluran gravitasi yang lebih landai.

### Langkah Pencegahan Praktis di Rumah & Penginapan

1. Pasang saringan floor drain berlapis untuk menahan pasir dan rambut sebelum masuk ke leher pipa.
2. Cek bak kontrol halaman setiap 3 sampai 6 bulan, terutama menjelang musim hujan.
3. Hindari membuang minyak goreng dan ampas makanan langsung ke bak cuci piring.

## Solusi Pembersihan Tuntas Tanpa Bongkar

Kabel spiral mekanis RIDGID menyapu endapan pasir, lumpur halus, dan kerak lemak sepanjang pipa hingga pertemuan got utama tanpa perlu membongkar lantai keramik.
MD,
            ],
            [
                'slug' => 'ciri-kemiringan-pipa-plumbing-kurang-tepat',
                'title' => 'Ciri Kemiringan Pipa Plumbing Kurang Tepat yang Membuat Saluran Mampet Berulang',
                'excerpt' => 'Jika saluran baru saja dibersihkan namun kembali tersumbat dalam waktu singkat, masalahnya bisa berasal dari kemiringan pipa (slope) atau terlalu banyak siku tajam 90 derajat.',
                'quick_answer' => 'Saluran yang sering mampet berulang padahal pemakaian wajar menandakan kemiringan pipa kurang ideal (kurang dari 1-2%), pipa melorot di bawah lantai, atau pemasangan sambungan siku 90 derajat terlalu rapat.',
                'topic_goal' => 'layanan',
                'category_slug' => 'teknologi-standar',
                'subcategory_slug' => 'sop-lapangan-garansi',
                'related_service_slug' => 'jasa-instalasi-plumbing',
                'related_area_slug' => 'pringsewu',
                'is_ai_illustration' => true,
                'is_featured' => false,
                'meta_title' => 'Ciri Kemiringan Pipa Plumbing Bermasalah | Siger Rooter',
                'meta_description' => 'Kenali tanda kesalahan kemiringan pipa pembuangan penyebab saluran mampet berulang dan solusi perbaikan plumbing tanpa asal bongkar.',
                'focus_keyword' => 'kemiringan pipa plumbing bermasalah',
                'faqs' => [
                    [
                        'question' => 'Apakah Siger Rooter juga melayani perbaikan instalasi pipa jika diperlukan?',
                        'answer' => 'Ya. Selain pelancaran mekanis mesin RIDGID, Siger Rooter melayani perbaikan sambungan, kebocoran, dan penataan ulang jalur pipa plumbing setelah survei lokasi gratis.',
                    ],
                ],
                'body_markdown' => <<<'MD'
## Mengapa Kemiringan Pipa Menentukan Kelancaran Aliran

Saluran air kotor bekerja mengandalkan gravitasi. Jika pipa terlalu datar, air bergerak lambat meninggalkan endapan lemak dan sabun di dasar pipa. Sebaliknya, belokan siku 90 derajat tajam berturut-turut menjadi titik rawan rambut dan benda kecil tersangkut.

### Tanda Instalasi Pipa Perlu Dievaluasi

- Saluran baru lancar beberapa minggu lalu kembali melambat walau sudah dirawat rutin.
- Terdengar suara aliran air tertahan di tengah jalur pipa saat mesin cuci membuang air.
- Terdapat rembesan lembap di sekitar sambungan dinding atau bak kontrol.

## Survei Jujur & Garansi Pengecekan 30 Hari

Saat survei lokasi gratis, dua teknisi Siger Rooter memeriksa apakah saluran cukup dibersihkan dengan mesin rooter RIDGID atau membutuhkan penyesuaian titik sambungan plumbing agar tuntas jangka panjang.
MD,
            ],
        ];

        $baseTime = now()->subDays(9);

        foreach ($articles as $index => $item) {
            Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'quick_answer' => $item['quick_answer'],
                    'body_markdown' => $item['body_markdown'],
                    'topic_goal' => $item['topic_goal'],
                    'category_id' => $categories[$item['category_slug']] ?? null,
                    'subcategory_id' => $subcategories[$item['subcategory_slug']] ?? null,
                    'related_service_slug' => $item['related_service_slug'],
                    'related_area_slug' => $item['related_area_slug'],
                    'is_ai_illustration' => $item['is_ai_illustration'],
                    'meta_title' => $item['meta_title'],
                    'meta_description' => $item['meta_description'],
                    'focus_keyword' => $item['focus_keyword'],
                    'faqs' => $item['faqs'],
                    'is_published' => true,
                    'is_featured' => $item['is_featured'],
                    'published_at' => $baseTime->copy()->addHours($index * 12),
                ],
            );
        }
    }
}
