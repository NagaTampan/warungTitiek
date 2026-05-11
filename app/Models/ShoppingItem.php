<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShoppingItem extends Model
{
    protected $fillable = [
        'name',
        'qty',
        'unit',
        'ingredient_id',
        'is_bought',
        'sort_order',
    ];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}
