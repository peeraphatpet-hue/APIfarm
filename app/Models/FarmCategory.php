<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FarmCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function farms()
    {
        return $this->hasMany(Farm::class);
    }
}
