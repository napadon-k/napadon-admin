<?php

namespace Napadon\Admin\App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Latitude implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if( ! ( $value >= -90 && $value <= 90 ) ) {
            $fail('napadon-admin::validation.latitude')->translate();
        }
    }
}
