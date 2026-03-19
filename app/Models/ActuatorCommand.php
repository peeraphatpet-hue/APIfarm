<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActuatorCommand extends Model
{
    use HasFactory;

    protected $fillable = [
        'iot_device_id',
        'auto_rule_id',
        'actuator_prefix',
        'pin',
        'val',
    ];

    public function iotDevice()
    {
        return $this->belongsTo(IotDevice::class);
    }

    public function autoRule()
    {
        return $this->belongsTo(AutoRule::class);
    }
}
