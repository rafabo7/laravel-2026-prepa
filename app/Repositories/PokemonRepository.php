<?php

namespace App\Repositories;

use App\Models\Pokemon;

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

    public function search( string $name) 
    {
        return Pokemon::with('type')->where('name', 'like', '%'.$name.'%')->get();
    }

    // To do:
    // filtro por type
    // filtro por region 
    // etc
}
