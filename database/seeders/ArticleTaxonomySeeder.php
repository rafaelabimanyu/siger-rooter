<?php

namespace Database\Seeders;

use App\Models\ArticleCategory;
use App\Models\ArticleSubcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleTaxonomySeeder extends Seeder
{
    public function run(): void
    {
        $taxonomy = [
            [
                'name' => 'Edukasi Saluran',
                'slug' => 'edukasi-saluran',
                'description' => 'Panduan praktis perawatan dapur, WC, floor drain, dan pencegahan sumbatan rumah tangga.',
                'sort_order' => 1,
                'subcategories' => [
                    'Dapur & Kitchen Sink',
                    'WC & Kamar Mandi',
                    'Bahaya Kimia & Perawatan PVC',
                ],
            ],
            [
                'name' => 'Teknologi & Standar',
                'slug' => 'teknologi-standar',
                'description' => 'Cara kerja mesin rooter mekanis RIDGID, SOP 2 teknisi, uji aliran, dan garansi 30 hari.',
                'sort_order' => 2,
                'subcategories' => [
                    'Mesin Rooter RIDGID',
                    'SOP Lapangan & Garansi',
                    'Perbandingan Metode Pembersihan',
                ],
            ],
            [
                'name' => 'Panduan Layanan & Area',
                'slug' => 'panduan-layanan-area',
                'description' => 'Solusi saluran untuk rumah tinggal, kos, kafe, restoran, dan karakteristik drainase wilayah Lampung.',
                'sort_order' => 3,
                'subcategories' => [
                    'Hunian & Kos Lampung',
                    'Dapur Usaha & Grease Trap',
                    'Tips Pipa & Plumbing Lokal',
                ],
            ],
        ];

        foreach ($taxonomy as $item) {
            $category = ArticleCategory::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'sort_order' => $item['sort_order'],
                ],
            );

            foreach ($item['subcategories'] as $index => $subName) {
                ArticleSubcategory::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'slug' => Str::slug($subName),
                    ],
                    [
                        'name' => $subName,
                        'sort_order' => $index + 1,
                    ],
                );
            }
        }
    }
}
