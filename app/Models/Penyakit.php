<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    protected $fillable = ['kode', 'nmpenyakit', 'keterangan', 'solusi'];

    public function basisAturans(): HasMany
    {
        return $this->hasMany(BasisAturan::class);
    }

    public function detailPenyakits(): HasMany
    {
        return $this->hasMany(DetailPenyakit::class);
    }
}
