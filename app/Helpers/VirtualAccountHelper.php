<?php

namespace App\Helpers;

final class VirtualAccountHelper
{
    /**
     * Format VA max 16 digit: NOVA + NIS (NIS dipad 0 di tengah sampai total 16).
     * Contoh: nova=96240, nis=27284023 => 9624000027284023
     */
    public static function format(?string $nis, ?string $nova = null, int $maxLength = 16): string
    {
        $nova = (string) ($nova ?? config('app.nova'));
        $nisDigits = preg_replace('/\D+/', '', (string) $nis);

        if ($nisDigits === '') {
            return '-';
        }

        $nisLength = max($maxLength - strlen($nova), 0);
        if (strlen($nisDigits) > $nisLength) {
            $nisDigits = substr($nisDigits, -$nisLength);
        }

        return $nova . str_pad($nisDigits, $nisLength, '0', STR_PAD_LEFT);
    }
}
