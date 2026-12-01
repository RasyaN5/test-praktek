<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $guarded = [];
    public function pembeli(){
        return $this->hasMany(Pembeli::class, 'customer_id');
    }
}
