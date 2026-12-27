<?php

namespace App\Services;

use Illuminate\Container\Attributes\Config;
use InvalidArgumentException;
use RuntimeException;

/**
 * Turns each id into a different number that looks random, using a Feistel
 * network. The result always has 7 characters in base 62.
 *
 * Never change the key or the number of rounds after the first URL is saved,
 * or new codes may repeat existing ones.
 */
class IdScrambler
{
    private const FIRST = 62 ** 6;

    private const TOTAL = 62 ** 7 - self::FIRST;

    private const HALF_BITS = 21;

    private const HALF_MASK = (1 << self::HALF_BITS) - 1;

    private const ROUNDS = 10;

    public function __construct(#[Config('short_code.key')] private string $key) {}

    public function scramble(int $id): int
    {
        if ($this->key === '') {
            throw new RuntimeException('SHORT_CODE_KEY is not set. Run: php artisan short-code:key');
        }

        if ($id < 1 || $id >= self::TOTAL) {
            throw new InvalidArgumentException('Id is out of range.');
        }

        $number = $id;

        do {
            $number = $this->shuffle($number);
        } while ($number >= self::TOTAL);

        return self::FIRST + $number;
    }

    private function shuffle(int $number): int
    {
        $left = $number >> self::HALF_BITS;
        $right = $number & self::HALF_MASK;

        for ($round = 1; $round <= self::ROUNDS; $round++) {
            [$left, $right] = [$right, $left ^ $this->mix($round, $right)];
        }

        return ($left << self::HALF_BITS) | $right;
    }

    private function mix(int $round, int $half): int
    {
        $hash = hash_hmac('sha256', "$round:$half", $this->key);

        return hexdec(substr($hash, 0, 12)) & self::HALF_MASK;
    }
}
