<?php

namespace Database\Seeders;

use App\Models\Interest;
use App\Models\RelationshipGoal;
use Database\Factories\InterestFactory;
use Database\Factories\RelationshipGoalFactory;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Seed master data secara idempoten (aman dijalankan berulang kali).
     */
    public function run(): void
    {
        foreach (RelationshipGoalFactory::GOALS as $name) {
            RelationshipGoal::firstOrCreate(['name' => $name]);
        }

        foreach (InterestFactory::NAMES as $name) {
            Interest::firstOrCreate(['name' => $name]);
        }
    }
}
