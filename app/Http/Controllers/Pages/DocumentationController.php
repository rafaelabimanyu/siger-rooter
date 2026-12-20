<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(
        Request $request,
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $services = $serviceCatalog->services()->keyBy('slug');
        $cities = $areaCatalog->cities()->keyBy('city_slug');

        $selectedArea = (string) $request->query('area', '');
        if (! $cities->has($selectedArea)) {
            $selectedArea = '';
        }

        $selectedService = (string) $request->query('service', '');
        if (! $services->has($selectedService)) {
            $selectedService = '';
        }

        $query = Documentation::publiclyVisible()
            ->when($selectedArea !== '', fn ($q) => $q->where('area_slug', $selectedArea))
            ->when($selectedService !== '', fn ($q) => $q->where('service_slug', $selectedService))
            ->orderByDesc('worked_at')
            ->orderByDesc('id');

        $documentations = $query->paginate(12)->withQueryString();
        $isFiltered = $selectedArea !== '' || $selectedService !== '' || $request->integer('page', 1) >= 2;

        $metadata = PageMetadata::make(
            title: 'Dokumentasi Pekerjaan Berizin | Siger Rooter',
            description: 'Arsip foto pekerjaan penanganan saluran mampet berizin pelanggan di seluruh Provinsi Lampung tanpa mengungkap data pribadi.',
            canonical: route('documentations.index'),
            robots: $isFiltered ? 'noindex, follow' : 'index, follow',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Dokumentasi', 'url' => route('documentations.index')],
                ]),
            ]),
        ];

        return view('pages.documentations.index', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'documentations' => $documentations,
            'services' => $services,
            'cities' => $cities,
            'selectedArea' => $selectedArea,
            'selectedService' => $selectedService,
            'waUrl' => $whatsApp->url(),
        ]);
    }
}
