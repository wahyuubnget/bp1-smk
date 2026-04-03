<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = ['kd_kelas'];
    public $timestamps = false;
    // protected $with = ['jadwals'];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
    
    public function gurus()
    {
        return $this->belongsToMany(Guru::class);
    }

    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
    
}
