<?php

namespace App\Traits\Helpers\Filament\Forms\Components;

use App\Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait HasFormUploadFileGenerators
{
    public static function generateFileUpload(
        $options = [
            'id' =>'',
            'label' => '',
            'placeholder' => '',
            'show_placeholder_file_type' => true,
            'show_placeholder_file_size' => true,
            'prefix' => 'other',
            'folder' => 'others',
            'required' => false,
            'min_size' => 0,
            'max_size' => 1024 * 10, // 10Mb
            'accepts' => ['image/*','application/pdf','video/*'],
        ]
    ): FileUpload
    {
        $id = $options['id'] ?? '';
        $label = $options['label'] ?? '';
        $prefix = $options['prefix'] ?? $id;
        $folder = $options['folder'] ?? 'document/'.$id;
        $required = $options['required'] ?? false;
        $min_size = $options['min_size'] ?? 0;
        $max_size = $options['max_size'] ?? 10 * 1024;
        $accepts = $options['accepts'] ?? ['image/*','application/pdf','video/*'];
        $placeholder_type_file = self::generatePlaceholderFileType($accepts);
        $placeholder_size = self::generatePlaceholderFileSize($min_size, $max_size);
        $show_placeholder_file_type = $options['show_placeholder_file_type'] ?? true;
        $show_placeholder_file_size = $options['show_placeholder_file_size'] ?? true;
        $placeholder = !empty($options['placeholder']) ? $options['placeholder'] : "Upload ".$label;
        if($show_placeholder_file_type){
            $placeholder .= " ".$placeholder_type_file;
        }
        if($show_placeholder_file_size){
            $placeholder .= " ".$placeholder_size;
        }

        $fileUpload = FileUpload::make($id)
            ->disk('s3')
            ->acceptedFileTypes($accepts)
            ->label($label)
            ->placeholder($placeholder)
            ->required($required)
            ->getUploadedFileNameForStorageUsing(
                fn (TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                    ->prepend($prefix.'-'.time().'-'),
            )
            ->directory($folder)
            ->preserveFilenames()
            ->minSize($min_size)
            ->maxSize($max_size)
            ->disk(env('FILAMENT_FILESYSTEM_DISK', 's3'))
//            ->previewView()
            ->fetchFileInformation(false);
        return $fileUpload;
    }

    private static function generatePlaceholderFileType($accepts): string
    {
        $placeholder_type_file = "";
        foreach($accepts as $idx => $accept){
            if($idx == 0){
                $placeholder_type_file .= "*";
            }else {
                $placeholder_type_file .= ", ";
            }
            if($accept == "image/*"){
                $placeholder_type_file .= "JPG, PNG";
            }
            if($accept == "video/*"){
                $placeholder_type_file .= "Video/MP4";
            }
            if($accept == "application/pdf"){
                $placeholder_type_file .= "PDF";
            }
        }
        return $placeholder_type_file;
    }

    private static function generatePlaceholderFileSize($min_size, $max_size): string
    {
        $placeholder_size = "";
        if($min_size > 0) {
            $placeholder_size .= " min ".($min_size < 1024 ? $min_size." Kb":($min_size/1024)." Mb");
        }
        if($max_size > 0) {
            $placeholder_size .= " max ".($max_size < 1024 ? $max_size." Kb":($max_size/1024)." Mb");
        }
        return $placeholder_size;
    }

    public static function generateFileUploadImage(
        $options = [
            'id' =>'',
            'label' => '',
            'placeholder' => '',
            'show_placeholder_file_type' => true,
            'show_placeholder_file_size' => true,
            'prefix' => 'other',
            'folder' => 'others',
            'required' => false,
            'min_size' => 0,
            'max_size' => 1024 * 10, // 10Mb
            'accepts' => ['image/*'],
        ]
    ): FileUpload
    {
        $options['id'] = $options['id'] ?? '';
        $options['label'] = $options['label'] ?? '';
        $options['min_size'] = $options['min_size'] ?? 0;
        $options['max_size'] = $options['max_size'] ?? 10 * 1024;
        $options['accepts']  = ['image/*'];
        $options['placeholder'] = $options['placeholder'] ?? "Upload ".$options['label'];
        $options['prefix'] = $options['prefix'] ?? $options['id'];
        $options['folder'] = $options['folder'] ?? 'document/'.$options['id'];
        $options['required'] = $options['required'] ?? false;
        $options['accepts'] = $options['accepts'] ?? ['image/*'];

        return self::generateFileUpload($options);
    }

    public static function generateFileUploadImageAndPdf(
        $options = [
            'id' =>'',
            'label' => '',
            'placeholder' => '',
            'show_placeholder_file_type' => true,
            'show_placeholder_file_size' => true,
            'prefix' => 'other',
            'folder' => 'others',
            'required' => false,
            'min_size' => 0,
            'max_size' => 1024 * 10, // 10Mb
        ]
    ): FileUpload
    {
        $options['id'] = $options['id'] ?? '';
        $options['label'] = $options['label'] ?? '';
        $options['min_size'] = $options['min_size'] ?? 0;
        $options['max_size'] = $options['max_size'] ?? 10 * 1024;
        $options['accepts']  = ['image/*','application/pdf'];
        $options['placeholder'] = $options['placeholder'] ?? "Upload ".$options['label'];
        $options['prefix'] = $options['prefix'] ?? $options['id'];
        $options['folder'] = $options['folder'] ?? 'document/'.$options['id'];
        $options['required'] = $options['required'] ?? false;

        return self::generateFileUpload($options);
    }

    public static function generateFileUploadPdf(
        $options = [
            'id' =>'',
            'label' => '',
            'placeholder' => '',
            'show_placeholder_file_type' => true,
            'show_placeholder_file_size' => true,
            'prefix' => 'other',
            'folder' => 'others',
            'required' => false,
            'min_size' => 0,
            'max_size' => 1024 * 10, // 10Mb
            'accepts' => ['application/pdf'],
        ]
    ): FileUpload
    {
        $options['id'] = $options['id'] ?? '';
        $options['label'] = $options['label'] ?? '';
        $options['min_size'] = $options['min_size'] ?? 0;
        $options['max_size'] = $options['max_size'] ?? 10 * 1024;
        $options['accepts']  = ['application/pdf'];
        $options['placeholder'] = $options['placeholder'] ?? "Upload ".$options['label'];
        $options['prefix'] = $options['prefix'] ?? $options['id'];
        $options['folder'] = $options['folder'] ?? 'document/'.$options['id'];
        $options['required'] = $options['required'] ?? false;

        return self::generateFileUpload($options);
    }

    public static function generateFileUploadVideo(
        $options = [
            'id' =>'',
            'label' => '',
            'placeholder' => '',
            'show_placeholder_file_type' => true,
            'show_placeholder_file_size' => true,
            'prefix' => 'other',
            'folder' => 'others',
            'required' => false,
            'min_size' => 0,
            'max_size' => 1024 * 10, // 10Mb
            'accepts' => ['video/*'],
        ]
    ){
        $options['id'] = $options['id'] ?? '';
        $options['label'] = $options['label'] ?? '';
        $options['min_size'] = $options['min_size'] ?? 0;
        $options['max_size'] = $options['max_size'] ?? 10 * 1024;
        $options['accepts']  = ['video/*'];
        $options['placeholder'] = $options['placeholder'] ?? "Upload ".$options['label'];
        $options['prefix'] = $options['prefix'] ?? $options['id'];
        $options['folder'] = $options['folder'] ?? 'document/'.$options['id'];
        $options['required'] = $options['required'] ?? false;

        return self::generateFileUpload($options);
    }
}
