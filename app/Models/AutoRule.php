<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutoRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'iot_device_id',
        'description',
        'activate_interval',
    ];

    public function iotDevice()
    {
        return $this->belongsTo(IotDevice::class);
    }

    public function actuatorCommands()
    {
        return $this->hasMany(ActuatorCommand::class);
    }
}
