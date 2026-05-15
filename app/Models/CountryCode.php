<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'iso_code'
    ];

    protected $table = 'country_codes';

    /**
     * Get the formatted code with plus sign
     */
    public function getFormattedCodeAttribute()
    {
        return str_starts_with($this->code, '+') ? $this->code : "+{$this->code}";
    }
}
