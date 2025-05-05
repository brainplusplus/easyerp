<?php

namespace App\Helpers;

class ChartHelper
{
    public static function generateRandomColors($numColors) {
        $colors = [];
        $step = 360 / $numColors; // Langkah untuk memastikan warna yang berbeda

        for ($i = 0; $i < $numColors; $i++) {
            $hue = $i * $step; // Mengatur hue agar berbeda
            $saturation = rand(70, 100); // Saturasi acak antara 70 dan 100
            $lightness = rand(40, 60); // Kecerahan acak antara 40 dan 60

            $colors[] = self::hslToHex($hue, $saturation, $lightness);
        }

        return $colors;
    }

    public static function hslToHex($h, $s, $l) {
        $s /= 100;
        $l /= 100;

        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
        $m = $l - $c / 2;

        if ($h < 60) {
            $r = $c; $g = $x; $b = 0;
        } elseif ($h < 120) {
            $r = $x; $g = $c; $b = 0;
        } elseif ($h < 180) {
            $r = 0; $g = $c; $b = $x;
        } elseif ($h < 240) {
            $r = 0; $g = $x; $b = $c;
        } elseif ($h < 300) {
            $r = $x; $g = 0; $b = $c;
        } else {
            $r = $c; $g = 0; $b = $x;
        }

        $r = floor(($r + $m) * 255);
        $g = floor(($g + $m) * 255);
        $b = floor(($b + $m) * 255);

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }

}
