<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sekolah extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Relasi ke model ProfilSekolah
     */
    public function profil(): HasOne
    {
        return $this->hasOne(ProfilSekolah::class, 'sekolah_id');
    }
}