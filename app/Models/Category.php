<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function shopOwner()
    {
        return $this->belongsTo(App\Models\ShopOwnerDetails::class);
    }

    public function products()
    {
        return $this->hasMany(App\Models\Product::class, 'product_category');
    }
}
