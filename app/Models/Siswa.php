<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\NilaiRapor;

class Siswa extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    /**
     * IMPORTANT: WAJIB untuk multi guard spatie
     */
    protected $guard_name = 'siswa';

    protected $fillable = [
        'foto',
        'nis',
        'nama',
        'email',
        'password',
        'jurusan_id',
        'kelas_id'
    ];

    /**
     * Auto assign role saat siswa dibuat
     */
    protected static function booted()
    {
        static::created(function ($siswa) {
            if (!$siswa->hasRole('siswa')) {
                $siswa->assignRole('siswa');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getPictureAttribute()
    {
        return asset('/storage/' . $this->foto);
    }

    public function getPictureDefaultAttribute()
    {
        return asset('/assets/images/default.png');
    }

    public function getCreatedAtAttribute()
    {
        return Carbon::parse($this->attributes['created_at'])
            ->translatedFormat('l, d F Y');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absens()
    {
        return $this->hasMany(Absen::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function nilais()
    {
        return $this->hasManyThrough(Nilai::class, Tugas::class);
    }

    public function nilaiRapor()
{
    return $this->hasMany(NilaiRapor::class, 'siswa_id');
}

    /*
    |--------------------------------------------------------------------------
    | CUSTOM LOGIC
    |--------------------------------------------------------------------------
    */

    public function siswaAbsenHariIni()
    {
        return $this->hasOne(Absen::class)
        ->whereNotNull('siswa_id')
        ->where('parent', '!=', 0)
        ->whereDate('created_at', now()->toDateString());
    }

    public function isAbsen($jadwalId)
    {
        return $this->absens()
        ->whereNotNull('siswa_id')
        ->where('parent', '!=', 0)
        ->where('jadwal_id', $jadwalId)
        ->whereDate('created_at', now()->toDateString());
    }
}