<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $fillable = [
        'tukang_id',
        'proyek_id',
        'tanggal',
        'jam_absen',
        'jam_keluar',
        'latitude',
        'longitude',
        'latitude_keluar',
        'longitude_keluar',
        'status_kehadiran',
    ];

    public function tukang()
    {
        return $this->belongsTo(Tukang::class, 'tukang_id', 'id');
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id', 'id');
    }
}
