<?php

namespace Modules\Web\Http\Controllers;

use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Symfony\Component\HttpFoundation\Response;

class FilePreviewController extends Controller
{
    public function preview(Request $request, $filename)
    {
        // Path ke file sementara milik Livewire
//        $path = storage_path('framework/livewire-tmp/' . $filename);
//        dd($filename);
        $disk = FileUploadConfiguration::disk();
//        dd($disk);
//        $prefixPath = $disk == 's3' ? "" :  'livewire-tmp/';
        $prefixPath = 'livewire-tmp/' ;
        $path = Storage::disk(FileUploadConfiguration::disk())->path($prefixPath.$filename);
//        dd($path);
        // Cek apakah file ada
        if($disk != 's3') {
            if (!file_exists($path)) {
                abort(404, 'File not found.');
            }
            $mime = mime_content_type($path);

            // Pastikan hanya jenis file tertentu yang bisa diakses (opsional, untuk keamanan)
            $allowedMimeTypes = FileHelper::getAllAcceptedFileTypes();
            if (!in_array($mime, $allowedMimeTypes)) {
                abort(403, 'File type not allowed.');
            }
        }

        // Deteksi MIME type

        if($disk == 's3'){
//            dd(Storage::disk('s3')->exists($path));
//            dd($path);
//            dd(urldecode($path));
            $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(30));
//            dd($url);
            $url = urldecode($url);
            return redirect()->away($url);
        }
        // Tampilkan file secara inline (tidak auto-download)
        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
