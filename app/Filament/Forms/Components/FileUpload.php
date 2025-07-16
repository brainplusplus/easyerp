<?php

namespace App\Filament\Forms\Components;

use App\Helpers\FileHelper;
use App\Traits\Filament\OverrideFormComponentLabel;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class FileUpload extends \Filament\Forms\Components\FileUpload
{
    use OverrideFormComponentLabel;

    protected string $view = 'filament.forms.components.file-upload-extended.file-upload-extended';
    protected string $defaultPrevView = "filament.forms.components.file-upload-extended.preview-file";

    protected $previewViewHtml = "";
    protected $prevView = "";
    protected $prevData = [];

    protected $hasPreviewHtml = false;

    protected $prevUsingNative = false;

    protected $showPreviewHtml = false;

    protected $previewUrl = null;

    public function previewView(
        ?string $view = null,
        array|callable $data = [],
        $usingNativePreview = false,
    ): static
    {
        $this->prevView = $view;
        $this->prevData = $data;
        $this->prevUsingNative = $usingNativePreview;
//        $this->previewable($usingNativePreview);
        $this->previewable(false);
        return $this;
    }

    public function previewViewHtml() {
        $allRenderedView = "";
        $disk = env('FILAMENT_FILESYSTEM_DISK', 's3');
        if(!$this->prevUsingNative) {
            if($this->getState()) {
                foreach ($this->getState() as $file) {
                    if (!$file instanceof TemporaryUploadedFile) {
//                        $url = Storage::disk(env('FILAMENT_FILESYSTEM_DISK', 's3'))->url($file);
                        if($disk == 's3') {
                            $url = Storage::disk($disk)->temporaryUrl($file, now()->addMinutes(30));
                        }else{
                            $url = Storage::disk($disk)->url($file);
                        }
                    } else {
                        $prefixPath = 'livewire-tmp/';
//                    $url = $file->temporaryUrl();
//                    $disk = FileUploadConfiguration::disk();
//                    if($disk == 's3'){
//                        $prefixPath = 'livewire-tmp/' ;
//                        $path = Storage::disk(FileUploadConfiguration::disk())->path($prefixPath.$file->getFilename());
////                        dd($path);
//                        $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(30));
//                        $url = urldecode($url);
//                    }else {
//                        $url = URL::temporarySignedRoute(
//                            'custom.preview',
//                            now()->addMinutes(30),
//                            ['filename' => $file->getFilename()]
//                        );
//                    }
//                    $url = URL::temporarySignedRoute(
//                        'custom.preview',
//                        now()->addMinutes(30),
//                        ['filename' => $file->getFilename()]
//                    );
                        $env = env('LIVEWIRE_TEMPORARY_FILESYSTEM', 'local');
                        if ($env == 's3') {
                            Storage::disk('s3')->put($prefixPath . $file->getFilename(), file_get_contents($file->getPathname()));
                            $url = Storage::disk('s3')->temporaryUrl($prefixPath . $file->getFilename(), now()->addMinutes(30));
                            $url = urldecode($url);
                        } else {
                            $url = URL::temporarySignedRoute(
                                'custom.preview',
                                now()->addMinutes(30),
                                ['filename' => $file->getFilename()]
                            );
                        }
                    }
//                    dd($url);
                    $type = FileHelper::getFileType($url);
                    if (!empty($this->prevView)) {
//                        dd('test');
                        $allRenderedView .= view($this->prevView, $this->prevData)->render();
                    } else {
//                        dd('test2');
                        $allRenderedView .= view($this->defaultPrevView,
                            [
                                "url" => $url,
                                "type" => $type,
                                "name" => $this->getLabel()
                            ]
                        )->render();
                    }
                    $this->hasPreviewHtml = true;
                    $this->previewUrl = $url;
//                $this->state([$file]);
                }
            }
//            dd($allRenderedView);
            $this->previewViewHtml = $allRenderedView;
        }
        return $this->evaluate($this->previewViewHtml);
    }

    public function hasPreviewHtml(): bool
    {
        $this->previewViewHtml();
        return $this->hasPreviewHtml;
    }

    public bool $showModal = false;

    public function preview()
    {
        $this->previewViewHtml();
        $this->showModal = true;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            Action::make('preview')
                ->label('Preview')
//                ->action(fn (self $component) => $component->preview())
                ->modalContent(fn (self $component) => new HtmlString($component->getPreviewHtml()))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Close'),
        ]);
    }

    public function getPreviewHtml(): HtmlString
    {
        $this->previewViewHtml();
        return new HtmlString($this->previewViewHtml);
    }

}
