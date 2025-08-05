<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customer';

    public $timestamps = false; 
    public $incrementing = false; 
    protected $keyType = 'int'; 

    protected $fillable = [
        'id',
        'referral_id',
        'address',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
        'latitude',
        'longitude',
        'no_rekening',
        'buku_rekening',
        'point',
        'default_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'id');
    }
}
