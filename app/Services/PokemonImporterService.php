<?php

namespace App\Services;

use App\Models\Pokemon;
use App\Models\PokemonType;
use App\Repositories\PokeApiRepository;

class PokemonImporterService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private PokeApiRepository $pokeApiRepo
    ) {}

    private function formatPokemon(array $rawData)
    {
        return [
            'name' => $rawData['name'],
            'sprite' => $rawData['sprites']['front_default'],
            'height' => $rawData['height'],
            'weight' => $rawData['weight'],
            'type' => $rawData['types'][0]['type']['name'],
        ];
    }

    private function savePokemon(array $data)
    {
        $type = PokemonType::firstOrCreate(['name' => $data['type']]);

        Pokemon::updateOrCreate(
            ['name' => $data['name']],
            [
                'name' => $data['name'],
                'sprite' => $data['sprite'],
                'height' => $data['height'],
                'weight' => $data['weight'],
                'type_id' => $type->id,
            ]
        );

    }

    public function importSinglePokemon(string $id)
    {
        $rawData = $this->pokeApiRepo->getById($id);
        if (! $rawData) {
            return [];
        }

        $cleanData = $this->formatPokemon($rawData);
        $this->savePokemon($cleanData);

    }
}
