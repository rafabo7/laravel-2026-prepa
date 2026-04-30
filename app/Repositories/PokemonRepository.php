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

    public function queryByName(string $name) 
    {
        return Pokemon::with('type')->where('name', 'like', '%'.$name.'%');
    }

    public function queryByType(string $type) 
    {   
          
        return Pokemon::with('type')->whereHas('type', function ($query) use ($type) {
            $query->where('name', 'like', '%'.$type.'%');
        });
    }

    public function search( string $query, bool $byType )
    {
        $result = $byType ? $this->queryByType($query) : $this->queryByName($query) ;
        return $result->latest()->paginate(6);

    }



    // To do:
    // filtro por type
    // filtro por region 
    // etc
}
