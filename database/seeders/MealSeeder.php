<?php

namespace Database\Seeders;

use App\Services\MealImporterService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run( MealImporterService $importer ): void
    {
        $importer->importMealBatch();
    }
}
