<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class DiagnosticController extends Controller
{
    public function index(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $url = route('diagnostic.index');
        $services = $serviceCatalog->services();
        $finderCities = $areaCatalog->finderPayload();

        $metadata = PageMetadata::make(
            title: 'Cek Gejala Saluran Mampet Lampung | Siger Rooter',
            description: 'Alat bantu diagnosis awal saluran mampet (WC, kitchen sink, floor drain, grease trap, plumbing): dapatkan rekomendasi metode RIDGID & estimasi zona kedatangan di Lampung.',
            canonical: $url,
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->howToSop($url),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Cek Gejala Saluran', 'url' => $url],
                ]),
            ]),
        ];

        $diagnostics = [
            [
                'slug' => 'jasa-wc-mampet',
                'title' => 'WC / Kloset Duduk atau Jongkok',
                'symptoms' => [
                    'Air bilasan naik hampir meluap lalu turun sangat lambat',
                    'Muncul bunyi gelembung udara dari floor drain saat flush',
                    'Benda padat, tisu tebal, atau pembalut tersangkut di leher angsa',
                    'WC lantai bawah meluap saat kamar mandi lantai atas dipakai',
                ],
                'recommendation' => 'Pembersihan mekanis memakai mata auger khusus kloset dengan mesin rooter RIDGID tanpa menggores porselen dan tanpa membongkar keramik lantai.',
                'safety_note' => 'Hindari menuang soda api atau cairan asam karena merusak seal karet leher angsa dan dapat mengeras di sekitar sumbatan.',
            ],
            [
                'slug' => 'jasa-kitchen-sink-mampet',
                'title' => 'Kitchen Sink / Bak Cuci Piring Dapur',
                'symptoms' => [
                    'Air cuci piring menggenang penuh dan berbau asam/tengik',
                    'Terlihat kerak lemak putih di sekitar saringan atau sifon',
                    'Pipa di bawah meja dapur rembes saat bak terisi air',
                    'Sudah disiram air panas namun tetap kembali mampet',
                ],
                'recommendation' => 'Penggerusan kerak lemak beku (fatberg) sepanjang dinding dalam pipa menggunakan kabel spiral fleksibel RIDGID hingga diameter pipa kembali lega.',
                'safety_note' => 'Air panas hanya mencairkan minyak di bagian dekat lubang; lemak kembali membeku lebih jauh di jalur pipa bawah lantai.',
            ],
            [
                'slug' => 'jasa-floor-drain-mampet',
                'title' => 'Floor Drain / Pembuangan Lantai Kamar Mandi',
                'symptoms' => [
                    'Lantai kamar mandi tergenang setinggi mata kaki setiap mandi',
                    'Saringan atas sudah bersih namun air tetap lambat surut',
                    'Air berbusa dari mesin cuci naik kembali lewat floor drain',
                    'Kerak sabun dan gumpalan rambut menumpuk di bawah keramik',
                ],
                'recommendation' => 'Pembersihan jalur floor drain hingga titik pertemuan pipa utama menggunakan kabel spiral mekanis RIDGID disertai uji debit air penuh.',
                'safety_note' => 'Sumbatan yang membuat air mesin cuci berbalik menandakan penyempitan sudah berada di pipa cabang atau pipa utama.',
            ],
            [
                'slug' => 'jasa-grease-trap',
                'title' => 'Grease Trap / Dapur Usaha Kuliner',
                'symptoms' => [
                    'Lapisan minyak padat menebal di permukaan bak perangkap lemak',
                    'Bau tengik dapur terasa hingga ruang makan pelanggan',
                    'Air cucian dapur meluap dari tutup grease trap saat jam ramai',
                    'Pipa keluar setelah grease trap ikut tersumbat lemak',
                ],
                'recommendation' => 'Pengangkatan endapan lemak padat, pembilasan ruang sekat grease trap, serta pelancaran jalur pipa keluar dengan mesin rooter RIDGID.',
                'safety_note' => 'Pembersihan berkala menjaga kelancaran operasional kafe, warung makan, dan restoran tanpa mengganggu jam buka.',
            ],
            [
                'slug' => 'jasa-saluran-mampet',
                'title' => 'Saluran Pembuangan Utama / Bak Kontrol',
                'symptoms' => [
                    'Beberapa titik saluran rumah melambat atau meluap bersamaan',
                    'Bak kontrol halaman penuh dan tidak mengalir ke got luar',
                    'Aliran terhambat hebat saat hujan deras atau cucian banyak',
                    'Muncul bau saluran menyengat di beberapa ruang sekaligus',
                ],
                'recommendation' => 'Penelusuran pipa utama melalui bak kontrol memakai kabel spiral baja RIDGID oleh 2 teknisi tanpa pembongkaran lantai halaman.',
                'safety_note' => 'Survei lokasi gratis memastikan titik akses tercepat sebelum kesepakatan estimasi all-in.',
            ],
            [
                'slug' => 'jasa-instalasi-plumbing',
                'title' => 'Kebocoran Pipa / Kemiringan Plumbing',
                'symptoms' => [
                    'Sambungan pipa bawah wastafel atau dinding terus rembes',
                    'Saluran sering mampet berulang akibat kemiringan pipa kurang tepat',
                    'Perlu penambahan titik pembuangan mesin cuci atau kamar mandi baru',
                    'Keran atau jalur air bersih mengalami kebocoran sambungan',
                ],
                'recommendation' => 'Pengecekan kemiringan gravitasi dan sambungan PVC/fitting, dilanjutkan perbaikan atau penataan ulang jalur plumbing agar aliran lancar jangka panjang.',
                'safety_note' => 'Teknisi mengecek kondisi pipa langsung saat survei gratis untuk memberi saran paling efisien.',
            ],
        ];

        return view('pages.diagnostic', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'diagnostics' => $diagnostics,
            'services' => $services,
            'finderCities' => $finderCities,
            'waUrl' => $whatsApp->url(),
        ]);
    }
}
