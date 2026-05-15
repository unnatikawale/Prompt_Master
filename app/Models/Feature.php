<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\AiPrompt;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($feature) {
            $feature->slug = Str::slug($feature->name);
        });

        static::updating(function ($feature) {
            $feature->slug = Str::slug($feature->name);
        });
    }

    public function aiPrompts()
    {
        return $this->belongsToMany(AiPrompt::class, 'ai_prompt_feature', 'feature_id', 'ai_prompt_id');
    }
}
