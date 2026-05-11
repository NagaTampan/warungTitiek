<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyProduction extends Model
{
    /** @use HasFactory<\Database\Factories\DailyProductionFactory> */
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'production_date',
        'predicted_portions',
        'actual_portions',
        'is_cooked',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
