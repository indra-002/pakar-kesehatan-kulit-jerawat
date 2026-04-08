<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBasisAturan extends Model
{
    protected $fillable = ['basis_aturan_id', 'gejala_id'];

    public function basisAturan(): BelongsTo
    {
        return $this->belongsTo(BasisAturan::class);
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class);
    }
}
