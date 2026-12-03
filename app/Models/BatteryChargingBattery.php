<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatteryChargingBattery extends Model
{
    use HasFactory;

    protected $fillable = [
        'battery_charging_id',
        'battery_name',
        'qty',
        'serial_no',
        'condition_notes',
        'rate',
        'amount',
    ];

    public function charging()
    {
        return $this->belongsTo(BatteryCharging::class, 'battery_charging_id');
    }
}
