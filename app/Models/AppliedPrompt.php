<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppliedPrompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'input_text',
        'output_text',
        'process',
        'images',
        'category',
        'pricing_type',
        'price',
        'created_by',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
    ];
}
