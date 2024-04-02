<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class CustomEmailRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = DB::table('users')
            ->where('email', '=', $value)
            ->whereNotNull('email_verified_at')
            ->whereNull('deleted_at')
            ->exists();

        if ($exists) {
            $fail("メールアドレスの値は既に登録されています。");
        }
    }
}
