<?php

namespace App\Helpers;

class YoutubeHelper
{
    public static function convertToEmbed($url) {
        // Pola regex untuk menangkap ID video dari berbagai bentuk URL
        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', // Pola untuk URL tipe 1 dan 2
            '/youtu\.be\/([a-zA-Z0-9_-]+)/',             // Pola untuk URL tipe 3 dan 4
            '/youtube\.com\/embed\/watch\?.*v=([a-zA-Z0-9_-]+)/', // Pola untuk URL tipe 5
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                $videoId = $matches[1];
                return "https://www.youtube.com/embed/$videoId";
            }
        }

        return ""; // Jika tidak cocok dengan pola apapun
    }
}
