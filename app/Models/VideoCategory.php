<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VideoCategory extends Model
{
    protected $fillable = [
        'title',
        'caption',
        'iframe_code',
        'created_by',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($videoCategory) {
            $videoCategory->slug = Str::slug($videoCategory->title);
        });

        static::updating(function ($videoCategory) {
            $videoCategory->slug = Str::slug($videoCategory->title);
        });
    }

    public function creator()
    {
        return $this->belongsTo(AdminDetail::class, 'created_by');
    }
}
