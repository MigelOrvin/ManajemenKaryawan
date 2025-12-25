<?php

namespace App\Services;

class PayrollCalculator
{
    /**
     * Compute applied potongan and resulting gaji_bersih.
     * potonganInput: requested deduction amount (int)
     * totalPinjaman: current outstanding loan (int)
     * gajiKotor: gross salary (int)
     * Returns: ['potongan_applied' => int, 'gaji_bersih' => int]
     */
    public function applyPotongan(int $potonganInput, int $totalPinjaman, int $gajiKotor): array
    {
        $pot = max(0, intval($potonganInput));
        $applied = min($pot, max(0, intval($totalPinjaman)), max(0, intval($gajiKotor)));
        $gaji_bersih = max(0, intval($gajiKotor) - intval($applied));
        return ['potongan_applied' => intval($applied), 'gaji_bersih' => intval($gaji_bersih)];
    }
}
