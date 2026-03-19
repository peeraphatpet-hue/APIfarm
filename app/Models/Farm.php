<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_category_id',
        'user_id',
        'name',
        'description',
        'status',
    ];

    public function farmCategory()
    {
        return $this->belongsTo(FarmCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function iotDevices()
    {
        return $this->hasMany(IotDevice::class);
    }

    public function userFarms()
    {
        return $this->hasMany(UserFarm::class);
    }
}
