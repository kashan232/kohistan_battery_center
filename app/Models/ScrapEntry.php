<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScrapEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_no',
        'entry_type',
        'sale_id',
        'sale_invoice_no',
        'customer_id',
        'party_name',
        'party_phone',
        'entry_date',
        'total_qty',
        'total_weight_kg',
        'total_amount',
        'paid_amount',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(ScrapEntryItem::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
