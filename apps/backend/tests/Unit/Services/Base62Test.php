<?php

namespace Tests\Unit\Services;

use App\Services\Base62;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class Base62Test extends TestCase
{
    public function test_encodes_number_to_base62(): void
    {
        $base62 = new Base62;

        $this->assertSame('6QPenmC', $base62->encode(365000000000));
        $this->assertSame('1000', $base62->encode(238328));
        $this->assertSame('zzzzzzz', $base62->encode(3521614606207));
    }

    public function test_rejects_number_less_than_one(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Base62)->encode(0);
    }
}
