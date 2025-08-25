<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Firefly\FilamentBlog\Traits\HasBlog; // trait untuk relasi blog

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasBlog;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo_path', // opsional, untuk avatar blog
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Tentukan apakah user bisa berkomentar di blog
     *
     * @return bool
     */
    public function canComment(): bool
    {
        // logika bisa disesuaikan, misal hanya user terverifikasi
        return true; // semua user bisa komentar
    }
}
