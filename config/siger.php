<?php

return [
    'indexing_enabled' => filter_var(env('SIGER_INDEXING_ENABLED', false), FILTER_VALIDATE_BOOL),

    'indexnow_key' => env('SIGER_INDEXNOW_KEY', ''),

    'analytics' => [
        'ga4_id' => env('SIGER_GA4_ID'),
        'gtm_id' => env('SIGER_GTM_ID'),
    ],

    'brand' => [
        'name' => 'Siger Rooter',
        'display_name' => 'Siger Rooter | Jasa Pelancaran Pipa & Saluran Mampet Lampung',
        'tagline' => 'Pelancaran Pipa Tanpa Bongkar · Mekanis RIDGID 24/7',
        'tagline_alt' => 'Jasa Pelancaran Pipa Mekanis RIDGID · 24/7 Seluruh Lampung',
        'logo_path' => '',
        'hero_bg_path' => '',
        'hours' => 'Buka Setiap Hari · 24 Jam (24/7)',
        'eta' => '30-60 menit',
        'warranty' => 'Garansi pengecekan 30 hari',
        'equipment' => 'Mesin Rooter RIDGID',
    ],

    'social' => [
        'instagram' => '',
        'tiktok' => '',
        'facebook' => '',
    ],

    'contact' => [
        'phone_display' => '+62 813-7011-973',
        'tel_href' => 'tel:+628137011973',
        'whatsapp_number' => '628137011973',
        'lead_notify_email' => env('SIGER_LEAD_NOTIFY_EMAIL', ''),
        'whatsapp_url' => 'https://wa.me/628137011973',
        'address' => 'Jl. Pingled, Margodadi, Kec. Metro Selatan, Kota Metro, Lampung 34121',
        'maps_url' => 'https://maps.app.goo.gl/DLoCyEpz1ML5ZoJPA',
        'maps_caption' => 'Margodadi, Metro Selatan · Buka 24/7',
        'latitude' => -5.1436,
        'longitude' => 105.3075,
    ],

    'navigation' => [
        [
            'label' => 'Layanan',
            'route' => 'services.index',
            'params' => [],
            'patterns' => ['services.*'],
        ],
        [
            'label' => 'Area Lampung',
            'route' => 'areas.index',
            'params' => [],
            'patterns' => ['areas.*'],
        ],
        [
            'label' => 'Cara Kerja',
            'route' => 'how-it-works',
            'params' => [],
            'patterns' => ['how-it-works'],
        ],
        [
            'label' => 'Artikel',
            'route' => 'articles.index',
            'params' => [],
            'patterns' => ['articles.*'],
        ],
        [
            'label' => 'Tentang Kami',
            'route' => 'about.index',
            'params' => [],
            'patterns' => ['about.*'],
        ],
    ],

    'workflow_steps' => [
        [
            'number' => '01',
            'title' => 'Kirim kondisi saluran dan kecamatan lewat WhatsApp',
            'description' => 'Hubungi +62 813-7011-973 (buka 24/7), sebutkan jenis saluran yang mampet dan lokasi kecamatan Anda di seluruh 15 kabupaten/kota Provinsi Lampung.',
        ],
        [
            'number' => '02',
            'title' => 'Survei gratis dan kesepakatan estimasi all-in',
            'description' => 'Survei lokasi 100% gratis dengan estimasi tiba mulai 30-60 menit di Metro & Bandar Lampung (serta same-day/terjadwal se-Lampung). Harga per titik atau borongan sudah all-in 2 teknisi dan transportasi.',
        ],
        [
            'number' => '03',
            'title' => 'Penanganan mekanis mesin RIDGID oleh 2 teknisi',
            'description' => 'Dua teknisi menangani penyumbatan memakai kabel spiral mesin rooter RIDGID secara bersih dan terkendali tanpa bongkar keramik dan tanpa bahan kimia keras.',
        ],
        [
            'number' => '04',
            'title' => 'Uji aliran bersama dan garansi pengecekan 30 hari',
            'description' => 'Aliran air diuji langsung bersama pelanggan sebelum pekerjaan selesai, disertai garansi pengecekan selama 30 hari.',
        ],
    ],

    'commitments' => [
        'Buka setiap hari 24 jam (24/7) melayani seluruh 15 kabupaten/kota Provinsi Lampung dengan zona estimasi kedatangan jujur.',
        'Survei lokasi gratis dan harga transparan (per titik atau borongan via WA) sudah termasuk jasa 2 teknisi dan transportasi.',
        'Menggunakan mesin rooter RIDGID berstandar mekanis dengan uji aliran langsung bersama pelanggan dan garansi pengecekan 30 hari.',
        'Dokumentasi lapangan hanya ditayangkan atas izin pelanggan tanpa wajah, pelat nomor kendaraan, maupun alamat rumah lengkap.',
    ],

    'eta_zones' => [
        1 => [
            'label' => 'Zona 1 · Prioritas Cepat',
            'eta' => '30-60 menit',
            'description' => 'Keberangkatan langsung dari basis Metro Selatan dan koridor utama Bandar Lampung.',
        ],
        2 => [
            'label' => 'Zona 2 · Same-Day Lampung',
            'eta' => '1-2 jam / hari sama',
            'description' => 'Layanan hari yang sama melalui jalur utama penghubung antar-kabupaten Lampung.',
        ],
        3 => [
            'label' => 'Zona 3 · Penjadwalan Lampung',
            'eta' => 'Penjadwalan hari sama / terdekat via WA',
            'description' => 'Dijadwalkan bersama operator sesuai jarak tempuh dari basis Metro Selatan dengan estimasi all-in transparan.',
        ],
    ],

    'sop_pillars' => [
        [
            'number' => '01',
            'title' => 'Survei Lokasi 100% Gratis',
            'description' => 'Teknisi memeriksa kondisi akses pipa, titik sumbatan, dan bak kontrol terlebih dahulu sebelum pekerjaan dimulai.',
        ],
        [
            'number' => '02',
            'title' => 'Kesepakatan Estimasi All-In',
            'description' => 'Estimasi biaya per titik atau borongan disepakati di awal, sudah mencakup jasa 2 teknisi dan transportasi tanpa biaya tersembunyi.',
        ],
        [
            'number' => '03',
            'title' => 'Pembersihan Mekanis RIDGID Tanpa Bongkar',
            'description' => 'Kabel spiral baja fleksibel mengurai lemak, rambut, atau benda padat di dalam pipa tanpa membongkar keramik dan tanpa bahan kimia korosif.',
        ],
        [
            'number' => '04',
            'title' => 'Uji Aliran Bersama & Area Kerja Bersih',
            'description' => 'Sebelum pekerjaan selesai, aliran air diuji berulang bersama pelanggan dan area sekitar saluran dibersihkan kembali.',
        ],
        [
            'number' => '05',
            'title' => 'Garansi Pengecekan 30 Hari',
            'description' => 'Dilengkapi garansi pengecekan selama 30 hari apabila saluran yang sama kembali mengalami gejala tersumbat.',
        ],
    ],

    'comparison_rows' => [
        [
            'aspect' => 'Metode Penanganan',
            'siger' => 'Mekanis memakai mesin rooter spiral baja RIDGID; aman bagi dinding dan sambungan pipa PVC.',
            'conventional' => 'Sering memakai soda api/cairan kimia korosif atau langsung membongkar lantai keramik.',
        ],
        [
            'aspect' => 'Dampak ke Keramik & Lantai',
            'siger' => 'Tanpa bongkar keramik dan minim kerusakan pada properti rumah atau tempat usaha.',
            'conventional' => 'Berisiko merusak ubin, menimbulkan biaya tukang bangunan tambahan, dan meninggalkan puing.',
        ],
        [
            'aspect' => 'Biaya Survei & Transparansi',
            'siger' => 'Survei lokasi 100% gratis; estimasi all-in sudah termasuk jasa 2 teknisi dan transportasi.',
            'conventional' => 'Sering mengenakan biaya kunjungan terpisah atau tambahan biaya transportasi di akhir.',
        ],
        [
            'aspect' => 'Jumlah Personel Lapangan',
            'siger' => 'Selalu 2 teknisi agar pengoperasian mesin, keamanan kabel, dan pembersihan area lebih terkendali.',
            'conventional' => 'Umumnya dikerjakan 1 orang dengan alat manual terbatas sehingga rawan sumbatan tertinggal.',
        ],
        [
            'aspect' => 'Uji Aliran & Garansi',
            'siger' => 'Uji aliran air bersama pelanggan sebelum selesai + garansi pengecekan 30 hari.',
            'conventional' => 'Jarang disertai pengujian aliran menyeluruh dan umumnya tanpa jaminan pengecekan ulang.',
        ],
    ],

    'services' => [
        'jasa-saluran-mampet' => [
            'order' => 1,
            'slug' => 'jasa-saluran-mampet',
            'name' => 'Saluran Air Mampet Umum',
            'short_name' => 'Saluran Air Umum',
            'summary' => 'Penanganan saluran pembuangan rumah, kos, ruko, dan bangunan usaha yang melambat atau menggenang memakai mesin rooter RIDGID tanpa bongkar.',
            'ideal_for' => 'Rumah tinggal, kos-kosan, ruko, dan saluran pembuangan utama halaman.',
            'process_summary' => 'Kabel spiral fleksibel RIDGID dimasukkan melalui titik akses atau bak kontrol untuk mengurai sumbatan endapan padat hingga aliran lancar kembali.',
            'symptoms' => [
                'Air buangan dari beberapa titik rumah keluar ke halaman atau bak kontrol secara bersamaan.',
                'Aliran got dalam rumah melambat deras saat hujan atau saat mesin cuci membuang air.',
                'Muncul bau menyengat dari saluran pembuangan walau kamar mandi baru saja dibersihkan.',
                'Genangan muncul berulang setelah disiram air panas atau cairan pembersih biasa.',
            ],
            'related_slugs' => ['jasa-floor-drain-mampet', 'jasa-kitchen-sink-mampet', 'jasa-instalasi-plumbing'],
        ],
        'jasa-wc-mampet' => [
            'order' => 2,
            'slug' => 'jasa-wc-mampet',
            'name' => 'WC / Kloset Mampet',
            'short_name' => 'WC / Kloset Mampet',
            'summary' => 'Pembersihan sumbatan pada kloset duduk maupun jongkok secara mekanis dengan kabel spiral RIDGID tanpa bahan kimia keras yang merusak pipa.',
            'ideal_for' => 'Kloset duduk maupun jongkok di rumah, penginapan, kos, kantor, dan tempat usaha.',
            'process_summary' => 'Tim menelusuri leher angsa dan jalur pipa WC dengan mata bor kabel spiral yang tepat tanpa merusak porselen kloset maupun membongkar keramik.',
            'symptoms' => [
                'Air bilasan kloset naik tinggi hampir meluap lalu turun sangat lambat.',
                'Terdengar bunyi gelembung udara (gluk-gluk) dari floor drain saat kloset disiram.',
                'Benda padat, tisu tebal, atau sisa pembersih tersangkut di belokan pipa.',
                'WC lantai bawah meluap saat kamar mandi di lantai atas digunakan.',
            ],
            'related_slugs' => ['jasa-floor-drain-mampet', 'jasa-saluran-mampet', 'jasa-instalasi-plumbing'],
        ],
        'jasa-kitchen-sink-mampet' => [
            'order' => 3,
            'slug' => 'jasa-kitchen-sink-mampet',
            'name' => 'Kitchen Sink / Saluran Dapur',
            'short_name' => 'Kitchen Sink / Dapur',
            'summary' => 'Penguraian kerak lemak, minyak goreng, dan sisa makanan pada bak cuci piring rumah tangga maupun dapur usaha kuliner.',
            'ideal_for' => 'Dapur rumah tangga, warung makan, kafe, restoran, dan katering.',
            'process_summary' => 'Mesin rooter RIDGID menghancurkan gumpalan lemak beku (fatberg) di sepanjang dinding dalam pipa sehingga diameter saluran kembali lega.',
            'symptoms' => [
                'Air bak cuci piring menggenang penuh saat mencuci peralatan masak.',
                'Pipa di bawah meja dapur rembes karena tekanan balik air dari sumbatan hilir.',
                'Lemak putih mengeras terlihat di sekitar saringan atau leher pipa pembuangan.',
                'Bau asam dan anyir keluar dari lubang wastafel dapur meski bak terlihat kosong.',
            ],
            'related_slugs' => ['jasa-grease-trap', 'jasa-saluran-mampet', 'jasa-floor-drain-mampet'],
        ],
        'jasa-floor-drain-mampet' => [
            'order' => 4,
            'slug' => 'jasa-floor-drain-mampet',
            'name' => 'Floor Drain Kamar Mandi',
            'short_name' => 'Floor Drain Kamar Mandi',
            'summary' => 'Mengatasi saringan pembuangan lantai kamar mandi yang lambat surut akibat tumpukan rambut, sisa sabun, dan endapan kerak.',
            'ideal_for' => 'Kamar mandi rumah, kos mahasiswa, area cuci, dan ruang bilas usaha.',
            'process_summary' => 'Setelah membuka penutup saringan, kabel mekanis menyapu gumpalan rambut dan kerak sabun sampai titik pertemuan pipa utama.',
            'symptoms' => [
                'Lantai kamar mandi tergenang setinggi mata kaki setiap kali mandi.',
                'Saringan sudah dibersihkan di bagian atas tetapi air tetap tidak mau turun.',
                'Air berbusa naik kembali dari floor drain saat wastafel atau mesin cuci digunakan.',
                'Kerak sabun mengeras menyumbat leher pipa tepat di bawah keramik.',
            ],
            'related_slugs' => ['jasa-wc-mampet', 'jasa-saluran-mampet', 'jasa-kitchen-sink-mampet'],
        ],
        'jasa-grease-trap' => [
            'order' => 5,
            'slug' => 'jasa-grease-trap',
            'name' => 'Pembersihan Grease Trap',
            'short_name' => 'Grease Trap Usaha',
            'summary' => 'Pengurasan dan perawatan bak perangkap lemak (grease trap) secara berkala untuk dapur kafe, restoran, hotel, dan warung makan.',
            'ideal_for' => 'Dapur kafe, restoran, warung makan, hotel, kantin, dan usaha kuliner.',
            'process_summary' => 'Lapisan lemak padat diangkat bersih, ruang sekat bak dibilas, dan jalur pipa keluar menuju saluran utama dipastikan lancar dengan mesin RIDGID.',
            'symptoms' => [
                'Lapisan minyak dan lemak menebal di permukaan bak perangkap hingga menyumbat lubang keluar.',
                'Dapur usaha tercium bau tengik kuat yang mengganggu area makan pelanggan.',
                'Air cucian dapur meluap dari tutup bak grease trap saat jam sibuk.',
                'Belum ada jadwal pembersihan berkala sehingga pipa sesudah bak ikut mengerak.',
            ],
            'related_slugs' => ['jasa-kitchen-sink-mampet', 'jasa-saluran-mampet', 'jasa-instalasi-plumbing'],
        ],
        'jasa-instalasi-plumbing' => [
            'order' => 6,
            'slug' => 'jasa-instalasi-plumbing',
            'name' => 'Instalasi & Perbaikan Plumbing',
            'short_name' => 'Instalasi Plumbing',
            'summary' => 'Pemasangan jalur pipa air bersih maupun pembuangan baru serta perbaikan titik sambungan atau kebocoran instalasi plumbing.',
            'ideal_for' => 'Renovasi kamar mandi/dapur, perbaikan kebocoran pipa, dan penataan ulang jalur buangan.',
            'process_summary' => 'Tim mengecek kemiringan saluran, kondisi sambungan PVC/fitting, lalu memasang atau mengganti jalur bermasalah agar aliran gravitasi optimal.',
            'symptoms' => [
                'Kemiringan pipa lama kurang baik sehingga kotoran sering mengendap di tengah jalur.',
                'Sambungan pipa di bawah wastafel, bak kontrol, atau dinding mengalami rembes.',
                'Butuh penambahan titik pembuangan baru untuk mesin cuci, dapur, atau kamar mandi.',
                'Keran, stop kran, atau sambungan pipa air bersih bertekanan bermasalah.',
            ],
            'related_slugs' => ['jasa-saluran-mampet', 'jasa-kitchen-sink-mampet', 'jasa-wc-mampet'],
        ],
    ],

    'areas' => [
        'cities' => [
            'bandar-lampung' => [
                'slug' => 'bandar-lampung',
                'name' => 'Kota Bandar Lampung',
                'short_name' => 'Bandar Lampung',
                'eta' => '30-60 menit',
                'is_base' => false,
                'summary' => 'Layanan prioritas penuh untuk seluruh 20 kecamatan di Kota Bandar Lampung dengan estimasi tiba mulai 30-60 menit.',
                'intro' => 'Permukiman padat, kos-kosan sekitar kampus, ruko perkantoran, hingga dapur usaha kuliner di Bandar Lampung sering menghadapi sumbatan lemak dapur, tumpukan rambut kamar mandi, dan saluran WC meluap. Tim kami siaga 24/7 dengan survei gratis.',
                'local_challenges' => [
                    'Jalur pipa pembuangan antar-rumah atau ruko yang sempit dan banyak belokan tajam.',
                    'Penumpukan lemak dapur usaha kuliner di kawasan komersial dan kos padat.',
                    'Saluran floor drain dan WC kos mahasiswa yang membutuhkan penanganan cepat tanpa bongkar lantai.',
                ],
                'districts' => [
                    'kedaton' => [
                        'slug' => 'kedaton',
                        'name' => 'Kedaton',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Kawasan Kedaton dipenuhi rumah tinggal, kompleks kos, dan deretan usaha kuliner yang aktif sepanjang hari. Kami siap tiba 30-60 menit dengan mesin rooter RIDGID tanpa bongkar keramik.',
                        'local_challenges' => [
                            'Saluran kamar mandi dan WC bangunan kos yang dipakai bersama sepanjang hari.',
                            'Kitchen sink dan grease trap warung makan serta kafe di sepanjang koridor utama Kedaton.',
                            'Jalur buangan lama rumah tinggal yang membutuhkan pembersihan mekanis berkala.',
                        ],
                    ],
                    'sukarame' => [
                        'slug' => 'sukarame',
                        'name' => 'Sukarame',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Pertumbuhan perumahan keluarga dan kawasan pendidikan di Sukarame menuntut solusi saluran mampet yang rapi, aman bagi pipa PVC, dan bebas bahan kimia keras.',
                        'local_challenges' => [
                            'Floor drain kamar mandi dan saluran buangan mesin cuci perumahan yang menggenang.',
                            'Wastafel dapur rumah tangga dan usaha katering yang tersumbat kerak minyak.',
                            'Pemeriksaan kemiringan pipa atau bak kontrol pada rumah yang baru direnovasi.',
                        ],
                    ],
                    'tanjung-karang-pusat' => [
                        'slug' => 'tanjung-karang-pusat',
                        'name' => 'Tanjung Karang Pusat',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Sebagai pusat niaga dan perkantoran Bandar Lampung, Tanjung Karang Pusat membutuhkan penanganan saluran mampet yang cepat, bersih, dan minim gangguan aktivitas usaha.',
                        'local_challenges' => [
                            'WC dan saluran ruko bertingkat dengan jalur pipa panjang menuju bak kontrol belakang.',
                            'Grease trap dan saluran cuci dapur kafe atau rumah makan di area pusat kota.',
                            'Akses pengerjaan di bangunan rapat tanpa perlu membongkar lantai keramik.',
                        ],
                    ],
                    'way-halim' => [
                        'slug' => 'way-halim',
                        'name' => 'Way Halim',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Wilayah perumahan mapan dan ruko kuliner di Way Halim sering membutuhkan pembersihan saluran utama, dapur, dan perbaikan titik plumbing agar aliran kembali lancar.',
                        'local_challenges' => [
                            'Kerak sabun dan lemak yang menumpuk bertahun-tahun di pipa rumah tinggal.',
                            'Saluran dapur kafe, bakery, dan usaha kuliner di sekitar koridor Way Halim.',
                            'Sumbatan WC dan floor drain yang memerlukan survei gratis terlebih dahulu.',
                        ],
                    ],
                    'bumi-waras' => [
                        'slug' => 'bumi-waras',
                        'name' => 'Bumi Waras',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'enggal' => [
                        'slug' => 'enggal',
                        'name' => 'Enggal',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'kedamaian' => [
                        'slug' => 'kedamaian',
                        'name' => 'Kedamaian',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'kemiling' => [
                        'slug' => 'kemiling',
                        'name' => 'Kemiling',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'labuhan-ratu' => [
                        'slug' => 'labuhan-ratu',
                        'name' => 'Labuhan Ratu',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'langkapura' => [
                        'slug' => 'langkapura',
                        'name' => 'Langkapura',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'panjang' => [
                        'slug' => 'panjang',
                        'name' => 'Panjang',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'rajabasa' => [
                        'slug' => 'rajabasa',
                        'name' => 'Rajabasa',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'sukabumi' => [
                        'slug' => 'sukabumi',
                        'name' => 'Sukabumi',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'tanjung-karang-barat' => [
                        'slug' => 'tanjung-karang-barat',
                        'name' => 'Tanjung Karang Barat',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'tanjung-karang-timur' => [
                        'slug' => 'tanjung-karang-timur',
                        'name' => 'Tanjung Karang Timur',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'tanjung-senang' => [
                        'slug' => 'tanjung-senang',
                        'name' => 'Tanjung Senang',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'teluk-betung-barat' => [
                        'slug' => 'teluk-betung-barat',
                        'name' => 'Teluk Betung Barat',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'teluk-betung-selatan' => [
                        'slug' => 'teluk-betung-selatan',
                        'name' => 'Teluk Betung Selatan',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'teluk-betung-timur' => [
                        'slug' => 'teluk-betung-timur',
                        'name' => 'Teluk Betung Timur',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'teluk-betung-utara' => [
                        'slug' => 'teluk-betung-utara',
                        'name' => 'Teluk Betung Utara',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                ],
            ],
            'metro' => [
                'slug' => 'metro',
                'name' => 'Kota Metro',
                'short_name' => 'Kota Metro',
                'eta' => '30-60 menit',
                'is_base' => true,
                'summary' => 'Basis operasional Siger Rooter berada di Margodadi, Metro Selatan, melayani seluruh 5 kecamatan di Kota Metro.',
                'intro' => 'Berbasis langsung di Jl. Pingled, Margodadi, Kec. Metro Selatan, tim teknisi Siger Rooter menjangkau seluruh 5 kecamatan Kota Metro dengan respon cepat 24/7 untuk rumah tinggal, kos, ruko, dan dapur usaha.',
                'local_challenges' => [
                    'Penanganan cepat langsung dari basis Margodadi dengan survei gratis 100%.',
                    'Saluran dapur, WC, dan floor drain rumah tinggal serta kos-kosan Kota Metro.',
                    'Perawatan grease trap dan instalasi pipa baru untuk usaha kuliner setempat.',
                ],
                'districts' => [
                    'metro-selatan' => [
                        'slug' => 'metro-selatan',
                        'name' => 'Metro Selatan',
                        'is_indexable' => true,
                        'is_base' => true,
                        'intro' => 'Metro Selatan merupakan lokasi basis operasional utama Siger Rooter (Jl. Pingled, Margodadi). Pelanggan di Metro Selatan mendapatkan respon paling cepat untuk survei gratis dan penanganan darurat 24/7.',
                        'local_challenges' => [
                            'Akses keberangkatan teknisi tercepat langsung dari Margodadi, Metro Selatan.',
                            'Penanganan saluran pembuangan rumah tinggal, pekarangan, WC, dan wastafel dapur.',
                            'Perbaikan jalur pipa lama atau pemasangan instalasi plumbing baru tanpa ribet.',
                        ],
                    ],
                    'metro-pusat' => [
                        'slug' => 'metro-pusat',
                        'name' => 'Metro Pusat',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Kawasan perdagangan, pertokoan, dan permukiman padat di Metro Pusat membutuhkan solusi saluran mampet mekanis tanpa bongkar agar operasional rumah maupun toko tetap nyaman.',
                        'local_challenges' => [
                            'Saluran cuci piring dan grease trap warung makan serta kafe di area Metro Pusat.',
                            'WC dan floor drain ruko maupun rumah tinggal yang tersumbat endapan.',
                            'Estimasi all-in 2 teknisi dan transportasi dengan garansi pengecekan 30 hari.',
                        ],
                    ],
                    'metro-timur' => [
                        'slug' => 'metro-timur',
                        'name' => 'Metro Timur',
                        'is_indexable' => true,
                        'is_base' => false,
                        'intro' => 'Metro Timur memiliki banyak kawasan kos, area kampus, dan perumahan baru yang membutuhkan layanan rooter dan perbaikan plumbing yang jujur serta bergaransi.',
                        'local_challenges' => [
                            'Floor drain dan WC bangunan kos di kawasan pendidikan Metro Timur.',
                            'Kitchen sink rumah tangga dan tempat makan yang tersumbat lemak goreng.',
                            'Penataan ulang kemiringan pipa pembuangan jika aliran sering tertahan.',
                        ],
                    ],
                    'metro-barat' => [
                        'slug' => 'metro-barat',
                        'name' => 'Metro Barat',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                    'metro-utara' => [
                        'slug' => 'metro-utara',
                        'name' => 'Metro Utara',
                        'is_indexable' => false,
                        'is_base' => false,
                    ],
                ],
            ],
        ],
        'secondary_coverage' => 'Kalianda (Lampung Selatan) dan wilayah Lampung sekitarnya',
    ],

    'faqs' => [
        [
            'question' => 'Apakah ada biaya survei atau biaya transportasi tambahan?',
            'answer' => 'Tidak ada. Biaya survei lokasi 100% gratis, dan estimasi harga yang disepakati sudah all-in mencakup jasa 2 orang teknisi serta transportasi.',
        ],
        [
            'question' => 'Bagaimana sistem penentuan biayanya?',
            'answer' => 'Estimasi mengikuti pricelist berdasarkan jarak lokasi dan kondisi saluran. Tersedia pilihan per titik maupun borongan melalui konsultasi WhatsApp +62 813-7011-973.',
        ],
        [
            'question' => 'Berapa lama teknisi tiba dan apakah buka setiap hari?',
            'answer' => 'Siger Rooter melayani setiap hari 24 jam (24/7) untuk seluruh 15 kabupaten/kota Provinsi Lampung. Estimasi tiba di Kota Metro dan Bandar Lampung mulai 30-60 menit, wilayah penyangga 1-2 jam / hari sama, dan kabupaten lainnya dijadwalkan hari sama atau terdekat via WhatsApp.',
        ],
        [
            'question' => 'Apakah pengerjaan memakai mesin khusus dan aman untuk pipa?',
            'answer' => 'Ya. Tim menggunakan mesin rooter RIDGID secara mekanis tanpa bongkar lantai dan tanpa cairan kimia keras yang berisiko merusak pipa PVC.',
        ],
        [
            'question' => 'Apakah ada garansi setelah saluran selesai dikerjakan?',
            'answer' => 'Ya. Aliran air diuji langsung bersama pelanggan sebelum selesai, disertai garansi pengecekan selama 30 hari.',
        ],
    ],

    'lead_statuses' => [
        'baru' => 'Baru',
        'dihubungi' => 'Dihubungi',
        'menunggu_estimasi' => 'Menunggu Estimasi',
        'terjadwal' => 'Terjadwal',
        'selesai' => 'Selesai',
        'tidak_jadi' => 'Tidak Jadi',
    ],

    'lead_sources' => [
        'website_form' => 'Form Kontak Website',
        'website_wa' => 'WhatsApp Website',
        'google_maps' => 'Google Maps',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'facebook' => 'Facebook',
        'manual' => 'Input Manual',
        'referral' => 'Rekomendasi / Referral',
        'lainnya' => 'Lainnya',
    ],

    'article_topic_goals' => [
        'edukasi' => 'Edukasi',
        'layanan' => 'Layanan',
        'lokal' => 'Lokal',
        'segmen' => 'Segmen',
        'konversi' => 'Konversi',
        'kepercayaan' => 'Kepercayaan',
    ],
];
