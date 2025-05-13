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

        if (in_array($fileExtension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'])) {
            return 'Document';
        }

        // Jika ekstensi file tidak cocok dengan PDF atau gambar
        return 'Unknown';
    }

    public static function getFileExtension($filePath): string {
        return strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    }

    public static function getAllAcceptedFileTypes(): array {
        return [
            'text/plain',
            // Images
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            'image/bmp',
            'image/tiff',

            // PDF
            'application/pdf',

            // Word
            'application/msword', // .doc
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx

            // Excel
            'application/vnd.ms-excel', // .xls
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx

            // PowerPoint
            'application/vnd.ms-powerpoint', // .ppt
            'application/vnd.openxmlformats-officedocument.presentationml.presentation', // .pptx
        ];
//        return [
//            '.jpg', '.jpeg', '.png', '.gif', '.webp',
//            '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx',
//        ];
    }
}
