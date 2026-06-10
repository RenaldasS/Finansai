<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Šios eilutės reikia, kad Laravel leistų įrašyti duomenis per Controller
    protected $fillable = ['name', 'type'];

    // Ryšys su finansų įrašais (jei reikės ateityje)
    public function finances()
    {
        return $this->hasMany(Finance::class);
    }
}