<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Barang extends Model
{
    
    protected $table = 'barang';
    protected $guarded = [];
    public function Kategori(){
        return $this->belongsTo(Kategori::class,'category_id');
    }
}
