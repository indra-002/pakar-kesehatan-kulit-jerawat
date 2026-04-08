<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BasisAturan extends Model
{
    protected $fillable = ['penyakit_id'];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailBasisAturan::class);
    }
}
