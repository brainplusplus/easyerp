@include("filament-forms::components.file-upload")
{{--{!! $previewViewHtml() !!}--}}
@if ($hasPreviewHtml())
    <x-filament::button
        type="button"
        size="sm"
        wire:click="mountFormComponentAction('{{ $getStatePath() }}', 'preview')"
    >
        Preview
    </x-filament::button>
@endif
