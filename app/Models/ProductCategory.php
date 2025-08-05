<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'parent_id', 'icon', 'icon_web', 'status', 'ordering'
    ];

    public function parentCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_id', 'id');
    }

    public function subCategories()
    {
        return $this->hasMany(ProductCategory::class, 'parent_id', 'id');
    }
}
