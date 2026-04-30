<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'ext_id',
        'name',
        'region',
        'instructions',
        'category',
        'thumbnail'
    ];
}
