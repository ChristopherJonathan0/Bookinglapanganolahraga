<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Booking extends Model
{
    protected $fillable = [
        'user_ID',
        'lapangan_ID', 
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status_booking',
    ];
    public function users(): HasMany
    {
        return $this->hasMany(users::class, 'user_ID');
    }
    public function lapangans(): HasOne
    {
        return $this->HasOne(jenisolahragas::class, 'lapangan_ID');
    }
}
