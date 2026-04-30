<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MealApiRepository
{
    /**
     * Create a new class instance.
     */

    private string $randomMeal;
    public function __construct()
    {
        $this->randomMeal = config('meal.random');
    }

    public function getRandom(){
        $res = Http::retry(2, 800)->get($this->randomMeal);

        if ($res->successful()) return $res->json()['meals'][0];
    }

    
}
