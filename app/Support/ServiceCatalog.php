<?php

namespace App\Support;

use App\Models\Equipment;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ServiceCatalog
{
    /**
     * Return active services from DB, falling back to config defaults if unseeded.
     *
     * @return Collection<int, Service>
     */
    public function services(): Collection
    {
        $cached = Cache::get('siger:catalog_services');
        if ($cached instanceof Collection && $cached->isNotEmpty()) {
            return $cached;
        }

        $dbServices = Service::query()->active()->get();

        if ($dbServices->isNotEmpty()) {
            Cache::put('siger:catalog_services', $dbServices, 600);

            return $dbServices;
        }

        return collect(config('siger.services', []))
            ->sortBy('order')
            ->values()
            ->map(static function (array $item): Service {
                return new Service([
                    'slug' => $item['slug'],
                    'name' => $item['name'],
                    'short_name' => $item['short_name'],
                    'summary' => $item['summary'],
                    'ideal_for' => $item['ideal_for'],
                    'process_summary' => $item['process_summary'],
                    'symptoms' => $item['symptoms'] ?? [],
                    'related_slugs' => $item['related_slugs'] ?? [],
                    'sort_order' => (int) ($item['order'] ?? 0),
                    'is_active' => true,
                ]);
            });
    }

    public function findService(string $slug): ?Service
    {
        $fromDb = Service::query()->active()->where('slug', $slug)->first();

        if ($fromDb !== null) {
            return $fromDb;
        }

        return $this->services()->firstWhere('slug', $slug);
    }

    /**
     * Return active confirmed RIDGID equipment from DB, falling back to verified defaults if unseeded.
     *
     * @return Collection<int, Equipment>
     */
    public function equipments(): Collection
    {
        $cached = Cache::get('siger:catalog_equipments');
        if ($cached instanceof Collection && $cached->isNotEmpty()) {
            return $cached;
        }

        $dbEquipments = Equipment::query()->active()->get();

        if ($dbEquipments->isNotEmpty()) {
            Cache::put('siger:catalog_equipments', $dbEquipments, 600);

            return $dbEquipments;
        }

        return collect([
            new Equipment([
                'slug' => 'mesin-rooter-spiral-ridgid',
                'name' => 'Mesin Rooter Spiral Mekanis RIDGID',
                'category' => 'Unit Utama Mekanis',
                'short_description' => 'Mesin penggerak kabel spiral baja fleksibel untuk menembus dan mengurai sumbatan pipa tanpa bongkar keramik.',
                'specs' => [
                    'Metode mekanis murni tanpa cairan kimia keras',
                    'Aman untuk sambungan dan dinding pipa PVC',
                    'Dioperasikan terkendali oleh 2 orang teknisi',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]),
            new Equipment([
                'slug' => 'paket-auger-dan-mata-pisau-spiral-ridgid',
                'name' => 'Paket Kabel Spiral & Mata Auger RIDGID',
                'category' => 'Kepala Pembersih Sumbatan',
                'short_description' => 'Beragam mata auger dan cutter spiral yang disesuaikan dengan jenis sumbatan lemak, rambut, maupun benda padat.',
                'specs' => [
                    'Fleksibel melewati belokan leher angsa dan siku pipa',
                    'Menyesuaikan diameter pipa dapur, WC, dan floor drain',
                    'Mengikis kerak di dinding dalam pipa secara menyeluruh',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ]),
            new Equipment([
                'slug' => 'perlengkapan-uji-aliran-dan-kebersihan-lapangan',
                'name' => 'Perlengkapan Uji Aliran & Kebersihan Area Kerja',
                'category' => 'Standar SOP & Finishing',
                'short_description' => 'Kelengkapan pelindung area kerja, buka-pasang saringan, dan pengujian debit aliran air bersama pelanggan sebelum selesai.',
                'specs' => [
                    'Menjaga area lantai sekitar saluran tetap bersih dan rapi',
                    'Uji aliran air penuh bersama pemilik bangunan',
                    'Mendukung perbaikan ringan sambungan pipa plumbing',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ]),
        ]);
    }
}
