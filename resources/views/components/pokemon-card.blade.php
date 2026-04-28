<?php

use Livewire\Component;

new class extends Component
{
    public $pokemon;

    public function mount($pokemon){
        $this->pokemon = $pokemon;
    }
};
?>

<div class="bg-white dark:bg-gray-800 border rounded-xl shadow-md p-4 flex flex-col items-center text-center hover:shadow-lg transition">

    <img 
        src="{{ $pokemon->sprite }}" 
        alt="{{ $pokemon->name }}-image"
        class="w-24 h-24 object-contain mb-3"
    >

    <p class="text-lg font-semibold dark:text-blue-100 capitalize">
        {{ $pokemon->name }}
    </p>

    <p class="text-sm text-gray-500 capitalize">
        {{ $pokemon->type->name }}
    </p>

</div>