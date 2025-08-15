<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    public function jabatan()
{
    return $this->belongsTo(Jabatan::class, 'jabatan_id');
}

    use HasFactory;

    protected $table = 'petugas';
    
protected $fillable = ['nama', 'no_hp', 'alamat', 'jabatan'];

}


