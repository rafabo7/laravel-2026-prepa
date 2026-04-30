<?php

namespace App\Repositories;

use App\Models\Meal;

class MealRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function all()
    {
        return Meal::paginate(10);
    }

    public function getById(string $id)
    {
        return Meal::where('id', $id)->get();
    }

    public function getByName(string $name)
    {
        return Meal::where('name', 'like', '%'.$name.'%')->get();
    }


}
