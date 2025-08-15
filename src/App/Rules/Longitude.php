<?php

namespace Napadon\Admin\App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Longitude implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( ! ( $value >= -180 && $value <= 180 ) ) {
            $fail('napadon-admin::validation.longitude')->translate();
        }
    }
}
