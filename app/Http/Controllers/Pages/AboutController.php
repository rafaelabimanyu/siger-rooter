<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $url = route('about.index');

        $metadata = PageMetadata::make(
            title: 'Tentang Siger Rooter | Pelancaran Pipa Lampung',
            description: 'Profil jujur Siger Rooter: jasa pelancaran pipa dan saluran mampet mekanis mesin RIDGID 24/7 berbasis di Margodadi, Metro Selatan, seluruh Lampung.',
            canonical: $url,
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, null, true),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Tentang Kami', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.about', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'commitments' => config('siger.commitments', []),
            'workflowSteps' => config('siger.workflow_steps', []),
            'equipments' => $serviceCatalog->equipments(),
            'citiesCount' => $areaCatalog->cities()->count(),
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function howItWorks(
        ServiceCatalog $serviceCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $url = route('how-it-works');
        $faqs = config('siger.faqs', []);

        $metadata = PageMetadata::make(
            title: 'Cara Kerja Pelancaran Pipa RIDGID | Siger Rooter',
            description: 'Standar operasional 4 tahap jasa pelancaran pipa Siger Rooter: survei gratis, estimasi all-in 2 teknisi, mesin rooter RIDGID tanpa bongkar, garansi 30 hari.',
            canonical: $url,
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, null, true),
                $schemaBuilder->plumber(),
                $schemaBuilder->howToSop($url),
                $schemaBuilder->faqPage($faqs),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Cara Kerja & SOP', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.how-it-works', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'workflowSteps' => config('siger.workflow_steps', []),
            'sopPillars' => config('siger.sop_pillars', []),
            'equipments' => $serviceCatalog->equipments(),
            'comparisonRows' => config('siger.comparison_rows', []),
            'etaZones' => config('siger.eta_zones', []),
            'faqs' => $faqs,
            'waUrl' => $whatsApp->url(),
        ]);
    }
}
