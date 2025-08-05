<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = 'order_detail';

    protected $fillable = [
        'product_id', 'order_id', 'price', 'price_agent', 'qty', 'total_price'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public static function top10ProductsSold()
    {
        return self::with('product')
            ->get()
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'product_id' => $items->first()->product_id,
                    'product' => $items->first()->product,
                    'total_qty_sold' => $items->sum('qty'),
                ];
            })
            ->sortByDesc('total_qty_sold')
            ->take(10)
            ->values();
    }
}
