<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sigerrooter.local'],
            [
                'name' => 'Operator Siger Rooter',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        if (app()->environment(['local', 'staging'])) {
            $this->call([
                ClientDemoExampleSeeder::class,
            ]);

            return;
        }

        $this->call([
            LampungCoverageSeeder::class,
            ServiceAndEquipmentSeeder::class,
            ArticleTaxonomySeeder::class,
            PillarArticleSeeder::class,
        ]);
    }
}
