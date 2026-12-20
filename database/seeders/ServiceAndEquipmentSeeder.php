<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceAndEquipmentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('siger.services', []) as $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                [
                    'name' => $service['name'],
                    'short_name' => $service['short_name'],
                    'summary' => $service['summary'],
                    'ideal_for' => $service['ideal_for'],
                    'process_summary' => $service['process_summary'],
                    'symptoms' => $service['symptoms'],
                    'related_slugs' => $service['related_slugs'] ?? [],
                    'sort_order' => (int) ($service['order'] ?? 0),
                    'is_active' => true,
                ],
            );
        }

        $equipments = [
            [
                'slug' => 'mesin-rooter-spiral-ridgid',
                'name' => 'Mesin Rooter Spiral Mekanis RIDGID',
                'category' => 'Unit Utama Mekanis',
                'short_description' => 'Mesin penggerak kabel spiral baja fleksibel berstandar profesional untuk menembus dan mengurai sumbatan di sepanjang pipa pembuangan tanpa membongkar keramik.',
                'specs' => [
                    'Metode mekanis murni tanpa cairan kimia keras',
                    'Aman untuk sambungan dan dinding pipa PVC',
                    'Dioperasikan terkendali oleh 2 orang teknisi',
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'paket-auger-dan-mata-pisau-spiral-ridgid',
                'name' => 'Paket Kabel Spiral & Mata Auger RIDGID',
                'category' => 'Kepala Pembersih Sumbatan',
                'short_description' => 'Beragam ujung mata bor dan pemotong spiral (auger & cutter) yang disesuaikan dengan jenis sumbatan: kerak lemak beku, gumpalan rambut, tisu padat, maupun endapan kerak.',
                'specs' => [
                    'Fleksibel melewati belokan leher angsa dan sambungan siku',
                    'Pilihan kepala bor sesuai diameter pipa dapur, WC, dan floor drain',
                    'Membersihkan dinding dalam pipa secara menyeluruh',
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'perlengkapan-uji-aliran-dan-kebersihan-lapangan',
                'name' => 'Perlengkapan Uji Aliran & Kebersihan Area Kerja',
                'category' => 'Standar SOP & Finishing',
                'short_description' => 'Kelengkapan alat buka-pasang saringan dan perangkap pipa, pelindung area kerja, serta perlengkapan uji aliran berulang bersama pelanggan sebelum pekerjaan selesai.',
                'specs' => [
                    'Melindungi lantai dan area sekitar saluran tetap rapi',
                    'Pengujian aliran debit air penuh bersama pemilik bangunan',
                    'Mendukung pekerjaan perbaikan sambungan plumbing ringan',
                ],
                'sort_order' => 3,
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::firstOrCreate(
                ['slug' => $equipment['slug']],
                [
                    'name' => $equipment['name'],
                    'category' => $equipment['category'],
                    'short_description' => $equipment['short_description'],
                    'specs' => $equipment['specs'],
                    'sort_order' => $equipment['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
