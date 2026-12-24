<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lembur extends Model
{
    protected $fillable = [
        'tukang_id',
        'mandor_id',
        'proyek_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total_jam',
    ];

    public function tukang()
    {
        return $this->belongsTo(Tukang::class, 'tukang_id');
    }

    public function mandor()
    {
        return $this->belongsTo(User::class, 'mandor_id');
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id', 'id');
    }
}
