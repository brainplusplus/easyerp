<?php

namespace App\Helpers;

class FileHelper
{

    public static $fileTypes = [
        "pdf" => "application/pdf",
        "exe" => "application/x-msdownload",
        "zip" => "application/zip",
        "gzip" => "application/gzip",
        "doc" => "application/msword",
        "docx" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
        "xls" => "application/vnd.ms-excel",
        "xlsx" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        "ppt" => "application/vnd.ms-powerpoint",
        "pptx" => "application/vnd.openxmlformats-officedocument.presentationml.presentation",
        "txt" => "text/plain",
        "html" => "text/html",
        "htm" => "text/html",
        "css" => "text/css",
        "csv" => "text/csv",
        "json" => "application/json",
        "xml" => "application/xml",
        "js" => "application/javascript",
        "rtf" => "application/rtf",
        "jpg" => "image/jpeg",
        "jpeg" => "image/jpeg",
        "png" => "image/png",
        "gif" => "image/gif",
        "bmp" => "image/bmp",
        "webp" => "image/webp",
        "svg" => "image/svg+xml",
        "ico" => "image/vnd.microsoft.icon",
        "tiff" => "image/tiff",
        "mp4" => "video/mp4",
        "mp3" => "audio/mpeg",
        "wav" => "audio/wav",
        "ogg" => "audio/ogg",
        "flac" => "audio/flac",
        "avi" => "video/x-msvideo",
        "mov" => "video/quicktime",
        "mkv" => "video/x-matroska",
        "webm" => "video/webm",
        "eot" => "application/vnd.ms-fontobject",
        "woff" => "font/woff",
        "woff2" => "font/woff2",
        "otf" => "font/otf",
        "ttf" => "font/ttf",
        "apk" => "application/vnd.android.package-archive",
        "mpg" => "video/mpeg",
        "mpeg" => "video/mpeg",
        "flv" => "video/x-flv",
        "tar" => "application/x-tar",
        "rar" => "application/x-rar-compressed",
        "7z" => "application/x-7z-compressed",
        "swf" => "application/x-shockwave-flash",
        "mobi" => "application/x-mobipocket-ebook",
        "epub" => "application/epub+zip",
        "ics" => "text/calendar",
        "vcard" => "text/vcard",
    ];

    public static function getFileExtension($filePath)
    {
        // Cek apakah filePath adalah URL atau path lokal
        if (filter_var($filePath, FILTER_VALIDATE_URL)) {
            // Jika URL, ambil path-nya
            $path = parse_url($filePath, PHP_URL_PATH);
        } else {
            // Jika file lokal, gunakan path langsung
            $path = $filePath;
        }

        // Mendapatkan ekstensi file dari path
        $fileExtension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Mengembalikan ekstensi file
        return $fileExtension;
    }

    public static function getFileType($filePath): string
    {
        $fileExtension = self::getFileExtension($filePath);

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

    public static function getMimeType($filePath): string
    {
        $fileExtension = self::getFileExtension($filePath);

        return self::$fileTypes[$fileExtension] ?? 'application/octet-stream';
    }

    public static function getAllAcceptedFileTypes(): array
    {
//        $imageExtensions = array_keys(array_filter(self::$fileTypes, function($mime) {
//            return strpos($mime, 'image/') === 0;  // Menyaring mime types yang dimulai dengan 'image/'
//        }));
//        $documentExtensions = array_keys(array_filter(self::$fileTypes, function($mime) {
//            return strpos($mime, 'application/') === 0 || strpos($mime, 'text/') === 0;  // Menyaring mime types yang dimulai dengan 'application/' atau 'text/'
//        }));

        $imageMimeTypes = array_values(array_filter(self::$fileTypes, function($mime) {
            return strpos($mime, 'image/') === 0;  // Menyaring mime types yang dimulai dengan 'image/'
        }));
        $documentMimeTypes = array_values(array_filter(self::$fileTypes, function($mime) {
            return strpos($mime, 'application/') === 0 || strpos($mime, 'text/') === 0;  // Menyaring mime types yang dimulai dengan 'application/' atau 'text/'
        }));

        $acceptedMimeTypes = array_unique(array_merge($imageMimeTypes, $documentMimeTypes));
//        dd($acceptedMimeTypes);
        return $acceptedMimeTypes;
//        return [
//            '.jpg', '.jpeg', '.png', '.gif', '.webp',
//            '.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx',
//        ];
    }
}
