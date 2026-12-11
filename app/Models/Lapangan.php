<?php

namespace App\Models;
use App\Models\Jenislapangan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Lapangan extends Model
{
    protected $primaryKey = 'id';
    protected $fillable = [
            'nama',
            'lokasi',
            'harga_per_jam',
            'status',
    ];
    public function jenislapangans(): BelongsTo
    {
        return $this->belongsTo(Jenislapangan::class, 'jenisLapangan_ID');
    }
}
