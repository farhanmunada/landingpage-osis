<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProkerCategory extends Model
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
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        // otomatis update slug kalau name berubah
        static::updating(function ($category) {
            if ($category->isDirty('name')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
