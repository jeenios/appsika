<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lembur extends Model
{
    protected $fillable = [
        'user_id',
        'mandor_id',
        'proyek_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total_jam',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mandor()
    {
        return $this->belongsTo(User::class, 'mandor_id');
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }
}
