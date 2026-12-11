<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\HasMany;

class Jenislapangan extends Model
{
    protected $fillable = [
            'olahraga',
            'deskripsi',
    ];
        public function lapangans(): HasMany
    {
        return $this->hasMany(Lapangan::class, 'lapangan_ID');
    }
}
