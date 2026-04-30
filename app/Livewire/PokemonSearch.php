<?php

namespace App\Livewire;

use App\Repositories\PokemonRepository;
use App\Services\PokemonImporterService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class PokemonSearch extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $byType = false;

    public function mount()
    {
        
        $this->search = '';
        $this->byType = false;
    }

    public function importRandomPokemon( PokemonImporterService $importer )
    {
        $id = rand(1, 151);
        $importer->importSinglePokemon($id);
        
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function cleanSearch()
    {
        $this->reset('search');
    }

    
    public function render( PokemonRepository $pokeRepo )
    {
        $pokemons = $pokeRepo->search( $this->search, $this->byType );
        
        return view('livewire.pokemon-search', [
            'pokemons' => $pokemons
        ]);
    }
}
