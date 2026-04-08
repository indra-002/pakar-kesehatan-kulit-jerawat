<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $fillable = ['tanggal', 'nama_pengguna'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function detailKonsultasis(): HasMany
    {
        return $this->hasMany(DetailKonsultasi::class);
    }

    public function detailPenyakits(): HasMany
    {
        return $this->hasMany(DetailPenyakit::class);
    }
}
