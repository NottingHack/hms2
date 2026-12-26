<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhonewordRule implements ValidationRule
{
    /**
     * @var string
     */
    protected $extension;

    public function __construct(string $extension)
    {
        $this->extension = $extension;
    }

    /**
     * Run the validation rule.
     *
     * @param string $attribute
     * @param mixed $value
     * @param Closure $fail
     *
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (strlen($value) == 0) {
            return;
        }

        if (strlen($value) !== strlen($this->extension)) {
            $fail('A phoneword should be the same length as the number.');

            return;
        }

        $digits = [
            0 => '0',
            1 => '1',
            2 => '2ABC',
            3 => '3DEF',
            4 => '4GHI',
            5 => '5JKL',
            6 => '6MNO',
            7 => '7PRS',
            8 => '8TUV',
            9 => '9WXY',
        ];

        foreach (str_split($this->extension) as $index => $digit) {
            if (! str_contains($digits[$digit], $value[$index])) {
                $fail($value[$index] . ' is not a valid phoneword character for ' . $digit);

                return;
            }
        }
    }
}
