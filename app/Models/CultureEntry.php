<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Satu foto dan teks pendamping dalam urutan bacaan budaya. */
class CultureEntry extends Model
{
    protected $guarded = [];

    /** Profil budaya yang memiliki entri ini. */
    public function culture(): BelongsTo
    {
        return $this->belongsTo(Culture::class);
    }
}
