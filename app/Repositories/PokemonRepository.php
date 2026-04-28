<?php

namespace App\Repositories;

use App\Models\Pokemon;
use App\Models\PokemonType;

class PokemonRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}

    public function all()
    {
        return Pokemon::with('type')->latest()->get();
    }

    public function searchByName(string $name) 
    {
        return Pokemon::with('type')->where('name', 'like', '%'.$name.'%')->get();
    }

    public function searchByType(string $type) 
    {   
          
        return Pokemon::with('type')->whereHas('type', function ($query) use ($type) {
            $query->where('name', 'like', '%'.$type.'%');
        })->get();
    }



    // To do:
    // filtro por type
    // filtro por region 
    // etc
}
