<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tukang extends Model
{
    protected $table = 'tukangs';

    protected $fillable = [
        'user_id',
        'proyek_id',
        'upah_harian',
        'status',
        'kode_qr',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function proyek(): BelongsTo
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'user_id', 'user_id');
    }

    public function lembur(): HasMany
    {
        return $this->hasMany(Lembur::class, 'user_id', 'user_id');
    }

    public function penggajian(): HasMany
    {
        return $this->hasMany(Penggajian::class, 'user_id', 'user_id');
    }
}
