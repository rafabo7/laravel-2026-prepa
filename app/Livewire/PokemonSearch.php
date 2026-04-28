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
    public bool $byType = false;

    public function mount(PokemonRepository $pokeRepo)
    {
        $this->pokemons = $pokeRepo->all();
        $this->search = '';
        $this->byType = false;
    }

    public function importRandomPokemon( PokemonImporterService $importer, PokemonRepository $pokeRepo )
    {
        $id = rand(1, 151);
        $importer->importSinglePokemon($id);
        $this->pokemons = $pokeRepo->all();        
    }

    public function updatedSearch(PokemonRepository $pokeRepo)
    {
        if ($this->byType) {
            $this->pokemons = $pokeRepo->searchByType($this->search);

        } else {

            $this->pokemons = $pokeRepo->searchByName($this->search);
        }
    }

    
    public function render( )
    {
        
        return view('livewire.pokemon-search');
    }
}
