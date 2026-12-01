<?php

namespace Tests\Unit;

use App\Services\PointCalculatorService;
use PHPUnit\Framework\TestCase;

class PointCalculatorServiceTest extends TestCase
{
    private PointCalculatorService $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PointCalculatorService();
    }

    public function test_botol_point_calculation_for_all_grades(): void
    {
        // Grade A = 5, B = 4, C = 3, D = 2 per botol
        $this->assertEquals(50, $this->calculator->calculateWastePoints('botol', 'A', 10, null));
        $this->assertEquals(40, $this->calculator->calculateWastePoints('botol', 'B', 10, null));
        $this->assertEquals(30, $this->calculator->calculateWastePoints('botol', 'C', 10, null));
        $this->assertEquals(20, $this->calculator->calculateWastePoints('botol', 'D', 10, null));
    }

    public function test_kaleng_point_calculation_uses_500_gram_floor_units(): void
    {
        // 1000g Grade A = (1000 / 500) * 5 = 10
        $this->assertEquals(10, $this->calculator->calculateWastePoints('kaleng', 'A', null, 1000));

        // 999g Grade A = floor(999 / 500) * 5 = 1 * 5 = 5
        $this->assertEquals(5, $this->calculator->calculateWastePoints('kaleng', 'A', null, 999));

        // 499g Grade A = floor(499 / 500) * 5 = 0
        $this->assertEquals(0, $this->calculator->calculateWastePoints('kaleng', 'A', null, 499));

        // 1500g Grade B = 3 * 4 = 12
        $this->assertEquals(12, $this->calculator->calculateWastePoints('kaleng', 'B', null, 1500));

        // 500g Grade C = 1 * 3 = 3; Grade D = 1 * 2 = 2
        $this->assertEquals(3, $this->calculator->calculateWastePoints('kaleng', 'C', null, 500));
        $this->assertEquals(2, $this->calculator->calculateWastePoints('kaleng', 'D', null, 500));
    }

    public function test_convert_points_to_idr(): void
    {
        // 10 Poin = Rp 1.000 (1 Poin = Rp 100)
        $this->assertEquals(1000, $this->calculator->convertPointsToIdr(10));
        $this->assertEquals(2000, $this->calculator->convertPointsToIdr(20));
        $this->assertEquals(10000, $this->calculator->convertPointsToIdr(100));
        $this->assertEquals(0, $this->calculator->convertPointsToIdr(-5));
    }
}
