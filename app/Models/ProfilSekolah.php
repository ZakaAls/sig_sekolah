<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $fillable = [
        'sekolah_id', 'kepala_sekolah', 'email', 'website',
        'tahun_berdiri', 'akreditasi', 'jumlah_siswa',
        'jumlah_guru', 'deskripsi',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }
}
