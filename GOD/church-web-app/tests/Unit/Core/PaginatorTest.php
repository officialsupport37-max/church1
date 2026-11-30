<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Paginator;
use PHPUnit\Framework\TestCase;

class PaginatorTest extends TestCase
{
    public function testOffsetCalculation(): void
    {
        $paginator = new Paginator(100, 10, 2);
        $this->assertSame(10, $paginator->offset());
    }

    public function testTotalPagesCalculation(): void
    {
        $paginator = new Paginator(100, 10, 1);
        $this->assertSame(10, $paginator->totalPages());
    }

    public function testTotalPagesMinimumOne(): void
    {
        $paginator = new Paginator(0, 10, 1);
        $this->assertSame(1, $paginator->totalPages());
    }

    public function testHasPrevFalseOnFirstPage(): void
    {
        $paginator = new Paginator(100, 10, 1);
        $this->assertFalse($paginator->hasPrev());
    }

    public function testHasPrevTrueOnSecondPage(): void
    {
        $paginator = new Paginator(100, 10, 2);
        $this->assertTrue($paginator->hasPrev());
    }

    public function testHasNextTrueWhenMorePages(): void
    {
        $paginator = new Paginator(100, 10, 1);
        $this->assertTrue($paginator->hasNext());
    }

    public function testHasNextFalseOnLastPage(): void
    {
        $paginator = new Paginator(100, 10, 10);
        $this->assertFalse($paginator->hasNext());
    }
}
