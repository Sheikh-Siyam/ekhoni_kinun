<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopOwnerDetails extends Model
{
     public function categories()
    {
        return $this->hasMany(App\Models\Category::class);
    }

    public function products()
    {
        return $this->hasMany(App\Models\Product::class);
    }
}
