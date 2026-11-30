<?php

declare(strict_types=1);

namespace Tests\Property;

use App\Core\Paginator;
use Eris\Generator;
use Eris\TestTrait;
use PHPUnit\Framework\TestCase;

/**
 * Property-based tests for Paginator.
 *
 * **Validates: Requirements — Paginator correctness**
 */
class PaginatorPropertyTest extends TestCase
{
    use TestTrait;

    /**
     * For any N in [0..1000] and P in [1..50]:
     *   totalPages() == max(1, ceil(N / P))
     */
    public function testTotalPagesEqualsRoundedDivision(): void
    {
        $this
            ->forAll(
                Generator\choose(0, 1000),
                Generator\choose(1, 50)
            )
            ->then(function (int $n, int $p) {
                $paginator   = new Paginator($n, $p, 1);
                $expected    = max(1, (int) ceil($n / $p));
                $this->assertSame($expected, $paginator->totalPages());
            });
    }

    /**
     * For any N in [0..1000], P in [1..50], and page in [1..50]:
     *   offset() == (page - 1) * P
     */
    public function testOffsetEqualsPageMinusOneTimesPerPage(): void
    {
        $this
            ->forAll(
                Generator\choose(0, 1000),
                Generator\choose(1, 50),
                Generator\choose(1, 50)
            )
            ->then(function (int $n, int $p, int $page) {
                $paginator = new Paginator($n, $p, $page);
                $expected  = ($page - 1) * $p;
                $this->assertSame($expected, $paginator->offset());
            });
    }
}
