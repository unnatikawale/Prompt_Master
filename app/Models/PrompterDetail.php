<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrompterDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'prompter_details';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'mobile_number',
        'password',
        'prompt_experience',
        'prompt_content',
        'criteria',
        // New bank fields
        'bank_name',
        'bank_code_ifsc',
        'recipient_name',
        'account_number',
        'upi_id',
        'paypal_id',
    ];

    /**
     * The attributes that should be hidden for arrays and JSON.
     */
    protected $hidden = [
        'password',
    ];
}

