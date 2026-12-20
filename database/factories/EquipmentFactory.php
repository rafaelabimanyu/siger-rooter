<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Mesin Rooter RIDGID '.fake()->unique()->numerify('K-###');

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'category' => 'Peralatan Mekanis RIDGID',
            'short_description' => 'Mesin kabel spiral mekanis untuk mengurai sumbatan saluran tanpa bongkar lantai.',
            'specs' => [
                'Kabel spiral baja fleksibel',
                'Aman untuk pipa PVC rumah dan ruko',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ];
    }
}
