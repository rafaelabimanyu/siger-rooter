<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function privacy(SchemaBuilder $schemaBuilder, WhatsAppBuilder $whatsApp): View
    {
        $metadata = PageMetadata::make(
            title: 'Kebijakan Privasi | Siger Rooter',
            description: 'Kebijakan penggunaan data kontak pelanggan dan aturan izin penayangan dokumentasi pekerjaan lapangan Siger Rooter.',
            canonical: route('legal.privacy'),
            robots: 'noindex, follow',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Kebijakan Privasi', 'url' => route('legal.privacy')],
                ]),
            ]),
        ];

        return view('pages.privacy', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function terms(SchemaBuilder $schemaBuilder, WhatsAppBuilder $whatsApp): View
    {
        $metadata = PageMetadata::make(
            title: 'Syarat & Ketentuan Layanan | Siger Rooter',
            description: 'Ketentuan operasional layanan survei gratis, penanganan mekanis mesin RIDGID, dan garansi pengecekan 30 hari Siger Rooter di Provinsi Lampung.',
            canonical: route('legal.terms'),
            robots: 'noindex, follow',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Syarat & Ketentuan', 'url' => route('legal.terms')],
                ]),
            ]),
        ];

        return view('pages.terms', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function warranty(SchemaBuilder $schemaBuilder, WhatsAppBuilder $whatsApp): View
    {
        $url = route('warranty');
        $warrantyFaqs = [
            [
                'question' => 'Bagaimana proses uji aliran sebelum pekerjaan dinyatakan selesai?',
                'answer' => 'Setelah kabel spiral RIDGID membersihkan titik sumbatan, teknisi bersama pelanggan mengalirkan air bervolume penuh ke saluran yang dikerjakan hingga dipastikan mengalir normal tanpa genangan balik.',
            ],
            [
                'question' => 'Berapa lama masa garansi pengecekan Siger Rooter?',
                'answer' => 'Siger Rooter memberikan garansi pengecekan selama 30 hari kalender untuk titik saluran yang sama sejak tanggal pengerjaan.',
            ],
            [
                'question' => 'Bagaimana cara mengajukan klaim pengecekan 30 hari?',
                'answer' => 'Hubungi WhatsApp resmi +62 813-7011-973 (buka 24/7) dengan menyampaikan nama pelanggan, kecamatan lokasi di Lampung, dan tanggal pengerjaan sebelumnya agar tim menjadwalkan pengecekan.',
            ],
        ];

        $metadata = PageMetadata::make(
            title: 'Garansi Pengecekan 30 Hari | Siger Rooter',
            description: 'Jaminan uji aliran air bersama pelanggan sebelum selesai dan garansi pengecekan 30 hari untuk layanan saluran mampet mekanis RIDGID di seluruh Lampung.',
            canonical: $url,
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->faqPage($warrantyFaqs),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Garansi 30 Hari', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.warranty', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'warrantyFaqs' => $warrantyFaqs,
            'waUrl' => $whatsApp->url(),
        ]);
    }
}
