<?php

namespace App\Http\Controllers;

use App\Http\Resources\MealResource;
use App\Models\Meal;
use App\Repositories\MealRepository;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function __construct(
        private MealRepository $mealRepo
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->filled('name')) {
            $meals = $this->mealRepo->getByName(strtolower($request->name));
        } else {
            $meals = $this->mealRepo->all();
        }

        return MealResource::collection($meals);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Meal $meal)
    {
        return new MealResource($meal);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal)
    {
        //
    }
}
