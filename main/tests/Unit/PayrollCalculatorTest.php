<?php

use PHPUnit\Framework\TestCase;
use App\Services\PayrollCalculator;

class PayrollCalculatorTest extends TestCase
{
    public function test_no_potongan()
    {
        $c = new PayrollCalculator();
        $res = $c->applyPotongan(0, 100000, 500000);
        $this->assertEquals(0, $res['potongan_applied']);
        $this->assertEquals(500000, $res['gaji_bersih']);
    }

    public function test_potongan_less_than_pinjaman_and_gaji()
    {
        $c = new PayrollCalculator();
        $res = $c->applyPotongan(100000, 200000, 500000);
        $this->assertEquals(100000, $res['potongan_applied']);
        $this->assertEquals(400000, $res['gaji_bersih']);
    }

    public function test_potongan_more_than_pinjaman_is_clamped()
    {
        $c = new PayrollCalculator();
        $res = $c->applyPotongan(300000, 200000, 500000);
        // cannot apply more than outstanding pinjaman
        $this->assertEquals(200000, $res['potongan_applied']);
        $this->assertEquals(300000, $res['gaji_bersih']);
    }

    public function test_potongan_more_than_gaji_is_clamped_to_gaji()
    {
        $c = new PayrollCalculator();
        $res = $c->applyPotongan(600000, 1000000, 500000);
        // cannot deduct more than gross salary
        $this->assertEquals(500000, $res['potongan_applied']);
        $this->assertEquals(0, $res['gaji_bersih']);
    }

    public function test_negative_inputs_are_handled()
    {
        $c = new PayrollCalculator();
        $res = $c->applyPotongan(-1000, -2000, -5000);
        $this->assertEquals(0, $res['potongan_applied']);
        $this->assertEquals(0, $res['gaji_bersih']);
    }
}
