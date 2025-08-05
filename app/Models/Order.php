<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use Hasfactory;

    protected $fillable = [
        'invoice_id', 'customer_id', 'name', 'phone', 'address', 'kelurahan', 'kecamatan',
        'kota', 'provinsi', 'kode_pos', 'latitude', 'longitude', 'agent_id', 'agent_name',
        'payment_method', 'payment_link', 'payment_date', 'buy_by', 'payment_total',
        'coupon_id', 'payment_discount_code', 'payment_discount', 'payment_final',
        'order_weight', 'order_distance', 'delivery_status', 'delivery_fee',
        'delivery_track', 'delivery_time', 'delivery_date', 'order_time', 'status'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'order_time' => 'datetime',
        'delivery_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }

    public static function top10CustomersByPurchase()
    {
        return self::with('customer.user')
            ->get()
            ->groupBy('customer_id')
            ->map(function ($items) {
                return [
                    'customer_id' => $items->first()->customer_id,
                    'customer' => $items->first()->customer,
                    'total_purchase' => $items->sum('payment_final'),
                ];
            })
            ->sortByDesc('total_purchase')
            ->take(10)
            ->values();
    }
}
