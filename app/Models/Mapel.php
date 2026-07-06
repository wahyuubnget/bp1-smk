<?php

namespace App\Models;

use App\Models\Materi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mapel extends Model
{
    use HasFactory;

    protected $fillable = ['kd_mapel','nm_mapel','sks'];
    // protected $with = ['materis'];
    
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

    public function setNmmapelAttribute($value)
    {
        return $this->attributes['nm_mapel'] = strtolower($value);
    }

    public function getNmmapelAttribute()
    {
        return strtoupper($this->attributes['nm_mapel']);
    }

    public function getKdmapelAttribute()
    {
        return strtoupper($this->attributes['kd_mapel']);
    }
}


