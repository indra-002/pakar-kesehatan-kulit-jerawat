<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $fillable = ['kode', 'nmgejala'];

    public function detailBasisAturans(): HasMany
    {
        return $this->hasMany(DetailBasisAturan::class);
    }

    public function detailKonsultasis(): HasMany
    {
        return $this->hasMany(DetailKonsultasi::class);
    }
}
