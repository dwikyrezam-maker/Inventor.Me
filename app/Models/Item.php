<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'barcode',
        'name',
        'description',
        'category_id',
        'supplier_id',
        'unit',
        'stock',
        'min_stock',
        'max_stock',
        'cost_price',
        'selling_price',
        'wholesale_price',
        'size',
        'material',
        'brand',
        'color',
        'is_active',
        'image'
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'decimal:3',
            'min_stock' => 'decimal:3',
            'max_stock' => 'decimal:3',
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Accessor untuk status stok
    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return ['status' => 'out', 'color' => 'bg-red-500', 'label' => 'Habis'];
        } elseif ($this->stock <= $this->min_stock) {
            return ['status' => 'low', 'color' => 'bg-yellow-500', 'label' => 'Rendah'];
        } elseif ($this->stock >= $this->max_stock) {
            return ['status' => 'high', 'color' => 'bg-green-500', 'label' => 'Tinggi'];
        } else {
            return ['status' => 'normal', 'color' => 'bg-blue-500', 'label' => 'Normal'];
        }
    }

    // Method untuk update stok
    public function increaseStock($quantity)
    {
        $this->increment('stock', $quantity);
    }

    public function decreaseStock($quantity)
    {
        if ($this->stock < $quantity) {
            throw new \Exception('Stok tidak mencukupi');
        }
        $this->decrement('stock', $quantity);
    }
}