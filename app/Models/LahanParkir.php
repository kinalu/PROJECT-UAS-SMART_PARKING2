<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LahanParkir extends Model
{

    protected $table = 'lahan_parkirs';


    protected $fillable = [
        'nama_lahan',
        'status'
    ];

    public function parkings()
    {
        return $this->hasMany(Parking::class, 'lahan_id');
    }
}
