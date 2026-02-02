<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceInventory extends Model
{
    protected $table = 'rice_inventory';
    protected $guarded = ['id'];

    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }
}
