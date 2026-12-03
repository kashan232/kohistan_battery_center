<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScrapEntryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'scrap_entry_id',
        'battery_name',
        'calc_by',
        'qty',
        'weight_kg',
        'rate',
        'amount',
    ];

    public function entry()
    {
        return $this->belongsTo(ScrapEntry::class, 'scrap_entry_id');
    }
}
