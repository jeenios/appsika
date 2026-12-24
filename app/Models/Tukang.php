<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Tukang extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tukangs';

    protected $fillable = [
        'nama_tukang',
        'email',
        'password',
        'proyek_id',
        'upah_harian',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'upah_harian' => 'decimal:2',
        ];
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'tukang_id');
    }

    public function lembur()
    {
        return $this->hasMany(Lembur::class, 'tukang_id');
    }

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'tukang_id');
    }
}
