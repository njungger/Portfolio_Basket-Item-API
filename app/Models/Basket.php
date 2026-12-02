<?php

namespace App\Models;

use App\Models\Item;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Basket extends Model
{
    protected $fillable = ['name','note','status'];
    public function items():HasMany
    {
        return $this->hasMany(Item::class);
    }
}
