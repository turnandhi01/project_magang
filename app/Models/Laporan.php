<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'jadwal_id', 'petugas_id', 'status', 'catatan'
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }
}
