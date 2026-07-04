<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PilihanJawaban extends Model
{
    protected $fillable = [
        'pertanyaan_id',
        'kode',
        'jawaban',
        'urutan',
    ];

    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(Pertanyaan::class);
    }

    public function ruleConditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class);
    }
}
