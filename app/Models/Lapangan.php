<?php

namespace App\Models;
use App\Models\Jenislapangan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Lapangan extends Model
{
    protected $primaryKey = 'lapangan_id';
    protected $fillable = [
            'nama_lapangan',
            'lokasi',
            'harga_per_jam',
            'status',
    ];
    public function sport(): BelongsTo
    {
        return $this->belongsTo(Jenislapangan::class, 'sport_id');
    }
}
