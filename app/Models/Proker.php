<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Firefly\FilamentBlog\Models\Category as FblogCategory;
use Firefly\FilamentBlog\Models\Tag as FblogTag;

class Proker extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
        'slug',
        'foto',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($proker) {
            if (empty($proker->slug)) {
                $proker->slug = Str::slug($proker->judul);
            }
        });

        static::updating(function ($proker) {
            if ($proker->isDirty('judul')) {
                $proker->slug = Str::slug($proker->judul);
            }
        });
    }

    public function categories()
    {
        // Pivot table: proker_category_proker
        return $this->belongsToMany(ProkerCategory::class, 'proker_category_proker');
    }

    public function tags()
    {
        // Pivot table: proker_proker_tag
        return $this->belongsToMany(ProkerTag::class, 'proker_proker_tag');
    }
}
