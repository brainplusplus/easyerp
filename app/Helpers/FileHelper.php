<?php

namespace App\Helpers;

class FileHelper
{
    public static function getFileType($filePath): string {
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        // Memeriksa apakah ekstensi file adalah PDF
        if ($fileExtension === 'pdf') {
            return 'PDF';
        }

        // Memeriksa apakah ekstensi file adalah gambar (PNG, JPG, JPEG)
        if (in_array($fileExtension, ['png', 'jpg', 'jpeg'])) {
            return 'Image';
        }

        // Jika ekstensi file tidak cocok dengan PDF atau gambar
        return 'Unknown';
    }
}
