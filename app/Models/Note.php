<?php

namespace App\Models;
use App\Models\Category;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $primaryKey = "id_notes";

    protected $attributes = [
        'title', 'content', 'category_id'
    ];

    public function categories() : BelongsTo {
        return $this -> belongsTo(Category::class);
    }
}

