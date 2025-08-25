<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AnggotaOSIS extends Model
{
    use HasFactory;

    // Tambahkan field-field yang boleh diisi mass assignment
    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'kelas',
        'tampilan',
        'slug',
    ];

    // Membuat slug otomatis dari nama
    protected static function booted()
    {
        static::creating(function ($anggota) {
            $anggota->slug = Str::slug($anggota->nama);
        });
    }
}
