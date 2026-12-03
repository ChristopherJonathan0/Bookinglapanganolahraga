<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'lapangan_id', 
        'tanggal_booking',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status_booking',
    ];
    public function users(): HasMany
    {
        return $this->hasMany(users::class);
    }
    public function jenisolahragas(): HasOne
    {
        return $this->HasOne(jenisolahragas::class);
    }
}
