<?php

namespace App\Models;

use App\Traits\HasEncryptedRoutes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, HasEncryptedRoutes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'image', 'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        
        // Return storage URL
        return url('storage/' . $this->image);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }


}
