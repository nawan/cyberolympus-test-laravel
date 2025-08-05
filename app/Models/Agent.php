<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Agent extends Model
{
    use HasFactory;

    protected $table = 'agent';

    public $timestamps = false; 

    protected $fillable = [
        'store_name', 'partner_id', 'pin_lock', 'store_open', 'store_close',
        'address', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'latitude', 'longitude', 'ktp', 'kk', 'npwp', 'no_rekening',
        'buku_rekening', 'point', 'credit_limit', 'subscription', 'max_load', 'default_agent'
    ];

    protected $casts = [
        'store_open' => 'datetime',
        'store_close' => 'datetime',
    ];

    public function customers()
    {
        // relasi manual: agent.id == customer.referral_id
        return $this->hasMany(Customer::class, 'referral_id', 'id');
    }

    public static function top10ByCustomerAcquisition()
    {
        return DB::table('agent')
            ->leftJoin('customer', 'agent.id', '=', 'customer.referral_id')
            ->whereNotNull('customer.referral_id')
            ->select('agent.id', 'agent.store_name', DB::raw('COUNT(customer.id) as total_customers_acquired'))
            ->groupBy('agent.id', 'agent.store_name')
            ->orderByDesc('total_customers_acquired')
            ->limit(10)
            ->get();
    }
}
