<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PokeApiRepository
{

    protected string $byIdUrl;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->byIdUrl = config('pokeapi.byIdUrl');
    }

    public function getById(string $id)
    {

        return Cache::remember('pokemon-'.$id, 600, function() use($id) {
                $res = Http::timeout(3)->get($this->byIdUrl.$id);
                if($res->successful()){
                    return $res->json();
                } else {
                    return [];
                }
        });
        

    }
}
