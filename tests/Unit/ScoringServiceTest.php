<?php

namespace Tests\Unit;

use App\Services\ScoringService;
use Tests\TestCase;

class ScoringServiceTest extends TestCase
{
    private ScoringService $scoring;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scoring = new ScoringService();
    }

    public function test_three_point_scale_is_converted_to_five_point(): void
    {
        $this->assertEqualsWithDelta(1.0, $this->scoring->toFivePoint(1, 3), 0.0001);
        $this->assertEqualsWithDelta(3.0, $this->scoring->toFivePoint(2, 3), 0.0001);
        $this->assertEqualsWithDelta(5.0, $this->scoring->toFivePoint(3, 3), 0.0001);
        $this->assertEqualsWithDelta(4.0, $this->scoring->toFivePoint(4, 5), 0.0001);
    }

    public function test_band_boundaries(): void
    {
        $this->assertSame('kurang', $this->scoring->band(2.33));
        $this->assertSame('cukup', $this->scoring->band(2.34));
        $this->assertSame('cukup', $this->scoring->band(3.66));
        $this->assertSame('baik', $this->scoring->band(3.67));
    }

    public function test_status_boundaries_on_hundred_scale(): void
    {
        $this->assertSame('kurang', $this->scoring->status(49));
        $this->assertSame('cukup', $this->scoring->status(50));
        $this->assertSame('cukup', $this->scoring->status(74));
        $this->assertSame('baik', $this->scoring->status(75));
    }

    public function test_scores_average_per_question_then_per_factor(): void
    {
        $rows = [
            ['code' => 'OH1', 'factor_id' => 3, 'scale' => 3, 'value' => 3],   // -> 5
            ['code' => 'OH2', 'factor_id' => 3, 'scale' => 3, 'value' => 1],   // -> 1, faktor 3 = 3.0
            ['code' => 'OH7', 'factor_id' => 2, 'scale' => 5, 'value' => 4],
            ['code' => 'OH7', 'factor_id' => 2, 'scale' => 5, 'value' => 5],   // rata-rata 4.5
        ];

        $result = $this->scoring->score($rows);

        $this->assertSame(3.0, $result['factors'][3]);
        $this->assertSame(4.5, $result['factors'][2]);
        $this->assertSame(3.75, $result['total']);
        $this->assertSame('baik', $result['band']);
    }

    public function test_factor_without_answers_is_null_and_ignored_in_total(): void
    {
        $result = $this->scoring->score([
            ['code' => 'OH7', 'factor_id' => 2, 'scale' => 5, 'value' => 2],
        ]);

        $this->assertNull($result['factors'][1]);
        $this->assertSame(2.0, $result['total']);   // bukan ditarik ke bawah oleh faktor kosong
        $this->assertSame('kurang', $result['band']);
    }

    public function test_no_answers_gives_no_total(): void
    {
        $result = $this->scoring->score([]);

        $this->assertNull($result['total']);
        $this->assertNull($result['band']);
    }

    public function test_weakest_factor(): void
    {
        $this->assertSame(4, $this->scoring->weakestFactor([1 => 4.0, 2 => 3.0, 3 => null, 4 => 2.1]));
        $this->assertNull($this->scoring->weakestFactor([1 => null]));
    }
}
