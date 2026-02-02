<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    protected $table = 'price_history';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function inventory()
    {
        return $this->belongsTo(RiceInventory::class, 'rice_inventory_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
