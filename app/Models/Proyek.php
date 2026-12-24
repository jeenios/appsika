<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'proyeks';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function mandor()
    {
        return $this->belongsTo(User::class, 'mandor_id');
    }

    public function tukang()
    {
        return $this->hasMany(Tukang::class, 'proyek_id', 'id_proyek');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'proyek_id', 'id_proyek');
    }

    public function lembur()
    {
        return $this->hasMany(Lembur::class, 'proyek_id', 'id_proyek');
    }
}
