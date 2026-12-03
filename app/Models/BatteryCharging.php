<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatteryCharging extends Model
{
    use HasFactory;

    protected $fillable = [
        'token_no',
        'customer_type',
        'customer_id',
        'customer_name',
        'customer_phone',
        'battery_name',
        'qty',
        'serial_no',
        'condition_notes',
        'charging_fee',
        'services_total',
        'discount',
        'net_total',
        'advance_paid',
        'paid_amount',
        'balance_amount',
        'status',
        'received_at',
        'expected_at',
        'ready_at',
        'delivered_at',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'received_at'  => 'datetime',
        'expected_at'  => 'datetime',
        'ready_at'     => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function batteries()
    {
        return $this->hasMany(BatteryChargingBattery::class);
    }

    public function services()
    {
        return $this->hasMany(BatteryChargingService::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
