<?php

namespace App\Services;

use InvalidArgumentException;

class Base62
{
    private const ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

    public function encode(int $number): string
    {

        if ($number < 1) {
            throw new InvalidArgumentException('Number must be greater than zero.');
        }

        $code = '';

        while ($number > 0) {
            $remainder = $number % 62;
            $character = self::ALPHABET[$remainder];
            $code = $character.$code;
            $number = intdiv($number, 62);
        }

        return $code;
    }
}
