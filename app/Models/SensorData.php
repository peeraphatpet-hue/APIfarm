<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $fillable = [
        'iot_device_id',
        'sensor_prefix',
        'val',
        'sensor_type_id',
    ];

    public function iotDevice()
    {
        return $this->belongsTo(IotDevice::class);
    }

    public function sensorType()
    {
        return $this->belongsTo(SensorType::class);
    }
}
