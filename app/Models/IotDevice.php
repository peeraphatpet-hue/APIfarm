<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IotDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'farm_id',
        'description',
        'status',
        'measurement_unit',
        'type',
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function autoRules()
    {
        return $this->hasMany(AutoRule::class);
    }

    public function actuatorCommands()
    {
        return $this->hasMany(ActuatorCommand::class);
    }

    public function sensorData()
    {
        return $this->hasMany(SensorData::class);
    }
}
