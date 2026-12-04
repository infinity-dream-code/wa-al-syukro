<?php

namespace App\Helpers;

final class VirtualAccountHelper
{
    /**
     * Format VA: NOVA + NIS (NIS dipad 16 digit dengan 0 di depan/tengah).
     * Contoh: nova=96240, nis=12345 => 96240000000000012345
     */
    public static function format(?string $nis, ?string $nova = null): string
    {
        $nova = (string) ($nova ?? config('app.nova'));
        $nisDigits = preg_replace('/\D+/', '', (string) $nis);

        if ($nisDigits === '') {
            return '-';
        }

        return $nova . str_pad($nisDigits, 16, '0', STR_PAD_LEFT);
    }
}
