<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/bootstrap.php';

class AnnualizerTest extends TestCase
{
    public function testSesuaiTabel33(): void
    {
        $this->assertEqualsWithDelta(3.6, Annualizer::hitung(3, 10), 1e-9);
        $this->assertEqualsWithDelta(2.4, Annualizer::hitung(2, 10), 1e-9);
        $this->assertEqualsWithDelta(1.2, Annualizer::hitung(1, 10), 1e-9);
        $this->assertSame(0.0, Annualizer::hitung(0, 10));
    }

    public function testTahunPenuhTidakBerubah(): void
    {
        $this->assertSame(5.0, Annualizer::hitung(5, 12));
    }

    public function testBulanDataTidakValid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Annualizer::hitung(3, 0);
    }
}
