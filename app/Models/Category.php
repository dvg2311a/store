<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// ? Mandamos a llamar al modelo a usar
use App\Models\Note;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $attributes = [
        'name'
    ];

    // ? Definimos una función que lleva
    // ? el nombre del modelo que vamos a llamar

    public function notes() : HasMany{
        return $this -> hasMany(Note::class);
    }
}

