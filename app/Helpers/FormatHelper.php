<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Class FormatHelper
 *
 * Provides common formatting utilities.
 *
 * @package App\Helpers
 */
class FormatHelper
{
    /**
     * Format a numeric amount into Indonesian Rupiah format.
     *
     * @param float $amount
     * @return string
     */
    public static function rupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Format a date into Indonesian readable string.
     *
     * @param string $date
     * @return string
     */
    public static function tanggalIndonesia(string $date): string
    {
        return $date;
    }

    /**
     * Calculate percentage progress between current and target amount.
     *
     * @param float $current
     * @param float $target
     * @return float
     */
    public static function persentaseProgress(float $current, float $target): float
    {
        if ($target <= 0) {
            return 0.0;
        }

        $percentage = ($current / $target) * 100;
        return round(min($percentage, 100.0), 2);
    }
}
