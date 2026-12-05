<?php

namespace Tests\Unit;

use App\Models\Nilai;
use PHPUnit\Framework\TestCase;

class NilaiKurikulumMerdekaTest extends TestCase
{
    public function test_rumus_nilai_akhir_rata_rata_slm_dan_sas_dibulatkan()
    {
        // (85 + 90) / 2 = 87.5 -> dibulatkan ke bilangan bulat terdekat = 88
        $this->assertSame(88, Nilai::hitungNilaiAkhir(85, 90));

        // (80 + 80.4) / 2 = 80.2 -> dibulatkan = 80
        $this->assertSame(80, Nilai::hitungNilaiAkhir(80, 80.4));

        // (88 + 90) / 2 = 89 -> 89
        $this->assertSame(89, Nilai::hitungNilaiAkhir(88, 90));
    }

    public function test_predikat_sesuai_rentang()
    {
        $this->assertSame('A', Nilai::hitungPredikat(90));
        $this->assertSame('B', Nilai::hitungPredikat(85));
        $this->assertSame('C', Nilai::hitungPredikat(75));
        $this->assertSame('D', Nilai::hitungPredikat(69));
    }
}
