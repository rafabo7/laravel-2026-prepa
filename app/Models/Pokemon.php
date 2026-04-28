<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pokemon extends Model
{
    protected $table ='pokemons';
    protected $fillable = [
        'name',
        'sprite',
        'height',
        'weight',
        'type_id'
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(PokemonType::class);
    }
}
