<?php

namespace App\Filament\Plugins;

use App\Filament\Forms;
//https://dev.to/syahzul/filament-breezy-set-storage-disk-for-avatar-3ee7
class BreezyCore extends \Jeffgreco13\FilamentBreezy\BreezyCore
{
    public function getAvatarUploadComponent()
    {
        $fileUpload = Forms\Components\FileUpload::make('avatar_url')
            ->disk(env('FILESYSTEM_DISK', 's3'))
            ->directory('avatars')
            ->label(__('filament-breezy::default.fields.avatar'))
            ->avatar();

        return is_null($this->avatarUploadComponent) ? $fileUpload : $this->evaluate($this->avatarUploadComponent, namedInjections: [
            'fileUpload' => $fileUpload,
        ]);
    }
}
