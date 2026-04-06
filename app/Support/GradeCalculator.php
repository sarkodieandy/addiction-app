<?php

namespace App\Support;

class GradeCalculator
{
    public static function total(float|int $classScore, float|int $examScore): float
    {
        return round((float) $classScore + (float) $examScore, 2);
    }

    public static function grade(float|int $total): string
    {
        return match (true) {
            $total >= 80 => 'A',
            $total >= 70 => 'B',
            $total >= 60 => 'C',
            $total >= 50 => 'D',
            $total >= 40 => 'E',
            default => 'F',
        };
    }
}
