<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /** @use HasFactory<\Database\Factories\MenuFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'image',
        'category_id',
        'is_active',
        'is_daily',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
