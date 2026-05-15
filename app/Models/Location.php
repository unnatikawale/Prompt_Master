<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\AiPrompt;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($location) {
            $location->slug = Str::slug($location->name);
        });

        static::updating(function ($location) {
            $location->slug = Str::slug($location->name);
        });
    }

    public function aiPrompts()
    {
        return $this->hasMany(AiPrompt::class);
    }
}