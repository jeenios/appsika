<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $fillable = [
        'user_id',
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }
}
