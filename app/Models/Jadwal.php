<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $fillable = ['kelas_id','guru_id','mapel_id','hari','jam_masuk','jam_keluar'];
    public $timestamps = false;

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
    
    public function absens()
    {
        return $this->hasMany(Absen::class);
    }

    // public function absenParent()
    // {
    //     return $this->hasOne(Absen::class)
    //                 ->whereParent(0)
    //                 ->whereDate('created_at', date('Y-m-d'));
    // }
}
