<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    protected $fillable = [
        'user_id',
        'periode_id',
        'admin_id',
        'total_kehadiran',
        'upah_harian',
        'total_upah',
        'total_lembur',
        'upah_lembur',
        'total_gaji',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeGaji::class, 'periode_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
