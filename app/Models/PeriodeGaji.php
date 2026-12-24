<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeGaji extends Model
{
    protected $table = 'periode_gajis';

    protected $fillable = [
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'periode_id');
    }
}
