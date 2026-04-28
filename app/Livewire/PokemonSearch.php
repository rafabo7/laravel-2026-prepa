<?php

namespace App\Livewire;

use App\Repositories\PokemonRepository;
use App\Services\PokemonImporterService;
use Illuminate\Support\Collection;
use Livewire\Component;

class PokemonSearch extends Component
{
    public Collection $pokemons;

    public string $search = '';

    public function mount(PokemonRepository $pokeRepo)
    {
        $this->pokemons = $pokeRepo->all();
        $this->search = '';
    }

    public function importRandomPokemon( PokemonImporterService $importer, PokemonRepository $pokeRepo )
    {
        $id = rand(1, 151);
        $importer->importSinglePokemon($id);
        $this->pokemons = $pokeRepo->all();        
    }

    public function updatedSearch(PokemonRepository $pokeRepo)
    {
        $this->pokemons = $pokeRepo->search($this->search);
    }

    
    public function render( )
    {
        
        return view('livewire.pokemon-search');
    }
}
