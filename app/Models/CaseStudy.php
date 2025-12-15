<?php

namespace App\Models;

use App\Traits\HasEncryptedRoutes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    use HasFactory, HasEncryptedRoutes;

    protected $fillable = [
        'title', 'slug', 'client_name', 'challenge', 'solution', 'results',
        'image', 'technologies', 'project_url', 'completion_date', 'is_featured'
    ];

    protected $casts = [
        'technologies' => 'array',
        'completion_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('assets/placeholder-case-study.jpg');
        }
        
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        
        return asset('storage/' . $this->image);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($caseStudy) {
            if (empty($caseStudy->slug)) {
                $caseStudy->slug = Str::slug($caseStudy->title);
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
