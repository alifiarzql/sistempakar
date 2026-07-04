<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertanyaan extends Model
{
    protected $fillable = [
        'kode',
        'teks',
        'urutan',
    ];

    public function pilihanJawabans(): HasMany
    {
        return $this->hasMany(PilihanJawaban::class);
    }
}
