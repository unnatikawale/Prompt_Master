<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\AiPrompt;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($level) {
            $level->slug = Str::slug($level->name);
        });

        static::updating(function ($level) {
            $level->slug = Str::slug($level->name);
        });
    }

    public function aiPrompts()
    {
        return $this->hasMany(AiPrompt::class, 'level_id');
    }
}
