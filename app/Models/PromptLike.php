<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'prompt_id',
        'user_id',
    ];

    public function prompt()
    {
        return $this->belongsTo(AiPrompt::class, 'prompt_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
