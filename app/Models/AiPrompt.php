<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AiPrompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'input_text',
        'category',
        'output_text',
        'process',
        'output_image',
        'created_by',
        'level_id',
        'level',
        'price'
    ];

    protected $attributes = [
        'price' => 0
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'price' => 'float'
    ];

    public function creator()
    {
        return $this->belongsTo(AdminDetail::class, 'created_by');
    }

    /**
     * Likes associated with this prompt.
     */
    public function likes()
    {
        return $this->hasMany(PromptLike::class, 'prompt_id');
    }

    /**
     * Get the level associated with the prompt.
     */
    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
