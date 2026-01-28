<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    protected $table = 'parkings';

    protected $fillable = [
        'rfid_uid',
        'nama_pengguna',
        'lahan_id',
        'waktu_masuk',
        'waktu_keluar',
        'durasi_menit',
        'tarif',
        'status'
    ];

    protected $casts = [
        'waktu_masuk'  => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function lahan()
    {
        return $this->belongsTo(LahanParkir::class, 'lahan_id');
    }
}
