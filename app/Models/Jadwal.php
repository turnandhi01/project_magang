<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = ['lokasi', 'tanggal', 'keterangan', 'id_petugas'];

    public function petugas()
{
    return $this->belongsTo(Petugas::class, 'id_petugas');
}

}


