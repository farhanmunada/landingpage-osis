<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProkerTag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function prokers()
    {
        return $this->belongsToMany(Proker::class);
    }

    protected static function boot()
    {
        parent::boot();

        // otomatis buat slug saat create
        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name);
            }
        });

        // otomatis update slug kalau name berubah
        static::updating(function ($tag) {
            if ($tag->isDirty('name')) {
                $tag->slug = Str::slug($tag->name);
            }
        });
    }
}
