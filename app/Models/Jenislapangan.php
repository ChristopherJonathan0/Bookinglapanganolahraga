<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenislapangan extends Model
{
    protected $fillable = [
            'nama_lapangan',
            'deskripsi',
    ];
        public function lapangans(): HasMany
    {
        return $this->hasMany(Lapangan::class, 'sport_id');
    }
}
