<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'received_at' => now()->subHours(fake()->numberBetween(1, 72)),
            'customer_name' => fake()->name(),
            'customer_phone' => '0812'.fake()->numerify('########'),
            'area' => fake()->randomElement(['Kedaton, Bandar Lampung', 'Sukarame, Bandar Lampung', 'Metro Selatan, Kota Metro']),
            'problem_type' => fake()->randomElement(['WC / Kloset Mampet', 'Kitchen Sink / Saluran Dapur', 'Saluran Air Mampet Umum']),
            'problem_notes' => 'Aliran melambat sejak kemarin dan belum pernah dibongkar.',
            'lead_source' => 'website_form',
            'source_page' => '/kontak',
            'status' => 'baru',
            'estimate_note' => null,
            'scheduled_at' => null,
            'outcome_note' => null,
            'follow_up_note' => null,
        ];
    }
}
