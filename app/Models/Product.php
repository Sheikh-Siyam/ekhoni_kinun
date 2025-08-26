<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function shopOwner()
    {
        return $this->belongsTo(App\Models\ShopOwnerDetails::class);
    }

    public function category()
    {
        return $this->belongsTo(App\Models\Category::class);
    }
}
