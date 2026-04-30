<?php

namespace App\Services;

use App\Models\Meal;
use App\Repositories\MealApiRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MealImporterService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private MealApiRepository $mealApiRepo
    ) {}

    private function saveMeal(array $data)
    {
        return Meal::updateOrCreate(
            [
                'name' => $data['strMeal'],
                'ext_id' => $data['idMeal'],
            ],
            [
                'ext_id' => $data['idMeal'],
                'name' => $data['strMeal'],
                'region' => $data['strArea'],
                'instructions' => $data['strInstructions'],
                'category' => $data['strCategory'],
                'thumbnail' => $data['strMealThumb'],
            ]
        );
    }

    public function importMealBatch(int $limit = 100)
    {
        $mealApiRepo = $this->mealApiRepo;
        $rawMeals = Cache::remember('meals', 60 * 60 * 24, function () use ($limit, $mealApiRepo ) {
            $resMeals = [];
            for ($i=0; $i < $limit; $i++) { 
                $resMeals[] = $mealApiRepo->getRandom();
            }
            return $resMeals;
        });


        DB::transaction(function () use ($rawMeals) {
            foreach ($rawMeals as $meal) {
                
                $this->saveMeal($meal);            
            }
        });
    }
        

    
}
