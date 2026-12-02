<?php

class Annualizer
{
    public static function hitung(int|float $kasus, int $bulanData): float
    {
        if ($bulanData < 1 || $bulanData > 12) {
            throw new InvalidArgumentException('bulan_data harus 1 sampai 12');
        }

        return $kasus / $bulanData * 12;
    }
}
