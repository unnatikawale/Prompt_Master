<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptUsed extends Model
{
    use HasFactory;

    protected $table = 'prompt_used';

    protected $fillable = [
        'user_id',
        'prompt_id',
        'input_text',
        'output_text',
        'output_image',
        'category',
        'level',
        'price',
        'used_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that used the prompt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the prompt that was used.
     */
    public function prompt(): BelongsTo
    {
        return $this->belongsTo(AiPrompt::class, 'prompt_id');
    }
}
