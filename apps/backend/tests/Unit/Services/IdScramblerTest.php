<?php

namespace Tests\Unit\Services;

use App\Services\IdScrambler;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class IdScramblerTest extends TestCase
{
    public function test_order_never_changes(): void
    {
        $scrambler = new IdScrambler('key-used-only-in-tests');

        $this->assertSame(2095978659916, $scrambler->scramble(1));
        $this->assertSame(2842482508930, $scrambler->scramble(365000000000));
    }

    public function test_ids_never_share_a_number(): void
    {
        $scrambler = new IdScrambler('key-used-only-in-tests');

        $numbers = array_map($scrambler->scramble(...), range(1, 10000));

        $this->assertCount(10000, array_unique($numbers));
        $this->assertGreaterThanOrEqual(62 ** 6, min($numbers));
        $this->assertLessThan(62 ** 7, max($numbers));
    }

    public function test_requires_a_key(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('SHORT_CODE_KEY is not set');

        (new IdScrambler(''))->scramble(1);
    }
}
