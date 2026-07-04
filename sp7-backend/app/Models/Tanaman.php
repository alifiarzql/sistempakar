<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tanaman extends Model
{
    protected $table = 'tanamen';

    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
        'harga',
        'cara_perawatan',
    ];

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class, 'tanaman_id');
    }
}

