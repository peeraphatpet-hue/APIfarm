<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorType extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_name',
        'unit',
        'description',
    ];

    public function sensorData()
    {
        return $this->hasMany(SensorData::class);
    }
}
