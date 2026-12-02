<?php

namespace App\Models;

use App\Models\Basket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    protected $fillable=['basket_id','name','qty','price'];
    public function basket():BelongsTo
    {
        return $this->belongsTo(Basket::class);
    }
}
