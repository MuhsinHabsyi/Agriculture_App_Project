<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materials';
    protected $guarded = ['id'];

    public function costs()
    {
        return $this->hasMany(OperationalCost::class);
    }
}
