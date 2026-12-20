<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\StoreContactLeadRequest;
use App\Mail\NewLeadSubmittedMail;
use App\Models\Lead;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $url = route('contact.index');

        $metadata = PageMetadata::make(
            title: 'Kontak Jasa Pelancaran Pipa 24/7 | Siger Rooter',
            description: 'Hubungi tim jasa pelancaran pipa Siger Rooter via WhatsApp +62 813-7011-973 atau formulir konsultasi untuk survei gratis seluruh Lampung.',
            canonical: $url,
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, null, true),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Kontak', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.contact', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'services' => $serviceCatalog->services(),
            'cities' => $areaCatalog->cities(),
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function store(StoreContactLeadRequest $request, WhatsAppBuilder $whatsApp): RedirectResponse
    {
        if ($request->filled('website_hp')) {
            return redirect()
                ->route('contact.index')
                ->with('contact_success', [
                    'code' => '#LD-000',
                    'wa_url' => $whatsApp->url(),
                ]);
        }

        $data = $request->safe()->only([
            'customer_name',
            'customer_phone',
            'area',
            'problem_type',
            'problem_notes',
        ]);

        $lead = Lead::create([
            'received_at' => now(),
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'area' => $data['area'],
            'problem_type' => $data['problem_type'],
            'problem_notes' => $data['problem_notes'] ?? null,
            'lead_source' => 'website_form',
            'source_page' => '/kontak',
            'status' => 'baru',
        ]);

        $leadCode = '#LD-'.str_pad((string) $lead->id, 3, '0', STR_PAD_LEFT);
        $followUpWaUrl = $whatsApp->url(
            $lead->problem_type,
            $lead->area,
            $lead->problem_notes,
        );

        $notifyEmail = trim((string) config('siger.contact.lead_notify_email', ''));
        if ($notifyEmail !== '') {
            try {
                Mail::to($notifyEmail)->send(new NewLeadSubmittedMail($lead, $leadCode, $followUpWaUrl));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('contact.index')
            ->with('contact_success', [
                'code' => $leadCode,
                'wa_url' => $followUpWaUrl,
            ]);
    }
}
