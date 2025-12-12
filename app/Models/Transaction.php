<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'type',
        'transaction_date',
        'customer_name',
        'customer_phone',
        'supplier_id',
        'subtotal',
        'discount',
        'tax',
        'total',
        'paid',
        'change',
        'payment_method',
        'payment_status',
        'notes',
        'user_id'
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'paid' => 'decimal:2',
            'change' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Accessor untuk format tanggal
    public function getFormattedDateAttribute()
    {
        return $this->transaction_date->format('d/m/Y');
    }

    // Accessor untuk invoice
    public function getInvoiceAttribute()
    {
        return $this->invoice_number;
    }

    // Scope untuk penjualan
    public function scopeSales($query)
    {
        return $query->where('type', 'sale');
    }

    // Scope untuk pembelian
    public function scopePurchases($query)
    {
        return $query->where('type', 'purchase');
    }
}