<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class EmailOrPhone implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Check if the value is a valid email
        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return true;
        }

        // Check if the value is a valid phone number (10 digits, optionally starting with + or digits)
        return preg_match('/^\+?[0-9]{10,15}$/', $value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute must be a valid email address or phone number.';
    }
}
