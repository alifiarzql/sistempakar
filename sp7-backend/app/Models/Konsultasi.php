<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $fillable = [
        'user_id',
        'jawaban_json',
        'hasil_tanaman_id',
        'alasan',
    ];

    protected $casts = [
        'jawaban_json' => 'array',
        'alasan' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasilTanaman(): BelongsTo
    {
        return $this->belongsTo(Tanaman::class, 'hasil_tanaman_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(KonsultasiDetail::class);
    }
}
