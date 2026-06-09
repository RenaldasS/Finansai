<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category; // 👈 būtina pridėti

class Finance extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'category_id',
        'amount',
        'date',
        'note'
    ];

    // Ryšys su kategorija
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
