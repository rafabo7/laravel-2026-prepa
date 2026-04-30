<div class="max-w-7xl mx-auto p-4 dark:text-blue-50">

  <!-- searchbar and clear button -->
  <section class="flex items-center gap-2 mb-4">
    <input 
      wire:model.live.debounce.300ms="search"
      type="text" 
      placeholder="Buscar..." 
      class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900"
    />

    
    <button wire:click="cleanSearch"  class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
      Clear
    </button>

  </section>
  <div >
    <label class="text-xl "  for="filter"> Search by type
      <input type="checkbox" wire:model="byType" id="filter">
    </label>
  </div>


  <!-- import random button in red horizontal center -->
  <div class="flex justify-center mb-6">
    <button class="bg-red-500 text-white px-6 py-2 rounded hover:bg-red-600"
        wire:click='importRandomPokemon'
    >
      Import Random
    </button>
  </div>

  <!-- display in 3col grid -->
  <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

    @forelse ($pokemons as $pokemon)
        <livewire:pokemon-card :$pokemon :key="$pokemon->id" />
    @empty
        <p class="" >Pues no hay pokemons... que disgutazo, ¿ya me desvelao?</p>
    @endforelse
    

    
  </section>
  <div class="mt-3" >
    {{ $pokemons->links() }}
  </div>

</div>