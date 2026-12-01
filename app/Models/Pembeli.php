<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    protected $guarded = [];
    public function pembeli(){
        return $this->belongsTo(Pelanggan::class, 'customer_id');
    }
}
